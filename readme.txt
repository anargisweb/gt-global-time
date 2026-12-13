=== GT Global Time ===
Contributors: anargis
Tags: world clock, time, timezones, shortcode, flags
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display live, 24-hour city clocks with optional country flags, responsive layouts, and customizable colors using a simple shortcode.

== Description ==

GT Global Time adds lightweight city clocks to posts, pages, and shortcode-capable widgets. No API keys, external services, settings page, or JavaScript libraries are needed.

* Horizontal and vertical layouts that fit narrow screens.
* Optional bundled country flags.
* Custom background, city-name, and time colors, plus city-name font weight.
* Case-insensitive city matching with optional accents and flexible spacing.
* Minute-aligned updates and automatic refresh when returning to a hidden tab.
* IANA timezones for daylight-saving handling.
* Versioned assets loaded only on pages using the shortcode.
* Server-rendered times remain visible without JavaScript.

Getting started:

`[gt_global_time]`

Horizontal clocks:

`[gt_global_time towns="ATHENS, MADRID, NEW YORK" layout="horizontal"]`

Without flags:

`[gt_global_time towns="ATHENS, MADRID, NEW YORK" layout="horizontal" show_flags="false"]`

Custom colors:

`[gt_global_time towns="ATHENS, MADRID, NEW YORK, TOKYO" layout="horizontal" town_color="#334155" time_color="#0f172a" font_weight="600" background_color="#f8fafc"]`

Accented or accent-free names:

`[gt_global_time towns="são paulo, bogotá, mexico city" layout="horizontal"]`

= Shortcode attributes =

* towns: Comma-separated supported city names. Defaults to ATHENS,MADRID,NEW YORK,LOS ANGELES,TOKYO,SYDNEY.
* layout: vertical (default) or horizontal. Invalid values use vertical.
* town_color: City-name color. Default: black.
* time_color: Time color. Default: black.
* background_color: Container background. Default: white.
* font_weight: normal (default), bold, bolder, lighter, or an integer from 1 to 1000.
* show_flags: true (default) or false. Also accepts 1/0, yes/no, and on/off.

Colors accept CSS named colors, transparent, currentColor, 3/4/6/8-digit hex values, and comma-separated rgb(), rgba(), hsl(), or hsla() values. RGB channels must all be 0–255 numbers or all 0–100% percentages. HSL saturation and lightness require percentages. Alpha accepts 0–1 or 0–100%. Unsupported or unsafe styling values use their defaults. Choose colors with sufficient contrast.

= Supported cities =

Version 1.0.1 includes 81 cities, primarily in Europe and the Americas, plus Tokyo and Sydney. It does not include every city or country.

Europe: AMSTERDAM, ATHENS, BERLIN, BRATISLAVA, BRUSSELS, BUDAPEST, BUCHAREST, COPENHAGEN, DUBLIN, HELSINKI, LISBON, LJUBLJANA, LONDON, LUXEMBOURG, MADRID, NICOSIA, OSLO, PARIS, PRAGUE, REYKJAVIK, ROME, SOFIA, STOCKHOLM, TALLINN, VIENNA, VILNIUS, WARSAW, ZAGREB, ZURICH.

Latin America: BOGOTÁ, BUENOS AIRES, MEXICO CITY, SANTIAGO, SÃO PAULO.

Canada: CALGARY, EDMONTON, MONTREAL, TORONTO, VANCOUVER.

United States: ALBUQUERQUE, ATLANTA, AUSTIN, BALTIMORE, BOSTON, CHARLOTTE, CHICAGO, COLORADO SPRINGS, COLUMBUS, DALLAS, DENVER, DETROIT, EL PASO, FORT WORTH, FRESNO, HOUSTON, INDIANAPOLIS, JACKSONVILLE, KANSAS CITY, LAS VEGAS, LONG BEACH, LOS ANGELES, LOUISVILLE, MEMPHIS, MIAMI, MILWAUKEE, NASHVILLE, NEW YORK, OKLAHOMA CITY, PHILADELPHIA, PHOENIX, PORTLAND, SACRAMENTO, SAN ANTONIO, SAN DIEGO, SAN FRANCISCO, SAN JOSE, SEATTLE, TUCSON, WASHINGTON.

Asia and Australia: TOKYO, SYDNEY.

PORTLAND means Portland, Oregon; WASHINGTON means Washington, DC; SAN JOSE means San Jose, California. Accents are optional. Unknown names are ignored; an entirely unsupported list produces no output.

= Privacy and external services =

The plugin stores no visitor data, creates no database tables, and makes no requests to external time or flag services. Flags are bundled locally. Live time uses the visitor's device clock. Keep the device clock and the server/browser timezone data up to date.

= Credits =

The bundled square flags are from flag-icons v7.2.3 by Panayiotis Lipiridis, distributed under the MIT license. The full notice is included in gt-flag-icons/LICENSE, with source details in gt-flag-icons/NOTICE.md.

Source: https://github.com/lipis/flag-icons/tree/v7.2.3/flags/1x1

== Installation ==

1. Upload the gt-global-time folder to wp-content/plugins/, or upload the release ZIP through Plugins > Add New > Upload Plugin.
2. Activate GT Global Time through the Plugins screen.
3. Add a Shortcode block to a page or post and enter [gt_global_time].
4. Optionally add attributes to choose supported cities, layout, flags, and colors.

Requires WordPress 6.0 or later and PHP 7.4 or later. The theme must include the standard wp_head() and wp_footer() hooks.

== Frequently Asked Questions ==

= Does the clock update without reloading? =

Yes. A browser with JavaScript and Intl.DateTimeFormat refreshes the clocks at minute boundaries and when returning to the tab. Background-tab timers are paused. Without JavaScript or support for a city's timezone, the initial server-rendered time remains visible but does not update.

= Is the time synchronized with a network time server? =

No. The initial display uses the server clock. Live updates use the visitor's device clock. This is a display utility, not an authoritative time service.

= Does daylight saving work? =

Yes, according to the server's and browser's IANA timezone data. No manual UTC offsets are used.

= Can I use several shortcodes on one page? =

Yes. Each can have its own layout, colors, and city list. They share the same assets and update timer.

= Do cached pages work? =

JavaScript replaces cached initial times on page load. Without JavaScript, the cached server-rendered times will not refresh.

= Why is a city missing? =

Only the 81 listed cities are supported. City names are case-insensitive, spaces are normalized, and accents are optional. Unsupported or empty names are skipped.

= Can I use the original version's shortcodes? =

Yes. The shortcode name, attribute names, and default cities are unchanged. Unsafe styling values now fall back to defaults. The default layouts have updated spacing and borders.

== Screenshots ==

1. Horizontal, vertical, and custom-color clocks with locally bundled country flags.

== Changelog ==

= 1.0.1 =
* Validate styling values and escape dynamic HTML output.
* Fix matching of spaced, lowercase accented, and accent-free city names.
* Align clock updates with minute boundaries and refresh after tab suspension.
* Reuse timezone formatters and isolate unsupported browser timezones.
* Load versioned assets only where needed, including late-rendered shortcodes.
* Improve responsive layouts, flag proportions, and accessible markup.
* Add complete city documentation, metadata, license notices, and regression checks.

= 1.0 =
* Initial release with shortcode-based city clocks, layouts, flags, and custom styling.

== Upgrade Notice ==

= 1.0.1 =
Security and reliability update: validates shortcode styling, fixes city matching and minute timing, and improves responsive layouts. Existing shortcodes remain supported.
