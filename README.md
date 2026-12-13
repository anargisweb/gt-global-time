# GT Global Time

A lightweight WordPress plugin for displaying live, 24-hour city clocks with optional country flags. Choose horizontal or vertical layouts and customize the colors and city-name font weight. No API keys, external services, or JavaScript libraries are needed.

**Requirements:** WordPress 6.0 or later and PHP 7.4 or later. A current browser with `Intl.DateTimeFormat` is needed for live updates.

## Installation

1. Upload the `gt-global-time` plugin folder to `wp-content/plugins/`, or upload its release ZIP through **Plugins → Add New → Upload Plugin**.
2. Activate **GT Global Time**.
3. Add a **Shortcode** block to a page or post and enter `[gt_global_time]`.

There is no settings page and the plugin does not create database tables or store visitor data. Themes must call the normal WordPress `wp_head()` and `wp_footer()` hooks to load assets.

## Shortcodes

The original `[gt_global_time]` shortcode and all its attribute names remain supported.

### Default clocks

```text
[gt_global_time]
```

Shows Athens, Madrid, New York, Los Angeles, Tokyo, and Sydney vertically.

### Horizontal or vertical

```text
[gt_global_time towns="ATHENS, MADRID, NEW YORK" layout="horizontal"]
[gt_global_time towns="ATHENS, MADRID, NEW YORK" layout="vertical"]
```

### Hide flags

```text
[gt_global_time towns="ATHENS, MADRID, NEW YORK" layout="horizontal" show_flags="false"]
```

### Subtle custom colors

```text
[gt_global_time towns="ATHENS, MADRID, NEW YORK, TOKYO" layout="horizontal" town_color="#334155" time_color="#0f172a" font_weight="600" background_color="#f8fafc"]
```

### Dark background

```text
[gt_global_time towns="LONDON, NEW YORK, TOKYO, SYDNEY" layout="vertical" town_color="#cbd5e1" time_color="white" background_color="#0f172a" font_weight="600"]
```

### Accented city names

```text
[gt_global_time towns="são paulo, bogotá, mexico city" layout="horizontal"]
```

Names are case-insensitive, surrounding and repeated spaces are normalized, and accents are optional: `SAO PAULO` and `BOGOTA` work too. Requested order is preserved. Unknown or empty names are ignored; an entirely unsupported list produces no output.

## Attributes

| Attribute | Default | Accepted values |
| --- | --- | --- |
| `towns` | `ATHENS,MADRID,NEW YORK,LOS ANGELES,TOKYO,SYDNEY` | Comma-separated supported city names |
| `layout` | `vertical` | `horizontal` or `vertical`; other values fall back to vertical |
| `town_color` | `black` | A supported CSS color |
| `time_color` | `black` | A supported CSS color |
| `background_color` | `white` | A supported CSS color |
| `font_weight` | `normal` | `normal`, `bold`, `bolder`, `lighter`, or an integer from `1` to `1000` |
| `show_flags` | `true` | `true` / `false`; `1` / `0`, `yes` / `no`, and `on` / `off` also work |

Colors accept CSS named colors, `transparent`, `currentColor`, 3/4/6/8-digit hex values, and comma-separated `rgb()`, `rgba()`, `hsl()`, or `hsla()` values. RGB components must all be numbers (0–255) or all percentages (0–100%). HSL saturation and lightness require percentages. Alpha may be 0–1 or 0–100%. Arbitrary CSS, `url()`, `var()`, and additional declarations are not accepted. Invalid styling values use their defaults.

Choose foreground/background combinations with sufficient contrast. Flags are decorative, and times are not announced automatically every minute to screen readers.

## Supported cities

Version 1.0.1 supports **81 cities**, primarily in Europe and the Americas, plus Tokyo and Sydney. It is not a complete worldwide city directory. The registry is in [`includes/cities.php`](includes/cities.php).

