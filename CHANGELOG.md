# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.13.0] - 2026-12-28

### Added

- Updated bundled assets to `lucide-static` `1.96.0` (2212 Lucide symbols; 13 new icons: `badge-off`, `calendar-day-first`, `calendar-day-last`, `calendar-dot`, `car-plug`, `car-zap`, `laptop-minimal-off`, `laptop-minimal-x`, `leather-off`, `parallelogram`, `search-plus`, `tag-cog` and `user-clock`). `simple-icons` bumped to `16.42.0` (3480 brand logos; 2 new: Simple Icons Standard and Singlepath).

### Changed

- Upstream artwork refresh: `bitcoin`, `git-branch-plus`, `joystick`, `lasso-select`, `mail-search` and `regex` (lucide-static) plus `deepgram` and `qwen` (simple-icons) were redrawn upstream. No icons were removed or renamed; all 69 compatibility aliases are unchanged.

### Tested

- PHPUnit 58 tests, 264 assertions on PHP 8.6; PHPCS, ESLint and generated asset checks passed.
- Docker WordPress 6.0, 6.8 and 7.2, PHP 8.3, ACF free 6.8.13.1: 20 Playwright tests passed on each version. ACF Pro 6.8.12 on WordPress 7.2: 3 Playwright tests passed.
- Compatibility probe against 1.12.0 confirmed identical resolution for all 2199 previous Lucide icons, 69 aliases and 3478 brand icons; rendered output differs only for the eight upstream-redrawn icons listed above.

## [1.12.0] - 2026-12-21

### Added

- Updated bundled assets to `lucide-static` `1.94.0` (2199 Lucide symbols; 15 new icons: `circle-dollar-sign-off`, `circle-small-off`, `circles-small`, `clock-x`, `duck`, `egg-crack`, `folder-box`, `hammer-ball-peen`, `leather`, `shield-arrow-right-enter`, `table-dictionary`, `trowel`, `user-question-mark`, `user-round-question-mark` and `wardrobe`). `simple-icons` remains `16.41.0` with 3478 brand logos.

### Changed

- Existing Lucide artwork, stored values, public APIs and all 69 compatibility aliases are unchanged. The upstream 1.91.0 to 1.94.0 comparison found no removed icons or renames.
- Corrected the upstream update instructions so sprite minification runs before byte index generation.

### Tested

- PHPUnit 58 tests, 264 assertions on PHP 8.6 and PHP 7.4; PHPCS, ESLint and generated asset checks passed.
- Docker WordPress 6.0, 6.8 and 7.2, PHP 8.3, ACF free 6.8.13.1: 20 Playwright tests passed on each version. ACF Pro 6.8.12 on WordPress 7.2: 3 Playwright tests passed.
- Compatibility probe against 1.11.1 confirmed identical rendering and resolution for all 2184 previous Lucide icons, 69 aliases and 3478 brand icons.

## [1.11.1] - 2026-12-21

### Fixed

- Restored self-closing SVG shapes after `wp_kses()` on WordPress 7.2, keeping symbol batches valid and preventing unnecessary full sprite fallback.
- Stabilized Playwright symbol target waits.

### Tested

- WordPress 7.2 default and ACF Pro suites, plus the previous WordPress 6.0 and 6.8 matrix.
- PHPUnit 58 tests, 264 assertions; Playwright 20 default tests and 3 Pro tests.

## [1.11.0] - 2026-12-21

### Added

- Added bounded admin symbol batches with a full sprite fallback.
- Added Docker WordPress test infrastructure and ACF Pro repeater and flexible content coverage.

### Fixed

- Fixed custom icon viewBox, search labels, async picker state and accessible toggle and clear controls.
- Hardened custom SVG sanitization, storage validation and request input handling.
- Improved build asset validation and removed unsafe batch translation scripts.

### Tested

