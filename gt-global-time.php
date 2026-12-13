<?php
/**
 * Plugin Name: GT Global Time
 * Description: Display live city clocks using a lightweight, customizable shortcode with optional country flags.
 * Version: 1.0.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: anargisweb
 * Author URI: https://github.com/anargisweb
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: gt-global-time
 *
 * @package GT_Global_Time
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GT_GLOBAL_TIME_VERSION', '1.0.1' );

/** Register assets without loading them on unrelated pages. */
function gt_global_time_register_assets() {
	wp_register_script( 'gt-global-time-script', plugin_dir_url( __FILE__ ) . 'gt-global-time-script.js', array(), GT_GLOBAL_TIME_VERSION, true );
	wp_register_style( 'gt-global-time-style', plugin_dir_url( __FILE__ ) . 'gt-global-time-style.css', array(), GT_GLOBAL_TIME_VERSION );
}

/** Enqueue assets for a page that actually uses the shortcode. */
function gt_global_time_enqueue_assets() {
	gt_global_time_register_assets();
	wp_enqueue_style( 'gt-global-time-style' );
	wp_enqueue_script( 'gt-global-time-script' );
}

/** Find ordinary post shortcodes early enough to put their CSS in the head. */
function gt_enqueue_global_time_script() {
	global $wp_query;

	gt_global_time_register_assets();

	if ( ! $wp_query instanceof WP_Query ) {
		return;
	}

	foreach ( (array) $wp_query->posts as $post ) {
		if ( $post instanceof WP_Post && has_shortcode( $post->post_content, 'gt_global_time' ) ) {
			gt_global_time_enqueue_assets();
			break;
		}
	}
}
add_action( 'wp_enqueue_scripts', 'gt_enqueue_global_time_script' );

/**
 * Get the supported city names, IANA timezones, and local flag identifiers.
 *
 * @return array
 */
function gt_global_time_get_towns() {
	static $towns = null;

	if ( null === $towns ) {
		$towns = require __DIR__ . '/includes/cities.php';
	}

	return $towns;
}

/**
 * Match case, accents, and whitespace without requiring the mbstring extension.
 *
 * @param string $town User-supplied city name.
 * @return string
 */
function gt_global_time_normalize_town( $town ) {
	if ( ! is_string( $town ) ) {
		return '';
	}

	$town = remove_accents( wp_check_invalid_utf8( $town ), 'en_US' );
	$town = preg_replace( '/\p{Mn}+/u', '', $town );
	$town = preg_replace( '/\s+/u', ' ', $town );

	return strtoupper( trim( (string) $town ) );
}

/**
 * Validate a non-negative numeric color component, optionally as a percentage.
 *
 * @param string $value Component to validate.
 * @param int    $maximum Largest permitted value.
 * @param bool   $percentage Whether a percent suffix is required.
 * @return bool
 */
function gt_global_time_is_color_component( $value, $maximum, $percentage = false ) {
	$pattern = $percentage ? '/^(?:\d+(?:\.\d+)?|\.\d+)%$/D' : '/^(?:\d+(?:\.\d+)?|\.\d+)$/D';

	return 1 === preg_match( $pattern, $value ) && (float) $value <= $maximum;
}

/**
 * Accept only CSS color values, never additional declarations or HTML.
 *
 * @param mixed  $value Shortcode color value.
 * @param string $fallback Default for invalid values.
 * @return string
 */