- **Europe:** Amsterdam, Athens, Berlin, Bratislava, Brussels, Budapest, Bucharest, Copenhagen, Dublin, Helsinki, Lisbon, Ljubljana, London, Luxembourg, Madrid, Nicosia, Oslo, Paris, Prague, Reykjavik, Rome, Sofia, Stockholm, Tallinn, Vienna, Vilnius, Warsaw, Zagreb, Zurich.
- **Latin America:** Bogotá, Buenos Aires, Mexico City, Santiago, São Paulo.
- **Canada:** Calgary, Edmonton, Montreal, Toronto, Vancouver.
- **United States:** Albuquerque, Atlanta, Austin, Baltimore, Boston, Charlotte, Chicago, Colorado Springs, Columbus, Dallas, Denver, Detroit, El Paso, Fort Worth, Fresno, Houston, Indianapolis, Jacksonville, Kansas City, Las Vegas, Long Beach, Los Angeles, Louisville, Memphis, Miami, Milwaukee, Nashville, New York, Oklahoma City, Philadelphia, Phoenix, Portland, Sacramento, San Antonio, San Diego, San Francisco, San Jose, Seattle, Tucson, Washington.
- **Asia and Australia:** Tokyo, Sydney.

`PORTLAND` refers to Portland, Oregon; `WASHINGTON` refers to Washington, DC; `SAN JOSE` refers to San Jose, California.

## How time updates work

PHP renders the initial time using IANA timezones. JavaScript refreshes it immediately, then at each minute boundary, and resynchronizes when a hidden tab or cached page becomes visible again. Formatters are reused across clocks. Timezone rules handle daylight saving automatically, subject to the server's and browser's timezone databases.

Live time follows the visitor's device clock, not a network time service. Without JavaScript or browser support for a city's timezone, the server-rendered time remains visible but does not update. Cached pages can contain an old initial time; JavaScript replaces it on load.

Versioned CSS and JavaScript are loaded only for pages using the shortcode, including clocks rendered in widgets or templates. Multiple shortcodes share the same assets and update timer.

## Screenshot

![GT Global Time horizontal, vertical, and custom-color clocks](screenshot.png)

## Development checks

No build step or npm dependencies are required.

```sh
php -l gt-global-time.php
php -l includes/cities.php
node --check gt-global-time-script.js
node --test tests/clock.test.js
wp --path=/path/to/wordpress eval-file /path/to/gt-global-time/tests/shortcode.php
```

Run the PHP regression checks with this plugin activated on a disposable WordPress installation. They cover rendering, validation, malicious inputs, city matching, asset loading, and every supported timezone and flag.

For a release, package the PHP/CSS/JavaScript files, `includes/`, `gt-flag-icons/` (including its license), `LICENSE`, `README.md`, `readme.txt`, and `screenshot.png` inside a folder named `gt-global-time`. Tests and the legacy `screenshot.png` do not need to be distributed. Before a WordPress.org submission, confirm the desired slug is available and that the `Contributors` entry is your WordPress.org username. Directory approval is a separate review.

## Changelog

### 1.0.1

- Validate shortcode styling and escape all dynamic HTML output.
- Accept spaces, lowercase accented names, and accent-free city aliases.
- Synchronize updates with minute boundaries and resume correctly after tab suspension.
- Cache formatters and isolate unsupported browser timezones.
- Load versioned assets only where needed, including late-rendered shortcodes.
- Improve responsive layouts, flag proportions, and accessible markup.
- Standardize plugin metadata, document all supported cities, and include licenses and regression checks.

### 1.0

- Initial shortcode-based city clocks with optional flags and styling.

## License and credits

Plugin code is licensed under [GPL-2.0-or-later](LICENSE).

The 270 bundled square SVG flags are from [flag-icons v7.2.3](https://github.com/lipis/flag-icons/tree/v7.2.3/flags/1x1), copyright © 2013 Panayiotis Lipiridis, licensed under the [MIT license](gt-flag-icons/LICENSE). See [the flag notice](gt-flag-icons/NOTICE.md) for source details.