- WordPress 6.0 and 6.8, PHP 7.4 and 8.3, ACF 6.8 free and ACF Pro 6.8.12.
- PHPUnit 57 tests, 263 assertions; Playwright 20 default tests and 3 Pro tests.
- Compatibility probe against 1.10.0 confirmed identical bundled rendering, aliases and valid custom icon output.

## [1.10.0] - 2026-12-14

### Added

- Updated bundled assets to `lucide-static` 1.91.0 (2184 Lucide symbols; 3 new icons: `big-wave`, `house-crack-ground`, `volcano`). `simple-icons` bumped to `16.41.0`: 1 new brand logo (Turbopack), brand count 3478.

### Changed

- Upstream artwork refresh: `mountain` and `mountain-snow` (lucide-static) and `apache` (simple-icons) were redrawn upstream. No renames, no alias changes.

## [1.9.1] - 2026-12-10

### Fixed

- WordPress 7.2 compatibility for custom icons. Since 7.2, `wp_kses()` serializes empty SVG shape elements without the closing solidus, so a stored icon such as `<path d="M1 1h8"/>` came back as `<path d="M1 1h8">`. The picker builds its sprite with `DOMParser` in `image/svg+xml` mode, which rejects that as invalid XML, so the custom-icon sprite (`#mudrava-lucide-sprite-custom`) and its previews disappeared on 7.2 sites. Shape elements (`circle`, `ellipse`, `line`, `path`, `polygon`, `polyline`, `rect`) are restored to self-closing form after sanitization, keeping both the stored icon file and the markup sent to the picker valid XML. Icons stored before 7.2 are normalized on read as well.

### Changed

- Tested up to WordPress 7.2.
- Bundled icon library pointer advanced to `lucide-static` 1.89.0. The shipped sprite and data are byte-identical to 1.88.0: the only upstream change re-serialized arc flags in `camcorder` and `camcorder-off`, which the minifier normalizes. No new icons, no renames, no alias changes.

## [1.9.0] - 2026-12-07

### Added

- Updated bundled assets to `lucide-static` 1.88.0 (2181 Lucide symbols; 41 net new icons: the `person-*` accessibility family (`person`, `person-running`, `person-sitting`, `person-swimming`, `person-walking`, `person-walking-cane`, `person-wheelchair`, `persons-holding-hands` and more), the `link-*` family (`link-horizontal`, `link-horizontal-off`, `link-broken`, `link-interlocked`, `link-off`), `grid-lines`, `circle-list`, `square-list`, `camcorder`, `display-port`, `hands-folded`, `house-plus-center`, `search-sparkles`, `user-round-stethoscope`, `bug-stop`, `bug-x`, `app-window-x`, `rectangle-vertical-arrow-down` and more). `simple-icons` bumped to `16.40.0`: 1 new brand logo (Brave Origin), brand count 3477, no artwork changes.

### Changed

- Upstream renamed eleven icons; stored values keep rendering through the compatibility alias layer: `link-2` to `link-horizontal`, `link-2-off` to `link-horizontal-off`, `unlink-2` to `link-horizontal-broken` (byte-identical artwork), plus `accessibility` to `person-wheelchair-mobility`, `bike` to `person-cycling`, `unlink` to `link-broken`, `person-standing` to `person-arms-spread`, `navigation-2` to `navigation-vertical`, `navigation-2-off` to `navigation-vertical-off`, `square-split-horizontal` to `square-axis-vertical`, `square-split-vertical` to `square-axis-horizontal` (redrawn successors).

## [1.8.0] - 2026-11-30

### Added

- Updated bundled assets to `lucide-static` 1.84.0 (2151 Lucide symbols; 49 net new icons: the sports family `baseball`, `basketball`, `beach-ball`, `bowling`, `boxing-glove`, `football`, `football-helmet`, `golf-ball`, `ice-skate`, `shuttlecock`, `table-tennis`, `tennis-ball`, the text alignment family `square-text-align-*`, `chevrons-down-up-offset`, `chevrons-right-left-offset`, `columns-2-plus-*`, `rows-2-plus-*`, `elevator`, `train-high-speed`, `steering-wheel`, `balcony`, `braces-sigma`, `stairs-arrow-*`, `screwdriver`, `trash-leaf`, `mail-send`, `plane-off`, `globe-clock`, `file-text-sparkles`, `image-sparkles`, the `app-window(-mac)-plus/minus` family and more). `simple-icons` bumped to `16.39.0`: 4 new brand logos (AI SDK, Browserslist, EVE, Open VSX), brand count 3476.

