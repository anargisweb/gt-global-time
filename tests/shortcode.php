<?php
/**
 * Regression checks using real WordPress APIs on a disposable installation.
 *
 * Run: wp --path=/path/to/wordpress eval-file /path/to/gt-global-time/tests/shortcode.php
 *
 * @package GT_Global_Time
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

if ( ! function_exists( 'gt_get_global_time' ) ) {
	WP_CLI::error( 'Activate GT Global Time before running its regression checks.' );
}

global $wp_styles, $wp_scripts, $wp_query, $wp_actions;

$original_styles  = $wp_styles;
$original_scripts = $wp_scripts;
$original_query   = $wp_query;
$original_actions = $wp_actions;
$checks           = 0;

$assert = static function ( $condition, $message ) use ( &$checks ) {
	++$checks;
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
};

$reset_assets = static function () use ( &$wp_styles, &$wp_scripts, &$wp_actions ) {
	$wp_styles  = new WP_Styles();
	$wp_scripts = new WP_Scripts();
	unset( $wp_actions['wp_head'], $wp_actions['wp_print_footer_scripts'] );
};

$city_count = static function ( $html ) {
	return substr_count( $html, 'class="gt-city-time"' );
};

try {
	$reset_assets();
	$assert( 6 === $city_count( do_shortcode( '[gt_global_time]' ) ), 'The default shortcode must render six cities.' );
	$assert( 3 === $city_count( do_shortcode( '[gt_global_time towns="ATHENS, MADRID, NEW YORK"]' ) ), 'Comma-separated spaces must not hide cities.' );
	$assert( 2 === $city_count( do_shortcode( '[gt_global_time towns="são paulo,bogotá"]' ) ), 'Lowercase accented cities must match.' );
	$assert( 2 === $city_count( do_shortcode( '[gt_global_time towns="SAO PAULO,BOGOTA"]' ) ), 'Accent-free city aliases must match.' );
	$assert( 2 === $city_count( gt_get_global_time( array( 'towns' => "  new\t york  ,\n los   angeles  " ) ) ), 'Repeated whitespace must be normalized.' );
	$assert( 1 === $city_count( gt_get_global_time( array( 'towns' => "new\u{00a0}york" ) ) ), 'Unicode whitespace must be normalized.' );
	$assert( 2 === $city_count( gt_get_global_time( array( 'towns' => "sa\u{0303}o paulo,bogota\u{0301}" ) ) ), 'Decomposed Unicode accents must match.' );
	$assert( '' === gt_global_time_normalize_town( "\xff\xfe" ), 'Invalid UTF-8 must fail safely.' );
	$assert( '' === gt_global_time_normalize_town( array() ), 'Non-string city names must fail safely.' );

	$html = gt_get_global_time( array( 'towns' => 'TOKYO,UNKNOWN,ATHENS,,' ) );
	$assert( 2 === $city_count( $html ), 'Unknown and empty names must be skipped.' );
	$assert( strpos( $html, '>TOKYO<' ) < strpos( $html, '>ATHENS<' ), 'Requested city order must be preserved.' );
	$assert( 2 === $city_count( gt_get_global_time( array( 'towns' => 'ATHENS,ATHENS' ) ) ), 'Repeated cities must remain supported.' );
	$assert( false !== strpos( gt_get_global_time( array( 'layout' => 'horizontal' ) ), 'gt-city-container horizontal' ), 'Horizontal layout must remain supported.' );
	$assert( false !== strpos( gt_get_global_time( array( 'layout' => 'invalid' ) ), 'gt-city-container vertical' ), 'Invalid layouts must use vertical.' );

	foreach ( array( 'false', '0', 'no', 'off' ) as $value ) {
		$assert( false === strpos( gt_get_global_time( array( 'show_flags' => $value ) ), '<img ' ), 'False flag values must hide flags: ' . $value );
	}
	foreach ( array( 'true', '1', 'yes', 'on' ) as $value ) {
		$assert( 6 === substr_count( gt_get_global_time( array( 'show_flags' => $value ) ), '<img ' ), 'True flag values must show flags: ' . $value );
	}

	foreach ( array( 'white', 'rebeccapurple', 'transparent', 'currentcolor', '#abc', '#abcd', '#aabbcc', '#aabbccdd', 'rgb(0, 127, 255)', 'rgb(0%, 50%, 100%)', 'rgba(0, 127, 255, .5)', 'rgba(0, 0, 0, 50%)', 'hsl(-120deg, 50%, 75%)', 'hsla(120, 50%, 75%, 1)' ) as $color ) {
		$assert( $color === gt_global_time_sanitize_color( $color, 'fallback' ), 'Valid colors must be accepted: ' . $color );
	}
	$assert( 'red' === gt_global_time_sanitize_color( ' RED ', 'fallback' ), 'Color case and surrounding spaces must be normalized.' );
	foreach ( array( '', 'notacolor', '#12', '#12345', 'rgb(256,0,0)', 'rgb(1%,2,3)', 'rgba(0,0,0,1.1)', 'hsl(0,101%,0%)', 'hsl(0,50,50)', 'rgb(1,2)', 'red;position:fixed', 'url(https://example.test)', 'var(--color)', 'expression(alert(1))', 'red;" onmouseover="alert(1)', array(), null ) as $color ) {
		$assert( 'fallback' === gt_global_time_sanitize_color( $color, 'fallback' ), 'Invalid colors must fall back safely.' );
	}
	foreach ( array( 'normal', 'bold', 'bolder', 'lighter', '1', '450', '900', '1000' ) as $weight ) {
		$assert( $weight === gt_global_time_sanitize_font_weight( $weight ), 'Valid font weights must be accepted.' );
	}
	foreach ( array( '0', '1001', '-100', '500.5', '400;color:red', '400;" onclick="alert(1)', array(), null ) as $weight ) {
		$assert( 'normal' === gt_global_time_sanitize_font_weight( $weight ), 'Invalid font weights must use normal.' );
	}

	foreach ( array( 'town_color', 'time_color', 'background_color', 'font_weight', 'layout' ) as $attribute ) {
		$html = gt_get_global_time( array( $attribute => 'white;" data-review-injected="yes' ) );
		$assert( false === strpos( $html, 'data-review-injected' ), 'Attribute injection must be rejected for ' . $attribute );
	}
	$reset_assets();
	$assert( '' === gt_get_global_time( array( 'towns' => '<svg onload="alert(1)">' ) ), 'Hostile town names must not produce markup.' );
	$assert( '' === gt_get_global_time( array( 'towns' => array( 'ATHENS' ) ) ), 'Non-string town lists must fail safely.' );
	$assert( ! wp_style_is( 'gt-global-time-style', 'enqueued' ), 'Empty clock lists must not enqueue styles at render time.' );
	$assert( ! wp_script_is( 'gt-global-time-script', 'enqueued' ), 'Empty clock lists must not enqueue scripts at render time.' );

	$html = gt_get_global_time( array( 'towns' => 'ATHENS' ) );
	$assert( false !== strpos( $html, 'role="list"' ) && false !== strpos( $html, 'role="listitem"' ), 'Clocks must expose accessible list semantics.' );
	$assert( false !== strpos( $html, 'alt="" aria-hidden="true"' ), 'Decorative flags must not repeat city names to screen readers.' );
	$assert( 1 === preg_match( '/<time[^>]*datetime="([0-2][0-9]:[0-5][0-9])">\1<\/time>/', $html ), 'Visible and machine-readable times must agree.' );
	$assert( wp_style_is( 'gt-global-time-style', 'enqueued' ), 'Rendered clocks must enqueue styles.' );
	$assert( wp_script_is( 'gt-global-time-script', 'enqueued' ), 'Rendered clocks must enqueue scripts.' );
	$assert( GT_GLOBAL_TIME_VERSION === $wp_styles->registered['gt-global-time-style']->ver, 'Styles need a cache-busting release version.' );
	$assert( GT_GLOBAL_TIME_VERSION === $wp_scripts->registered['gt-global-time-script']->ver, 'Scripts need a cache-busting release version.' );
	$assert( 1 === $wp_scripts->get_data( 'gt-global-time-script', 'group' ), 'Scripts must be registered for the footer.' );

	$reset_assets();
	$wp_query        = new WP_Query();
	$wp_query->posts = array( new WP_Post( (object) array( 'ID' => 1, 'post_content' => 'A page without clocks.' ) ) );
	gt_enqueue_global_time_script();
	$assert( ! wp_style_is( 'gt-global-time-style', 'enqueued' ) && ! wp_script_is( 'gt-global-time-script', 'enqueued' ), 'Unrelated pages must not load plugin assets.' );
	$wp_query->posts[0]->post_content = '[gt_global_time towns="ATHENS"]';
	gt_enqueue_global_time_script();
	$assert( wp_style_is( 'gt-global-time-style', 'enqueued' ) && wp_script_is( 'gt-global-time-script', 'enqueued' ), 'Ordinary post shortcodes must enqueue assets before the head.' );

	$reset_assets();
	$wp_actions['wp_head'] = 1;
	ob_start();
	$html       = gt_get_global_time( array( 'towns' => 'ATHENS' ) );
	$unexpected = ob_get_clean();
	$assert( '' === $unexpected, 'Late asset output must be returned, not echoed by the shortcode.' );
	$assert( 1 === substr_count( $html, '<link ' ), 'Shortcodes rendered after the head must include their stylesheet once.' );
	$assert( false !== strpos( $html, 'ver=' . GT_GLOBAL_TIME_VERSION ), 'Late styles must retain their release version.' );
	$assert( false === strpos( gt_get_global_time( array( 'towns' => 'TOKYO' ) ), '<link ' ), 'Several late shortcodes must not duplicate styles.' );
	$wp_actions['wp_print_footer_scripts'] = 1;
	$html = gt_get_global_time( array( 'towns' => 'ATHENS' ) );
	$assert( 1 === substr_count( $html, '<script ' ), 'Shortcodes rendered after footer scripts must include their script once.' );
	$assert( false === strpos( gt_get_global_time( array( 'towns' => 'TOKYO' ) ), '<script ' ), 'Several late shortcodes must not duplicate scripts.' );

	$towns = gt_global_time_get_towns();
	$assert( 81 === count( $towns ), 'All 81 original supported cities must be retained without duplicate registry keys.' );
	$keys = array();
	foreach ( $towns as $town => $details ) {
		$timezone = new DateTimeZone( $details['timezone'] );
		$assert( $timezone instanceof DateTimeZone, 'Timezone must be valid: ' . $town );
		$assert( is_file( dirname( __DIR__ ) . '/gt-flag-icons/' . $details['flag'] . '.svg' ), 'Referenced flag must exist: ' . $town );
		$key = gt_global_time_normalize_town( $town );
		$assert( ! isset( $keys[ $key ] ), 'City lookup keys must be unique: ' . $town );
		$keys[ $key ] = true;
	}
	$assert( 81 === $city_count( gt_get_global_time( array( 'towns' => implode( ',', array_keys( $towns ) ) ) ) ), 'All supported cities must render together.' );
} catch ( Throwable $error ) {
	WP_CLI::error( $error->getMessage() );
} finally {
	$wp_styles  = $original_styles;
	$wp_scripts = $original_scripts;
	$wp_query   = $original_query;
	$wp_actions = $original_actions;
}

WP_CLI::success( 'Passed ' . $checks . ' GT Global Time regression checks.' );
