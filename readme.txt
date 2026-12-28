=== Mudrava Icon Field for ACF with Lucide ===
Contributors: mudrava
Tags: acf, advanced-custom-fields, icon picker, lucide, svg
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.13.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A professional ACF custom field type for selecting Lucide icons and Simple Icons brand logos with a visual picker.

== Description ==

**Mudrava Icon Field for ACF with Lucide** adds a new field type to Advanced Custom Fields (ACF) that allows users to select icons from the Lucide icon library and brand logos from Simple Icons through an intuitive visual picker. The selected icon value is stored in the database, making it lightweight and flexible for frontend rendering.

**Requirements**: This plugin requires [Advanced Custom Fields (ACF)](https://www.advancedcustomfields.com/) version 6.0 or higher to function.

= Features =

* **Visual Icon Picker** - Browse and select from 2,212 Lucide icons and 3,480 brand logos
* **Brand Icons** - Brand logos use Simple Icons values such as `simple:facebook`
* **Custom Icon Library** - Upload your own SVG icons under Settings, sanitized on upload and addressable as `custom:<name>`
* **Shortcode & Helper** - `[lucide_icon]` shortcode plus `mudrava_get_lucide_icon()` helper for templates
* **Smart Search** - Filter icons by name or tags instantly
* **Performant** - Lazy icon catalog and bounded admin symbol batches over local REST endpoints, byte-offset frontend sprite lookups, inline SVG output, paginated grid (100 icons per page)
* **Native ACF Look** - Seamlessly integrates with ACF's design language
* **Responsive** - Works on all screen sizes
* **Accessible** - Keyboard navigation support
* **Flexible Output** - Return icon value or full SVG markup
* **No External Requests** - All icon data is stored locally

= Usage =

After installing both ACF and this plugin:

1. Go to **Custom Fields > Add New**
2. Add a new field and select **Lucide Icon** as the field type
3. Configure the field settings (default value, return format, etc.)
4. Save your field group

= Template Examples =

**Get Icon Name:**

`<?php
$icon_name = get_field('your_field_name');
echo esc_html($icon_name); // Returns: 'rocket'
?>`

**Get SVG Markup (with return_format = 'svg'):**

`<?php
$icon_svg = get_field('your_field_name');
echo $icon_svg; // Returns: <svg>...</svg>
?>`

**Using the Helper Function:**

`<?php
// Basic usage
echo mudrava_get_lucide_icon('rocket');

// With custom attributes
echo mudrava_get_lucide_icon('rocket', [
    'class'  => 'my-custom-class',
    'width'  => 32,
    'height' => 32,
    'stroke' => '#ff0000',
    'title'  => 'Launch', // accessible title
    'mode'   => 'sprite', // 'inline' (default) or 'sprite'
]);
?>`

= Shortcode =

`[lucide_icon name="rocket" size="32" title="Launch"]`

Custom icons uploaded under Settings → Custom Icons are addressed as `custom:<name>`,
for example `[lucide_icon name="custom:my-logo" title="My Logo"]` or
`mudrava_get_lucide_icon( 'custom:my-logo' )`.

= About Custom SVG Icons =

Site owners can upload plain SVG icons under **Settings → Custom Icons**.
Uploads are parsed with `DOMDocument` (no network access) and reduced to the
same element and attribute allowlist as the bundled sets via `wp_kses()`, so
scripts, styles, embedded images and unsupported elements never reach storage.
Custom icons are stored as standalone files in the uploads directory, appear
in the picker search, and render with their own colors instead of a forced
currentColor tint.

= About Lucide Icons =

[Lucide](https://lucide.dev/) is a modern, open-source icon library with 2,212 carefully crafted icons. The bundled Lucide assets are from `lucide-static` 1.96.0 and are licensed under ISC.

= About Brand Icons =

Brand logos are bundled separately from [Simple Icons](https://simpleicons.org/) 16.42.0 and are saved with the `simple:` prefix, for example `simple:facebook`.

Simple Icons is distributed under CC0-1.0, but individual brand logos and trademarks may still be governed by each brand owner's guidelines and permissions. Check the relevant brand guidelines before using a logo in production. Source and guideline URLs from Simple Icons are bundled in `data/brand-icons-meta.json`.

== Installation ==

= Requirements =

Before installing this plugin, ensure you have:

* WordPress 6.0 or higher
* PHP 7.4 or higher
* **Advanced Custom Fields (ACF) 6.0 or higher** (required)

= Installation Steps =

1. Install and activate ACF (if not already installed)
2. Upload the `mudrava-acf-lucide-field` folder to `/wp-content/plugins/`
3. Activate the plugin through the 'Plugins' menu in WordPress
4. The new "Lucide Icon" field type will appear in ACF field type selection

= Via WordPress Admin =

1. Go to **Plugins > Add New > Upload Plugin**
2. Upload the plugin zip file
3. Click **Install Now** and then **Activate**

== Frequently Asked Questions ==

= Do I need ACF Pro for this plugin to work? =

No. The field type works with Advanced Custom Fields 6.0 or higher. It also works inside ACF Pro field groups such as Repeaters and Flexible Content.

= Will the plugin work if I deactivate ACF? =

No, the plugin will show an admin notice and the field type will not be available. You must keep ACF active.

= Does this plugin make external requests? =

No at runtime. All icon data is stored locally in the plugin files. No external API calls or CDN requests are made by the plugin. Maintainer build and upstream update scripts can make requests only when explicitly run.

= Where are the icons stored? =

Lucide SVG data is bundled in `assets/sprite.svg`. Brand logo SVG data is bundled in `assets/brand-sprite.svg`. Search metadata is built into `data/icons.json`, `data/brand-icons.json`, `data/lucide-tags.php`, `data/simple-tags.php` and byte-offset lookups in `data/lucide-index.php` and `data/simple-index.php`. The admin picker loads the catalog lazily through a local REST endpoint (`wp-json/mudrava-lucide/v1/icons`, logged in by default). Everything runs locally on your server.

= Why did social or brand icons disappear after updating Lucide assets? =

Lucide v1 removed most brand icons from the current packages. Version 1.1.0 updates Lucide to `lucide-static` 1.14.0 and adds a separate Simple Icons brand bundle, which is the recommended direction for brand logos. New brand values are saved as `simple:<slug>`, and legacy unprefixed social values such as `facebook`, `instagram`, `twitter`, or `youtube` are resolved against Simple Icons when they no longer exist in Lucide.

= What happens if an icon name was removed in a library update? =

Saved values are never rewritten. Icons removed in earlier `lucide-static` releases - 1.38.0 (`angry`, `annoyed`, `frown`, `history`, `laugh`, `meh`, `podcast`, `smile`, `smile-plus`), 1.66.0 (`archive-restore`, `bold`, `circle-parking`, `circle-parking-off`, `copyright`, `heading`, `square-m`, `square-parking`, `square-parking-off`), 1.70.0 (`badge-alert`, `battery-warning`, `book-alert`, `circle-alert`, `clock-alert`, `cloud-alert`, `mail-warning`, `message-circle-warning`, `message-square-warning`, `octagon-alert`, `search-alert`, `shield-alert`, `triangle-alert`), 1.73.0 (`circle-arrow-out-down-left`, `circle-arrow-out-down-right`, `circle-arrow-out-up-left`, `circle-arrow-out-up-right`, `square-arrow-out-down-left`, `square-arrow-out-down-right`, `square-arrow-out-up-left`, `square-arrow-out-up-right`) and 1.78.0 (`fold-horizontal`, `fold-vertical`, `unfold-horizontal`, `unfold-vertical`, `triangles-centerline-dashed-horizontal`, `triangles-centerline-dashed-vertical`, `square-centerline-dashed-horizontal`, `square-centerline-dashed-vertical`) - are mapped to canonical replacements in `data/compat-aliases.json`, for example `smile` renders as `face-slightly-smiling` and `triangle-alert` as `triangle-exclamation-point`. Unknown values that have no alias keep saving and surface as a dismissible admin notice; set the field setting "Unknown Icon Values" to "error" to make validation strict instead.

= Can I use this with ACF Repeater or Flexible Content fields? =

Yes, the Lucide Icon field works perfectly within Repeater fields, Flexible Content fields, and any other ACF field groups.

= What format does the field return? =

You can configure the return format in the field settings:
* **Icon Name** - Returns the icon value as a string (e.g., "rocket" or "simple:facebook")
* **SVG Markup** - Returns the complete SVG HTML code

= How do I customize the icon appearance? =

Use the `mudrava_get_lucide_icon()` helper function with custom attributes for width, height, stroke color, fill color, and CSS classes.

= Is the plugin translation-ready? =

Yes. The plugin ships complete translations for 28 languages: Catalan, Czech, Danish, German, Greek, Spanish, French, Galician, Georgian, Croatian, Hungarian, Indonesian, Italian, Japanese, Norwegian Bokmål, Dutch, Polish, Portuguese (Brazil), Portuguese (Portugal), Romanian, Russian, Slovak, Slovenian, Serbian, Swedish, Turkish, Ukrainian and Simplified Chinese, with the text domain `mudrava-acf-lucide-field`. Additional languages and community corrections are welcome on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/mudrava-acf-lucide-field/); approved translations are delivered automatically as WordPress language packs.

== Privacy ==

**Data Collection:**

This plugin does not collect or transmit personal data to third parties. It stores icon selections in post meta and, when custom icons are used, stores sanitized SVG files and manifest metadata in the WordPress uploads directory.

**External Requests:**

Runtime icon rendering does not make external HTTP requests. All icon data is stored locally and served from your WordPress installation. Maintainer build and upstream update tools can make requests only when explicitly run.

**Cookies:**

This plugin does not set its own cookies. WordPress and ACF may use authentication or admin cookies.

**Third-Party Services:**

This plugin does not integrate with or send data to third-party services at runtime.

== Changelog ==

= 1.13.0 - 2026-12-28 =

### Added

- Updated bundled assets to `lucide-static` `1.96.0` (2212 Lucide symbols; 13 new icons: `badge-off`, `calendar-day-first`, `calendar-day-last`, `calendar-dot`, `car-plug`, `car-zap`, `laptop-minimal-off`, `laptop-minimal-x`, `leather-off`, `parallelogram`, `search-plus`, `tag-cog` and `user-clock`). `simple-icons` bumped to `16.42.0` (3480 brand logos; 2 new: Simple Icons Standard and Singlepath).

### Changed

- Upstream artwork refresh: `bitcoin`, `git-branch-plus`, `joystick`, `lasso-select`, `mail-search` and `regex` (lucide-static) plus `deepgram` and `qwen` (simple-icons) were redrawn upstream. No icons were removed or renamed; all 69 compatibility aliases are unchanged.

### Tested

- PHPUnit 58 tests, 264 assertions on PHP 8.6; PHPCS, ESLint and generated asset checks passed.
- Docker WordPress 6.0, 6.8 and 7.2, PHP 8.3, ACF free 6.8.13.1: 20 Playwright tests passed on each version. ACF Pro 6.8.12 on WordPress 7.2: 3 Playwright tests passed.
- Compatibility probe against 1.12.0 confirmed identical resolution for all 2199 previous Lucide icons, 69 aliases and 3478 brand icons; rendered output differs only for the eight upstream-redrawn icons listed above.

= 1.12.0 - 2026-12-21 =

### Added

- Updated bundled assets to `lucide-static` `1.94.0` (2199 Lucide symbols; 15 new icons: `circle-dollar-sign-off`, `circle-small-off`, `circles-small`, `clock-x`, `duck`, `egg-crack`, `folder-box`, `hammer-ball-peen`, `leather`, `shield-arrow-right-enter`, `table-dictionary`, `trowel`, `user-question-mark`, `user-round-question-mark` and `wardrobe`). `simple-icons` remains `16.41.0` with 3478 brand logos.

### Changed

- Existing Lucide artwork, stored values, public APIs and all 69 compatibility aliases are unchanged. The upstream 1.91.0 to 1.94.0 comparison found no removed icons or renames.
- Corrected the upstream update instructions so sprite minification runs before byte index generation.

### Tested

- PHPUnit 58 tests, 264 assertions on PHP 8.6 and PHP 7.4; PHPCS, ESLint and generated asset checks passed.
- Docker WordPress 6.0, 6.8 and 7.2, PHP 8.3, ACF free 6.8.13.1: 20 Playwright tests passed on each version. ACF Pro 6.8.12 on WordPress 7.2: 3 Playwright tests passed.
- Compatibility probe against 1.11.1 confirmed identical rendering and resolution for all 2184 previous Lucide icons, 69 aliases and 3478 brand icons.

= 1.11.1 - 2026-12-21 =

### Fixed

- Restored self-closing SVG shapes after `wp_kses()` on WordPress 7.2, keeping symbol batches valid and preventing unnecessary full sprite fallback.
- Stabilized Playwright symbol target waits.

### Tested

- WordPress 7.2 default and ACF Pro suites, plus the previous WordPress 6.0 and 6.8 matrix.
- PHPUnit 58 tests, 264 assertions; Playwright 20 default tests and 3 Pro tests.

= 1.11.0 - 2026-12-21 =

### Added

- Added bounded admin symbol batches with full sprite fallback.
- Added Docker and ACF Pro repeater and flexible content test coverage.

### Fixed

- Fixed custom icon viewBox, search labels, async picker state and accessible toggle and clear controls.
- Hardened custom SVG sanitization, storage validation and request input handling.
- Improved build asset validation and removed unsafe batch translation scripts.

### Tested

- WordPress 6.0 and 6.8, PHP 7.4 and 8.3, ACF 6.8 free and ACF Pro 6.8.12.
- PHPUnit 57 tests, 263 assertions; Playwright 20 default tests and 3 Pro tests.

= 1.10.0 - 2026-12-14 =

### Added

- Updated bundled assets to `lucide-static` `1.91.0` (2184 Lucide symbols; 3 new icons: `big-wave`, `house-crack-ground`, `volcano`) and `simple-icons` `16.41.0` (3478 brand logos; 1 new: Turbopack).

### Changed

- Upstream artwork refresh: `mountain` and `mountain-snow` (lucide-static) and `apache` (simple-icons) were redrawn upstream. No renames, no alias changes.

= 1.9.1 - 2026-12-10 =

### Fixed

- WordPress 7.2 compatibility for custom icons: `wp_kses()` in 7.2 serializes empty SVG shape elements without the closing solidus, so a stored icon such as `<path d="M1 1h8"/>` came back as `<path d="M1 1h8">`. The picker builds its sprite with `DOMParser` in `image/svg+xml` mode, which rejects that as invalid XML, so the custom-icon sprite and its previews disappeared on 7.2 sites. Shape elements (`circle`, `ellipse`, `line`, `path`, `polygon`, `polyline`, `rect`) are restored to self-closing form after sanitization, keeping both the stored icon file and the markup sent to the picker valid XML. Icons stored before 7.2 are normalized on read as well.

### Changed

- Tested up to WordPress 7.2.
- Bundled icon library pointer advanced to `lucide-static` 1.89.0. The shipped sprite and data are byte-identical to 1.88.0: the only upstream change re-serialized arc flags in `camcorder` and `camcorder-off`, which the minifier normalizes. No new icons, no renames, no alias changes.

= 1.9.0 - 2026-12-07 =

### Added

- Updated bundled assets to `lucide-static` `1.88.0` (2181 Lucide symbols; 41 net new icons, including the `person-*` accessibility family (`person`, `person-running`, `person-sitting`, `person-swimming`, `person-walking`, `person-walking-cane`, `person-wheelchair`, `persons-holding-hands` and more), the `link-*` family (`link-horizontal`, `link-horizontal-off`, `link-broken`, `link-interlocked`, `link-off`), `grid-lines`, `circle-list`, `square-list`, `camcorder`, `display-port`, `hands-folded`, `house-plus-center`, `search-sparkles`, `user-round-stethoscope`, `bug-stop`, `bug-x`, `app-window-x` and `rectangle-vertical-arrow-down`) and `simple-icons` `16.40.0` (3477 brand logos; 1 new: Brave Origin).

### Changed

- Upstream renamed eleven icons. Stored values keep rendering through the compatibility alias layer: `link-2` to `link-horizontal`, `link-2-off` to `link-horizontal-off`, `unlink-2` to `link-horizontal-broken` (byte-identical artwork), and `accessibility` to `person-wheelchair-mobility`, `bike` to `person-cycling`, `unlink` to `link-broken`, `person-standing` to `person-arms-spread`, `navigation-2` to `navigation-vertical`, `navigation-2-off` to `navigation-vertical-off`, `square-split-horizontal` to `square-axis-vertical`, `square-split-vertical` to `square-axis-horizontal` (redrawn successors per the upstream catalog).

= 1.8.0 - 2026-11-30 =

### Added

- Updated bundled assets to `lucide-static` `1.84.0` (2151 Lucide symbols; 49 net new icons, including the sports family `baseball`, `basketball`, `beach-ball`, `bowling`, `boxing-glove`, `football`, `football-helmet`, `golf-ball`, `ice-skate`, `shuttlecock`, `table-tennis`, `tennis-ball`, the text alignment family `square-text-align-*`, `chevrons-down-up-offset`, `chevrons-right-left-offset`, `columns-2-plus-*`, `rows-2-plus-*`, `elevator`, `train-high-speed`, `steering-wheel`, `balcony`, `braces-sigma`, `stairs-arrow-*`, `screwdriver`, `trash-leaf`, `mail-send`, `plane-off`, `globe-clock`, `file-text-sparkles`, `image-sparkles` and the `app-window(-mac)-plus/minus` family) and `simple-icons` `16.39.0` (3476 brand logos; 4 new: AI SDK, Browserslist, EVE, Open VSX).

### Changed

- Upstream rename `rectangle-landscape-play` to `rectangle-horizontal-play`. Stored values with the old name keep rendering through the compatibility alias, the artwork is byte-identical.

= 1.7.0 - 2026-11-23 =

### Added

- Updated bundled assets to `lucide-static` `1.78.0` (2102 Lucide symbols, 3472 brand logos; 47 net new icons, including the `arrows-`/`carets-`/`chevrons-*-axis` resize families, the `bot-*` family, `cinema`, `chocolate-bar`, `doghouse`, `jacket`, `warehouse-waves`, `nigerian-naira`, `graph-path`, `diagram-sankey` and `folder-network`) and `simple-icons` `16.38.1` (brand artwork refresh: updated Marko and Netlify colors and paths).
- Added a complete Georgian translation, bringing the bundled set to 28 languages. The translation follows the established Georgian terminology of WordPress core.

### Changed

- Extended the compatibility alias layer for icons renamed or redrawn upstream between 1.73.0 and 1.78.0: `fold-horizontal`, `fold-vertical`, `unfold-horizontal` and `unfold-vertical` now resolve to the `arrows-*-axis-dashed` family, `triangles-centerline-dashed-*` to `carets-to-axis-dashed-*` and `square-centerline-dashed-*` to `square-axis-dashed-*`, all verified as the same rendered geometry. The existing `flip-horizontal-2` and `flip-vertical-2` aliases were repointed to the renamed `carets-to-axis-dashed-*` successors. Stored values are never rewritten.

### Tested

- Verified compatibility with WordPress 7.1.5 on PHP 8.5: activation, icon picker search and pagination, REST catalog, `[lucide_icon]` shortcode, custom icon upload, and rendering of all 1.78.0 renames through the alias layer.

= 1.6.0 - 2026-11-16 =

### Added

- Updated bundled assets to `lucide-static` `1.73.0` (2055 Lucide symbols, 3472 brand logos; 34 new icons, including the `stroke-line-cap-*` and `stroke-line-join-*` editor glyphs, `asterism`, `cap`, `cheese`, `graph-ring`, `mound-shovel`, `route-arrow-right`, `text-pen`, `question-mark`, `exclamation-mark` and the new `*-enter`/`*-exit` arrow family) and `simple-icons` `16.38.0` (+2 brand logos).

### Changed

- Extended the compatibility alias layer for icons renamed upstream between 1.70.0 and 1.73.0 (`*-arrow-out-*` became `*-arrow-*-exit`): `circle-arrow-out-down-left`, `circle-arrow-out-down-right`, `circle-arrow-out-up-left`, `circle-arrow-out-up-right`, `square-arrow-out-down-left`, `square-arrow-out-down-right`, `square-arrow-out-up-left` and `square-arrow-out-up-right` now resolve to their renamed twins, which are byte-identical artwork. Stored values are never rewritten.

### Tested

- Verified compatibility with WordPress 7.1.4 on PHP 8.5: activation, icon picker search and pagination, REST catalog, `[lucide_icon]` shortcode, custom icon upload, and rendering of all 1.73.0 renames through the alias layer.

= 1.5.1 - 2026-11-16 =

### Added

- 16 complete new translations, bringing the bundled set to 27 locales: Russian, Swedish, Catalan, Czech, Danish, Greek, Galician, Croatian, Hungarian, Indonesian, Norwegian Bokmål, Portuguese (Portugal), Romanian, Slovak, Slovenian and Serbian. Each translation uses the established WordPress core terminology of its language, and Swedish adopts the approved community strings from translate.wordpress.org as its base.

### Changed

- Completed the existing 11 bundled catalogs: every string added in 1.3 to 1.5 (custom icon library, unknown-value handling, picker status labels) is now translated in all shipped languages instead of falling back to English.

= 1.5.0 - 2026-11-09 =

### Added

- Updated bundled assets to `lucide-static` `1.70.0` (2029 Lucide symbols, 3470 brand logos; 14 new icons, including the `*-exclamation-point` family, `diagram-flow-horizontal`/`diagram-flow-vertical`, `square-dashed-search`, `package-question-mark`, `moped` and `mango`) and `simple-icons` `16.37.0` (+3 brand logos).

### Changed

- Extended the compatibility alias layer for icons renamed upstream between 1.66.0 and 1.70.0 (`*-alert` and `*-warning` became `*-exclamation-point`): `badge-alert`, `battery-warning`, `book-alert`, `circle-alert`, `clock-alert`, `cloud-alert`, `mail-warning`, `message-circle-warning`, `message-square-warning`, `octagon-alert`, `search-alert`, `shield-alert` and `triangle-alert` now resolve to their renamed twins, which are byte-identical artwork. Stored values are never rewritten.

### Tested

- Verified compatibility with WordPress 7.1.4 on PHP 8.5: activation, icon picker search and pagination, REST catalog, `[lucide_icon]` shortcode, custom icon upload, and rendering of all 1.70.0 renames through the alias layer.

= 1.4.0 - 2026-11-02 =

### Added

- Updated bundled assets to `lucide-static` `1.66.0` (2015 Lucide symbols, 3467 brand logos; 121 new icons, including the full alphabet glyph sets `letter-*`, `circle-letter-*`, `square-letter-*` and the expanded database and archive families). `simple-icons` `16.36.0` is unchanged, it was already current.

### Changed

- Extended the compatibility alias layer for icons renamed upstream between 1.61.0 and 1.66.0: `archive-restore`, `bold`, `circle-parking`, `circle-parking-off`, `copyright`, `heading`, `square-m`, `square-parking` and `square-parking-off` now resolve to their current replacements (`archive-arrow-up`, `letter-b`, `circle-letter-p`, `circle-letter-p-off`, `circle-letter-c`, `letter-h`, `square-letter-m`, `square-letter-p`, `square-letter-p-off`). Stored values are never rewritten.

### Tested

- Verified compatibility with WordPress 7.1.4 on PHP 8.5: activation, icon picker search and pagination, REST catalog, `[lucide_icon]` shortcode, custom icon upload, and rendering of the 1.66.0 renames through the alias layer.

= 1.3.0 - 2026-10-26 =

### Added

- Updated bundled assets to `lucide-static` `1.61.0` and `simple-icons` `16.36.0` (1903 Lucide symbols, 3467 brand logos).

### Changed

- Extended the compatibility alias layer for icons renamed upstream since 1.38.0: `album`, `book-marked`, `building-2`, `flip-horizontal-2`, `flip-vertical-2`, `music`, `music-2`, `music-3`, `music-4` and `trash-2` now resolve to their current replacements. Stored values are never rewritten.

= 1.2.1 - 2026-09-18 =

* Fixed: the admin screens no longer fatal when the plugin is active but ACF is deactivated - the custom-icons capability lookup now falls back to `manage_options` instead of calling `acf_get_setting()` unconditionally.
* Tested: verified full compatibility with WordPress 7.1.1 - activation, Custom Icons settings page, REST catalog and `[lucide_icon]` shortcode smoke-tested on PHP 8.5.

= 1.2.0 - 2026-08-31 =

* Update bundled assets to `lucide-static` 1.38.0 and `simple-icons` 16.29.0.
* Replace the 600 KB admin payload with a lazy REST icon catalog.
* Replace regex sprite extraction with byte-offset index lookups (no full-file scans per render).
* Render icons as inline SVG by default and support a `sprite` mode with a footer sprite sheet.
* Add a compatibility alias layer (`data/compat-aliases.json`) for icon names removed upstream; saved values are never rewritten.
* Unknown icon values no longer block saving by default; they show a dismissible admin notice. A per-field "Unknown Icon Values" setting (`warn`/`error`) controls strict mode.
* Harden SVG handling with a build-time allowlist (`data/allowed-svg.json`) and runtime `wp_kses` sanitization.
* Add a custom SVG icon library: upload icons under Settings, sanitized against the same allowlist and stored as standalone files; addressable as `custom:<name>` in the field, picker, shortcode and helper.
* Add the `[lucide_icon]` shortcode with `mudrava_lucide_icon_svg_args` and `mudrava_lucide_icon_svg` filters.
* Bundle minified sprite assets and add scripted asset pipeline checks.
* Add PHPUnit unit tests and PHPCS/ESLint configs.

= 1.1.0 - 2026-04-30 =

* Update bundled Lucide assets to `lucide-static` 1.14.0.
* Add a separate Simple Icons 16.18.0 brand icon bundle with 3,400+ brand logos.
* Save new brand icon selections as `simple:<slug>`.
* Resolve legacy unprefixed social icon values against Simple Icons when Lucide no longer contains them.
* Add third-party notices and brand-logo usage guidance.

= 1.0.1 - 2026-04-30 =

* Render frontend helper output as inline SVG instead of external sprite references.
* Avoid stale transient icon lists after sprite updates.
* Improve keyboard focus and dropdown stacking in ACF Repeater/Flexible Content contexts.
* Validate saved icon names against the bundled local sprite.
* Clarify ACF 6.0+ requirement and Lucide v1 brand icon behavior.

= 1.0.0 - 2026-03-07 =

* Initial release
* Visual icon picker with 1,500+ Lucide icons
* Real-time search and filter functionality
* Icon name or SVG return format options
* Helper function for template use
* Allow null option for optional icon selection
* Default value configuration
* Custom placeholder text setting
* Keyboard navigation support
* RTL language support
* Responsive grid layout
* Native ACF styling integration
* Local sprite file (no external requests)
* Bundled icon metadata for instant search
* Full compatibility with ACF Repeater and Flexible Content fields

== Upgrade Notice ==

= 1.3.0 =
Updates bundled icon libraries to `lucide-static` 1.61.0 and `simple-icons` 16.36.0. Icons renamed upstream since 1.38.0 (`album`, `book-marked`, `building-2`, `flip-horizontal-2`, `flip-vertical-2`, `music`, `music-2`, `music-3`, `music-4`, `trash-2`) are aliased to their canonical replacements; saved values are never rewritten.

= 1.2.0 =
Updates bundled icon libraries to `lucide-static` 1.38.0 and `simple-icons` 16.29.0, reworks the admin picker to load lazily over REST, and makes unknown icon values non-blocking by default. Saved values are never rewritten; removed upstream icons are aliased to their canonical replacements.

= 1.1.0 =
Updates Lucide to 1.14.0 and moves brand logos to a separate Simple Icons bundle. New brand values use `simple:<slug>`; legacy social values are resolved automatically where possible.

= 1.0.1 =
Fixes frontend icon rendering reliability, especially on sites using CDN, HTTPS/domain rewrites, CSP, or optimization plugins. Also documents Lucide v1 brand icon changes.

= 1.0.0 =
Initial release of Mudrava Icon Field for ACF with Lucide.