### Changed

- Upstream rename `rectangle-landscape-play` to `rectangle-horizontal-play`; the artwork is byte-identical and stored values with the old name keep rendering through the compatibility alias.

## [1.7.0] - 2026-11-23

### Added

- Updated bundled assets to `lucide-static` `1.78.0` (2102 Lucide symbols). Adds 55 new icons including the `arrows-`/`carets-`/`chevrons-*-axis` resize families, the `bot-*` family, `cinema`, `chocolate-bar`, `doghouse`, `jacket`, `warehouse-waves`, `nigerian-naira`, `graph-path`, `diagram-sankey` and `folder-network`. `simple-icons` bumped to `16.38.1`: brand artwork refresh with updated Marko and Netlify colors and paths (brand count 3472 unchanged).
- Added a complete Georgian translation (`languages/mudrava-acf-lucide-field-ka.po` and `.mo`), bringing the bundled set to 28 languages. Written by hand following the established Georgian terminology of WordPress core.

### Changed

- Extended the compatibility alias layer (`data/compat-aliases.json`) for icons renamed upstream between 1.73.0 and 1.78.0: `fold-horizontal`, `fold-vertical`, `unfold-horizontal` and `unfold-vertical` now resolve to the `arrows-*-axis-dashed` family, `triangles-centerline-dashed-*` to `carets-to-axis-dashed-*` and `square-centerline-dashed-*` to `square-axis-dashed-*` (verified as the same rendered geometry, redrawn with consistent naming). The existing `flip-horizontal-2` and `flip-vertical-2` aliases were repointed to the renamed `carets-to-axis-dashed-*` successors so their stored values keep rendering. Stored post values are never rewritten.

### Tested

- Verified compatibility with WordPress 7.1.5 on PHP 8.5 (activation, picker search and pagination, REST catalog, `[lucide_icon]` shortcode, custom icon upload, alias-layer rendering of all 1.78.0 renames).

## [1.6.0] - 2026-11-16

### Added

- Updated bundled assets to `lucide-static` `1.73.0` (2055 Lucide symbols, 3472 brand logos). Adds 34 icons, including the `stroke-line-cap-*` and `stroke-line-join-*` editor glyphs, the new `*-enter`/`*-exit` arrow family, `asterism`, `cap`, `cheese`, `graph-ring`, `mound-shovel`, `route-arrow-right`, `text-pen`, `question-mark` and `exclamation-mark`. `simple-icons` bumped to `16.38.0` (+2 brand logos).

### Changed

- Extended the compatibility alias layer (`data/compat-aliases.json`) for the upstream rename in Lucide 1.73.0 (`*-arrow-out-*` became `*-arrow-*-exit`, verified byte-identical artwork): `circle-arrow-out-down-left`, `circle-arrow-out-down-right`, `circle-arrow-out-up-left`, `circle-arrow-out-up-right`, `square-arrow-out-down-left`, `square-arrow-out-down-right`, `square-arrow-out-up-left` and `square-arrow-out-up-right` now resolve to their renamed twins. Stored post values are never rewritten.

### Tested

- Verified compatibility with WordPress 7.1.4 on PHP 8.5 (activation, picker search and pagination, REST catalog, `[lucide_icon]` shortcode, custom icon upload, alias-layer rendering of all 1.73.0 renames).

## [1.5.1] - 2026-11-16

### Added