function gt_global_time_sanitize_color( $value, $fallback ) {
	if ( ! is_string( $value ) ) {
		return $fallback;
	}

	$value = strtolower( trim( $value ) );
	$names = 'aliceblue antiquewhite aqua aquamarine azure beige bisque black blanchedalmond blue blueviolet brown burlywood '
		. 'cadetblue chartreuse chocolate coral cornflowerblue cornsilk crimson cyan darkblue darkcyan darkgoldenrod darkgray '
		. 'darkgreen darkgrey darkkhaki darkmagenta darkolivegreen darkorange darkorchid darkred darksalmon darkseagreen '
		. 'darkslateblue darkslategray darkslategrey darkturquoise darkviolet deeppink deepskyblue dimgray dimgrey dodgerblue '
		. 'firebrick floralwhite forestgreen fuchsia gainsboro ghostwhite gold goldenrod gray green greenyellow grey honeydew '
		. 'hotpink indianred indigo ivory khaki lavender lavenderblush lawngreen lemonchiffon lightblue lightcoral lightcyan '
		. 'lightgoldenrodyellow lightgray lightgreen lightgrey lightpink lightsalmon lightseagreen lightskyblue lightslategray '
		. 'lightslategrey lightsteelblue lightyellow lime limegreen linen magenta maroon mediumaquamarine mediumblue mediumorchid '
		. 'mediumpurple mediumseagreen mediumslateblue mediumspringgreen mediumturquoise mediumvioletred midnightblue mintcream '
		. 'mistyrose moccasin navajowhite navy oldlace olive olivedrab orange orangered orchid palegoldenrod palegreen paleturquoise '
		. 'palevioletred papayawhip peachpuff peru pink plum powderblue purple rebeccapurple red rosybrown royalblue saddlebrown '
		. 'salmon sandybrown seagreen seashell sienna silver skyblue slateblue slategray slategrey snow springgreen steelblue '
		. 'tan teal thistle tomato turquoise violet wheat white whitesmoke yellow yellowgreen transparent currentcolor';

	if ( in_array( $value, explode( ' ', $names ), true ) || preg_match( '/^#(?:[a-f0-9]{3}|[a-f0-9]{4}|[a-f0-9]{6}|[a-f0-9]{8})$/D', $value ) ) {
		return $value;
	}

	if ( ! preg_match( '/^(rgb|rgba|hsl|hsla)\(([^()]*)\)$/D', $value, $matches ) ) {
		return $fallback;
	}

	$parts     = array_map( 'trim', explode( ',', $matches[2] ) );
	$has_alpha = 'a' === substr( $matches[1], -1 );
	$is_rgb    = 0 === strpos( $matches[1], 'rgb' );

	if ( count( $parts ) !== ( $has_alpha ? 4 : 3 ) ) {
		return $fallback;
	}

	for ( $index = 0; $index < 3; $index++ ) {
		$percentage = '%' === substr( $parts[ $index ], -1 );

		if ( $is_rgb ) {
			if ( $percentage !== ( '%' === substr( $parts[0], -1 ) ) || ! gt_global_time_is_color_component( $parts[ $index ], $percentage ? 100 : 255, $percentage ) ) {
				return $fallback;
			}
		} elseif ( 0 === $index ) {
			if ( ! preg_match( '/^-?(?:\d+(?:\.\d+)?|\.\d+)(?:deg)?$/D', $parts[0] ) ) {
				return $fallback;
			}
		} elseif ( ! gt_global_time_is_color_component( $parts[ $index ], 100, true ) ) {
			return $fallback;
		}
	}

	if ( $has_alpha ) {
		$percentage = '%' === substr( $parts[3], -1 );
		if ( ! gt_global_time_is_color_component( $parts[3], $percentage ? 100 : 1, $percentage ) ) {
			return $fallback;
		}
	}

	return $value;
}

/**
 * Validate standard keyword or numeric CSS font weights.
 *
 * @param mixed $value Shortcode font weight.
 * @return string
 */
function gt_global_time_sanitize_font_weight( $value ) {
	if ( ! is_string( $value ) && ! is_int( $value ) ) {
		return 'normal';
	}

	$value = strtolower( trim( (string) $value ) );

	return in_array( $value, array( 'normal', 'bold', 'bolder', 'lighter' ), true ) || preg_match( '/^(?:[1-9]\d{0,2}|1000)$/D', $value ) ? $value : 'normal';
}