- 14 new complete translations: Catalan (`ca`), Czech (`cs`), Danish (`da`), Greek (`el`), Galician (`gl`), Croatian (`hr`), Hungarian (`hu`), Indonesian (`id`), Norwegian Bokmål (`nb`), Portuguese Portugal (`pt_PT`), Romanian (`ro`), Slovak (`sk`), Slovenian (`sl`) and Serbian (`sr`), each using the established WordPress core terminology of that language.
- Complete Russian (`ru`) and Swedish (`sv`) translations. Swedish adopts the approved community strings from translate.wordpress.org as its base. The bundled set now covers 27 locales.

### Changed

- Completed the existing 11 bundled catalogs: every string added in 1.3 to 1.5 (custom icon library, unknown-value handling, picker status labels) is now translated in all shipped languages instead of falling back to English. Terminology follows each catalog's established style.
- Fixed the Russian base strings reviewed on translate.wordpress.org (typos and untranslated terms) before shipping.
- `scripts/make-pot.php` now derives the catalog version from the plugin header instead of a hardcoded one.

## [1.5.0] - 2026-11-09

### Added

- Updated bundled assets to `lucide-static` `1.70.0` (2029 Lucide symbols, 3470 brand logos). Adds 14 icons, including the `*-exclamation-point` family, `diagram-flow-horizontal`/`diagram-flow-vertical`, `square-dashed-search`, `package-question-mark`, `moped` and `mango`. `simple-icons` bumped to `16.37.0` (+3 brand logos).

### Changed

- Extended the compatibility alias layer (`data/compat-aliases.json`) for the upstream rename in Lucide 1.70.0 (`*-alert` and `*-warning` became `*-exclamation-point`, verified byte-identical artwork): `badge-alert`, `battery-warning`, `book-alert`, `circle-alert`, `clock-alert`, `cloud-alert`, `mail-warning`, `message-circle-warning`, `message-square-warning`, `octagon-alert`, `search-alert`, `shield-alert` and `triangle-alert` now resolve to their renamed twins. Stored post values are never rewritten.

### Tested

- Verified compatibility with WordPress 7.1.4 on PHP 8.5 (activation, picker search and pagination, REST catalog, `[lucide_icon]` shortcode, custom icon upload, alias-layer rendering of all 1.70.0 renames).

## [1.4.0] - 2026-11-02

### Added

- Updated bundled assets to `lucide-static` `1.66.0` (2015 Lucide symbols, 3467 brand logos). Adds 121 icons, including the full alphabet glyph sets (`letter-a` to `letter-z`, `circle-letter-*`, `square-letter-*`) and the expanded database and archive families. `simple-icons` `16.36.0` unchanged, already current upstream.
- Verified compatibility with WordPress 7.1.4 on PHP 8.5 (activation, picker search and pagination, REST catalog, `[lucide_icon]` shortcode, custom icon upload, alias-layer rendering of the 1.66.0 renames).

### Changed

- Extended the compatibility alias layer (`data/compat-aliases.json`) for icons renamed upstream between Lucide 1.61.0 and 1.66.0: `archive-restore` -> `archive-arrow-up`, `bold` -> `letter-b`, `circle-parking` -> `circle-letter-p`, `circle-parking-off` -> `circle-letter-p-off`, `copyright` -> `circle-letter-c`, `heading` -> `letter-h`, `square-m` -> `square-letter-m`, `square-parking` -> `square-letter-p`, `square-parking-off` -> `square-letter-p-off`. Stored post values are never rewritten.

## [1.3.0] - 2026-10-26

### Added

- Updated bundled assets to `lucide-static` `1.61.0` and `simple-icons` `16.36.0` (1903 Lucide symbols, 3467 brand logos).

### Changed

- Extended the compatibility alias layer (`data/compat-aliases.json`) for icons renamed upstream since Lucide 1.38.0: `album` -> `square-bookmark`, `book-marked` -> `book-bookmark`, `building-2` -> `building-complex`, `flip-horizontal-2` -> `triangles-centerline-dashed-vertical`, `flip-vertical-2` -> `triangles-centerline-dashed-horizontal`, `music` -> `eighth-notes`, `music-2` -> `eighth-note`, `music-3` -> `half-note`, `music-4` -> `sixteenth-notes`, `trash-2` -> `trash`. Stored post values are never rewritten.
- `scripts/build-sprites.mjs` now rewrites the library version constants regardless of `define( ... )` spacing, so the WordPress code style in the main plugin file no longer breaks the sprite build.

## [1.2.1] - 2026-09-18

### Fixed

- Admin screens no longer fatal with a PHP `Error: Call to undefined function acf_get_setting()` when the
  plugin is active while ACF is deactivated. `mudrava_lucide_field_upload_capability()` now mirrors the
  existing guard in the field class and falls back to `manage_options`.

### Changed

- Verified compatibility metadata for WordPress 7.1.1: activation, Custom Icons settings page, REST icon
  catalog and `[lucide_icon]` shortcode smoke-tested on PHP 8.5.

## [1.2.0] - 2026-08-31

### Added

- Updated bundled assets to `lucide-static` `1.38.0` and `simple-icons` `16.29.0`.
- Added a lazy REST icon catalog (`wp-json/mudrava-lucide/v1/icons`) that replaces the ~600 KB inlined admin payload; the catalog is restricted to logged-in users via the `mudrava_lucide_field_icons_permission` filter.
- Added a byte-offset sprite index (`data/lucide-index.php`, `data/simple-index.php`) so each render reads only the matching symbol slice instead of scanning and regex-parsing the whole sprite file.
- Added build-time search tags (`data/lucide-tags.php`, `data/simple-tags.php`) and a canonical SVG allowlist (`data/allowed-svg.json`) enforced at build time and mirrored at runtime through `wp_kses`.
- Added a compatibility alias layer (`data/compat-aliases.json`) that maps icon names removed upstream in Lucide 1.38.0 (`angry`, `annoyed`, `frown`, `history`, `laugh`, `meh`, `podcast`, `smile`, `smile-plus`) to their canonical replacements; stored post values are never rewritten.
- Added a `[lucide_icon]` shortcode and `mudrava_lucide_icon_svg_args` / `mudrava_lucide_icon_svg` filters.
- Added a custom SVG icon library: site owners can upload plain SVG icons under Settings → Custom Icons (capability configurable via the `mudrava_lucide_field_upload_permission` filter). Uploads are parsed with `DOMDocument` (`LIBXML_NONET`), reduced to the same shape allowlist as the bundled sets via `wp_kses()` and stored as standalone sanitized files; the raw upload never reaches disk. Custom icons are addressable as `custom:<name>` in the field, the picker (per-symbol `viewBox` honored in sprites and previews) and the shortcode/helper, and their inline output carries the `mudrava-lucide-icon-svg--custom` variant without forced paint. Manifest entries whose files went missing are pruned automatically.
- Added a `sprite` render mode to the helper/shortcode that queues symbols into a footer sprite sheet; inline SVG remains the default.
- Added minified sprite pipeline scripts (`scripts/build-sprites.mjs`, `scripts/minify-assets.mjs`, `scripts/build-assets.php`) with `--check` modes, plus PHPUnit tests, PHPCS and ESLint configurations.

### Changed

- Sprite and data file reads now go through the WordPress filesystem API (`WP_Filesystem`) instead of direct PHP filesystem calls.
- Unknown icon values no longer block saving by default. They are collected in a short-lived global transient and surfaced as a dismissible admin notice; the new per-field **Unknown Icon Values** setting (`warn`/`error`) controls strict blocking. The previous hard-fail behavior can be restored per field.
- The admin picker now fetches catalog data on demand and renders preview sprites sourced from the REST payload instead of localized option objects.
- Sprite assets are shipped minified via SVGO while the non-minified SVG sources stay untouched for the PHP index.

### Fixed