/**
 * Render clocks, preserving the original shortcode and attribute names.
 *
 * @param array $atts Shortcode attributes.
 * @return string Escaped clock markup and any necessary late-loaded assets.
 */
function gt_get_global_time( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'towns'            => 'ATHENS,MADRID,NEW YORK,LOS ANGELES,TOKYO,SYDNEY',
			'layout'           => 'vertical',
			'town_color'       => 'black',
			'time_color'       => 'black',
			'font_weight'      => 'normal',
			'background_color' => 'white',
			'show_flags'       => 'true',
		),
		$atts,
		'gt_global_time'
	);

	$towns            = gt_global_time_get_towns();
	$lookup           = array();
	$requested_towns  = is_string( $atts['towns'] ) ? explode( ',', $atts['towns'] ) : array();
	$layout           = 'horizontal' === $atts['layout'] ? 'horizontal' : 'vertical';
	$town_color       = gt_global_time_sanitize_color( $atts['town_color'], 'black' );
	$time_color       = gt_global_time_sanitize_color( $atts['time_color'], 'black' );
	$background_color = gt_global_time_sanitize_color( $atts['background_color'], 'white' );
	$font_weight      = gt_global_time_sanitize_font_weight( $atts['font_weight'] );
	$show_flags       = filter_var( $atts['show_flags'], FILTER_VALIDATE_BOOLEAN );
	$now              = new DateTimeImmutable( 'now', new DateTimeZone( 'UTC' ) );
	$rows             = '';

	foreach ( $towns as $name => $details ) {
		$lookup[ gt_global_time_normalize_town( $name ) ] = $name;
	}

	foreach ( $requested_towns as $requested_town ) {
		$key = gt_global_time_normalize_town( $requested_town );
		if ( ! isset( $lookup[ $key ] ) ) {
			continue;
		}

		$town     = $lookup[ $key ];
		$timezone = $towns[ $town ]['timezone'];
		$flag     = plugin_dir_url( __FILE__ ) . 'gt-flag-icons/' . $towns[ $town ]['flag'] . '.svg';
		$time     = $now->setTimezone( new DateTimeZone( $timezone ) )->format( 'H:i' );

		$rows .= '<div class="gt-city-time" role="listitem" data-timezone="' . esc_attr( $timezone ) . '">';
		if ( $show_flags ) {
			$rows .= '<img src="' . esc_url( $flag ) . '" alt="" aria-hidden="true" class="gt-city-flag" width="20" height="20">';
		}
		$rows .= '<span class="gt-town-name" style="' . esc_attr( 'color:' . $town_color . ';font-weight:' . $font_weight . ';' ) . '">' . esc_html( $town ) . '</span> ';
		$rows .= '<time class="gt-time" style="' . esc_attr( 'color:' . $time_color . ';' ) . '" datetime="' . esc_attr( $time ) . '">' . esc_html( $time ) . '</time>';
		$rows .= '</div>';
	}

	if ( '' === $rows ) {
		return '';
	}

	gt_global_time_enqueue_assets();

	$output = '<div class="gt-city-container ' . esc_attr( $layout ) . '" role="list" aria-label="' . esc_attr__( 'World clocks', 'gt-global-time' ) . '" style="' . esc_attr( 'background-color:' . $background_color . ';' ) . '">' . $rows . '</div>';

	// Widgets, synced patterns, and templates may render after the head was printed.
	if ( did_action( 'wp_head' ) && ! wp_style_is( 'gt-global-time-style', 'done' ) ) {
		ob_start();
		wp_print_styles( array( 'gt-global-time-style' ) );
		$output = ob_get_clean() . $output;
	}

	if ( did_action( 'wp_print_footer_scripts' ) && ! wp_script_is( 'gt-global-time-script', 'done' ) ) {
		ob_start();
		wp_print_scripts( array( 'gt-global-time-script' ) );
		$output .= ob_get_clean();
	}

	return $output;
}
add_shortcode( 'gt_global_time', 'gt_get_global_time' );