- Inline frontend rendering no longer embeds `<symbol>` wrappers inside `<svg>`, which made helper and shortcode output invisible.
- Restored the default icon size rule and the `:not()` brand modifier selector in `assets/css/field.css`.
- Active descendant and option element IDs are guaranteed in the picker combobox for screen readers.
- Picker options now apply the `mudrava-lucide-icon-svg--brand` / `--lucide` variant classes with matching `fill`/`stroke` attributes, so brand logos render as filled silhouettes instead of outlines.
- Local test sites install the plugin through `scripts/sync-live.sh` (production-file mirror) instead of linking the whole repository, so admin runtime and Plugin Check evaluate exactly the shipped payload.

### Security

- All stored and rendered icon markup passes through a strict element/attribute allowlist; `<symbol>` wrappers and disallowed elements are unwrapped or dropped, event-handler attributes and external references (`href`, `xlink:href`) are never allowed.

### Deprecated

- `mudrava_lucide_field_get_sprite_symbols()` and `mudrava_lucide_field_get_brand_sprite_symbols()` are superseded by `mudrava_lucide_field_parse_sprite_symbols()`; back-compat wrappers ship in 1.2.0 and will be removed in 1.3.

## [1.1.0] - 2026-04-30

### Added

- Added a separate Simple Icons `16.18.0` brand icon bundle with 3,400+ brand logos.
- Added `simple:<slug>` values for new brand icon selections, for example `simple:facebook`.
- Added legacy fallback resolution for unprefixed social values such as `facebook`, `instagram`, `twitter`, and `youtube` when Lucide no longer contains them.
- Added third-party notices and brand-logo usage guidance.

### Changed

- Updated bundled Lucide assets to `lucide-static` `1.14.0`.
- Updated the admin picker to search Lucide icons and Simple Icons brand logos together while keeping the icon sources separate.
- Improved picker search result ranking and labels so direct brand matches appear before Lucide tag-only matches.
- Render Simple Icons brand logos as fill-based inline SVGs and Lucide icons as stroke-based inline SVGs.

## [1.0.1] - 2026-04-30

### Fixed

- Render frontend helper output as inline SVG instead of external sprite references, improving reliability with CDN domains, HTTPS/domain rewrites, CSP, MIME handling, and optimization plugins.
- Avoid stale transient icon lists after sprite updates by parsing the bundled sprite once per request.
- Preserve open picker stacking above ACF Repeater and Flexible Content rows.

### Changed

- Validate saved icon names against the bundled local sprite.
- Clarify the ACF 6.0+ requirement.
- Document Lucide v1 brand icon behavior and warn against blindly replacing the bundled sprite with `lucide-static@latest`.

## [1.0.0] - 2026-03-07

### Added

- Initial WordPress.org release
- Visual icon picker with 1,500+ Lucide icons
- Real-time search and filter functionality
- Icon name or SVG return format options
- `mudrava_get_lucide_icon()` helper function for template use
- Allow null option for optional icon selection
- Default value configuration
- Custom placeholder text setting
- Keyboard navigation support (Escape to close, Enter to select)
- RTL language support
- Responsive grid layout for all screen sizes
- Native ACF styling integration
- Full compatibility with ACF Repeater and Flexible Content fields
- ACF Pro dependency check with admin notice
- Complete WordPress.org readme.txt with metadata

### Changed

- Lowered PHP requirement from 8.0 to 7.4 for wider compatibility
- Icon rendering now uses local sprite.svg file (no external requests)
- Removed external CDN dependencies (unpkg.com)
- All icon data is now served locally from plugin files

### Removed

- GitHub auto-updater system (not compatible with WordPress.org)
- External HTTP requests to CDN services
- Automatic target="_blank" link modification

### Technical Details

- Requires WordPress 6.0+
- Requires PHP 7.4+
- Requires ACF Pro 6.0+
- All icons loaded from local sprite.svg file
- Icon metadata from bundled icons.json file
- No external requests or third-party services
- Transient caching for sprite symbol list
