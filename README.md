# **Pressable Cache Management**

**Plugin Name:** Pressable Cache Management
**Description:** This plugin makes management of cache easy from the WordPress admin.
**Author:** Pressable Customer Support Team

---

## **Description**

Pressable Cache Management makes managing Batcache and Pressable Edge Cache settings from the WordPress admin easier instead of having to manage them from the Pressable Control Panel.

This plugin does not replace Batcache or the Pressable Control Panel but helps you manage their settings conveniently from the WordPress dashboard.

* **Contributors:** otarhe, wpjess, paulhtrott, georgestephanis
* **Tags:**
* **Requires at least:** WordPress 6.0
* **Tested up to:** WordPress 6.1

> The **Stable Tag** should indicate the Subversion tag of the latest stable version, or “trunk” if you use `/trunk/` for the stable release.

> Note that the `readme.txt` of the stable tag is considered the defining version for the plugin. If `/trunk/readme.txt` states that the stable tag is `4.3`, then `/tags/4.3/readme.txt` is what WordPress will use to display plugin information.

> Only the stable tag pointer is read from the trunk `readme.txt`. This allows developers to update the trunk documentation for in-development versions without exposing those details publicly until a new stable tag is released.

> If no stable tag is provided, WordPress assumes trunk is stable. However, specifying “trunk” explicitly is recommended to avoid confusion.

---

## **Installation**

1. Upload the plugin files to the `/wp-content/plugins/pressable-cache-management` directory, or install the plugin through the WordPress Plugins screen directly.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Use the **Settings → Pressable Cache Management** screen to configure the plugin.

---

## **Frequently Asked Questions**

**A question that someone might have**
An answer to that question.

**How can I install the plugin**
The plugin can be downloaded from the GitHub repository and installed manually via the WordPress plugin upload feature.

---

## **Screenshots**

1. This screenshot description corresponds to `screenshot-1.(png|jpg|jpeg|gif)`. The screenshot is taken from the `/assets` directory or the directory containing the stable readme file (`tags` or `trunk`). Screenshots in the `/assets` directory take precedence. For example, `/assets/screenshot-1.png` overrides `/tags/4.3/screenshot-1.png`.
2. This is the second screenshot.

---

## **Changelog**

#### **Version 6.6.7 (Dec 30, 2026)**

* Security: the Pressable API credentials (Client ID and Client Secret) that builds before October 2025 saved for the old API connection are now deleted from the database on the first wp-admin request after updating. Nothing has read them since the API connection was removed, but they stayed in wp_options until the plugin was uninstalled. If you connected the API in an old version and never revoked that API application in MyPressable, revoke it there too: deleting the saved copy does not cancel the secret.
* Security: Extend Batcache, Exclude Pages from Batcache and Flush Batcache for WooCommerce product pages now flush the cache only after their mu-plugin file has really been copied or removed. These checks run on every wp-admin request, including admin-ajax.php for logged-out visitors, so when the file could not be written or removed (read-only or full disk) every such request flushed the whole object cache.
* Security: the admin bar flush scripts and their nonce are now printed only for users who get the Cache Management menu. They were printed on every wp-admin page for any logged-in user; the capability check already stopped those users from flushing.
* Security: the Edge Cache Preload finish time and the Defensive Mode start time are now escaped before they are shown on the settings page.
* Security: added the direct file access check to remove_pressable_branding.php and wp-write-to-file-lib.php. Opening remove_pressable_branding.php directly ended in a PHP fatal error, which can show the server path.

#### **Version 6.6.5 (Dec 14, 2026)**

* Check for Updates: when the server has reached its hourly limit of update checks, the plugins page now shows a plain message (the site and plugin are fine, try again in about N minutes, or contact Pressable Support to have it updated) instead of a list of 403 API errors. It also no longer says "up to date" while checks are blocked.

#### **Version 6.6.4 (Dec 11, 2026)**

* Batcache status badge: the Stape Cookie Keeper (_sbp) tip now recommends turning Cookie Keeper off. The same-origin custom loader is listed as an alternative with its caveats: Lightweight 404s must be off for the site, its requests can be rate limited by the platform firewall (no platform change can be made for that), and it should be tested thoroughly.

#### **Version 6.6.3 (Dec 10, 2026)**

* Batcache status badge: the Stape Cookie Keeper (_sbp) tip now warns that the same-origin custom loader's script (for example /metrics/stape/dtag/v8.js) is served by WordPress, so it returns a 404 while Lightweight 404s is on in MyPressable. It says to turn Lightweight 404s off for the site to use the loader, or keep it on and turn Cookie Keeper off instead.

#### **Version 6.6.2 (Dec 8, 2026)**

* Flush cache for single page: the toolbar stylesheet is now loaded only when the admin bar is showing. Since 6.x it was also loaded for logged-out visitors whenever the option was on, which pulled toolbar.css, admin-bar.min.css and dashicons.min.css into every public page (and into cached copies). Visitors never saw a toolbar; the change only removes the unused CSS.

#### **Version 6.6.1 (Nov 13, 2026)**

* Batcache status check: responses served from a stored copy (`x-ac: HIT` from the Edge Cache, or `x-sc: HIT` from the preload cache) are skipped, so an old copy saved while Batcache worked can no longer show "Batcache Active". If every response is a stored copy, the status is "Status Unavailable".
* Flush Cache on Page Delete: the toggle description now matches the code. It flushes the whole object cache (which also clears Batcache) when a published post or page is trashed, permanently deleted or restored from the trash.

#### **Version 6.6.0 (Nov 11, 2026)**

**Batcache status check: finds the cause, not just the symptom**

* **Runtime trace.** When the homepage is not cached, one traced request (one-time token in a `wp_pcm_trace` cookie, so the edge and Batcache pass it to PHP and never store it) places a check after every hook callback. The first callback after which a `Set-Cookie` header, a blocking `Cache-Control` header or `batcache_cancel()` appears is the source. The alert shows the plugin/theme, `file.php:line`, function and hook. Code in `admin/custom-functions/batcache_trace.php`; every other request leaves that file at its first line.
* **Code search fallback.** If the trace cannot attribute a cookie, the active plugins, theme and must-use plugins are searched for the cookie name (4 s cap, cached 1 h). Code in `admin/custom-functions/batcache_diagnose.php`.
* **New statuses.** "Caching Blocked by a Header" (`no-store`, `no-cache`, `private`, `max-age=0`) and "Batcache Switched Off" (`WP_CACHE` false, drop-in missing or replaced, `max_age` 0, read from a visitor's request). Active third-party page cache plugins are listed.
* **Accuracy.** `Batcache-Set` / same-second `Batcache-Hit` with `max-age=0` or `s-maxage=0` no longer counts as active. A warning is shown when Batcache works but a header blocks Edge Cache.
* **Less load.** The page renders from the stored result; the server is asked again only when the result is missing or stale (30 min active, 5 min otherwise), after a flush or plugin/theme change, or on refresh.

#### **Version 6.5.1 (Nov 9, 2026)**

**Edge cases on the Edge Cache tab**

* WooCommerce Cart Caching without WooCommerce: "installed but not active" with an **Activate WooCommerce** link, or "not installed" with an **Install WooCommerce** link. An enabled setting is still shown ("Enabled — but WooCommerce is not active…") with Disable available.
* Cart Caching or Cache Preload on while Edge Cache is off: the card says it has no effect until Edge Cache is enabled again.
* Defensive Mode (`EC_DDOS`) now counts as Edge Cache on, so the tab no longer offers "Enable Edge Cache" or locks Purge, Preload and Cart Caching during an attack.
* WP Cloud "Authorization" errors on the beta endpoints explain that the feature may not be enabled for the site and to contact Pressable Support.

#### **Version 6.5.0 (Nov 9, 2026)**

**WooCommerce Cart Caching (WP Cloud beta)**

* New card on the Edge Cache tab. Shoppers with items in their cart normally bypass Edge Cache; with cart caching on they get the cached page and WooCommerce fills in the cart with JavaScript. Cart and checkout are never cached; logged-in users still bypass.
* Uses `query_ec_backend( 'woo_cart_cache' )` (GET for status, POST `enable=1|0`). Code in `admin/custom-functions/woo_cart_cache.php`; the request helper `pcm_edge_feature_request()` is shared with Cache Preload.
* Verify with a request that carries cart cookies: `x-ac` shows `HIT` instead of `BYPASS`.

#### **Version 6.4.2 (Nov 9, 2026)**

* Edge Cache Preload: fixed "cURL error 28 … after 2001 milliseconds" when turning preload on or off. `query_ec_backend()` defaults to a 2-second timeout; preload calls now pass 20 s (toggle) / 10 s (status), and a toggle error is double-checked with a status read so an applied change is shown as success.
* Footer: right side reads "Send feedback · PCM v6.4.2"; the Pressable Support footer link is removed.

#### **Version 6.4.1 (Nov 9, 2026)**

* Batcache status badge: after cookies are detected, one extra request is made as a returning visitor carrying them. The alert states whether the cookies are set only for first-time visitors (cache primes once a returning visitor loads the page, so it is cold after every flush) or on every request (never cached). Added Stape Conversion Tracking Cookie Keeper (`_sbp`) to the known cookie list.

#### **Version 6.4.0 (Nov 9, 2026)**

**Edge Cache Preload (WP Cloud beta)**

* New card on the Edge Cache tab. The preloader crawls the site from the front page, stores pages in a preload cache at the origin data center and refreshes them after purges. The panel shows on/off, crawl state, pages preloaded and Enable/Disable buttons, and polls every 10 seconds while a crawl runs.
* Uses the edge-cache mu-plugin's `query_ec_backend( 'preload' )` (GET for status, POST `enable=1|0` to toggle), the same signed channel Defensive Mode uses. Code in `admin/custom-functions/cache_preload.php`. Verify with the `x-sc` response header (`x-ac: MISS` + `x-sc: HIT` means the page came from the preload cache).

**Batcache Status Badge**

* The check now runs on the server (`pcm_probe_batcache()` in `admin/settings-page.php`), not in the browser. The browser `fetch()` read the Pressable edge cache, which can hold a copy of a Batcache miss (no `x-nananana` header) for up to a day, so the badge showed "Batcache Broken" on sites where Batcache worked.
* Each probe request carries a unique `fbclid[]=` value: the edge strips a plain `fbclid=` but not the array form, so every request reaches origin, and Batcache ignores any `fbclid` key, so the real homepage entry is tested. Up to three requests are made because Batcache stores a page on its second visit.
* Cookie interference is detected directly: Batcache never stores a response that sets a cookie. The badge shows "Batcache Blocked by Cookies" with the cookie names and the plugin that usually sets them.
* Alert panel under the header for every non-active result: observed facts, each cookie with its likely source and fix, and numbered next steps. Edge cases: HTTP 4xx/5xx homepage (incl. Defensive Mode challenge) → "Status Unavailable"; homepage in Exclude Pages → "Homepage Excluded"; short max-age called out.
* Results are stored for a day; a check runs at most once a minute unless the refresh button is clicked. "Status Unavailable" is shown when the site cannot be reached.

**Settings page**

* Footer shows the plugin version instead of the WordPress version and links to Send feedback (prefilled GitHub issue) and Pressable Support; the Batcache alert panel links to both.
* Removed the negative right margin on the page wrapper that made the page scroll sideways; the card grid collapses to one column under 1100px.

#### **Version 6.3.5 (Oct 23, 2026)**

* Flush Cache on Comment Delete now also flushes when a comment is trashed outside wp-admin (WP-CLI, the REST API and apps that use it, such as the WordPress mobile app). Its code was only loaded on wp-admin requests.

#### **Version 6.3.4 (Oct 23, 2026)**

* Advanced Post Cache deprecation: confirmed this plugin never calls Advanced Post Cache ($advanced_post_cache_object->flush_cache()), so it does not cause the "advanced-post-cache: this plugin is deprecated" PHP warning. Sites that log the warning have separate custom code (such as the "Flush Object Cache on Particular Page" mu-plugin or a line in wp-config.php) that needs updating.
* Fixed Batcache invalidation in the post-list Flush Cache link, the toolbar "Flush Cache for This Page" button and Flush Cache on Post/Page Edit: on object caches that keep the Batcache group local, wp_cache_set() was called with shifted arguments, so the version key was written to the default group with the group name as its value. The three copies are replaced by one helper, pcm_flush_batcache_url() in admin/custom-functions/flush_batcache_url.php.
* Toolbar "Flush Cache for This Page" now flushes and purges the right URL on sites installed in a subdirectory (the page path was appended to home_url(), repeating the subdirectory) and on pages with non-ASCII or percent-encoded slugs (the path was URL-decoded, so it no longer matched the key Batcache stores). A missing nonce or path no longer raises PHP warnings.
* Flush Cache on Post/Page Edit now also flushes a published post's old URL when the post is unpublished, trashed or its slug changes. Previously the old cached copy stayed live until it expired.
* Flush Cache on Page Delete: the "Last flushed at" timestamp was overwritten on every post save even when nothing was flushed; it is now written only when the cache is flushed. Published posts and pages deleted permanently without going to the trash now flush the cache as well.
* Flush Object Cache button: the flush ran only when the admin bar rendered, so the success notice could appear without anything being flushed. It now flushes as soon as the request is verified.
* Post-list Flush Cache link: a missing post ID no longer raises PHP warnings, responses are sent with wp_send_json(), and column.js now declares its jQuery dependency and uses filemtime() versioning.
* Defensive Mode: a WP_Error from the Edge Cache backend caused the fatal error "Cannot use object of type WP_Error as array". The error message is now shown instead.
* Security: Enable/Disable Edge Cache now also requires manage_options, matching Purge Edge Cache and Defensive Mode.
* Fixed the Edge Cache settings sanitize callback name (egde_ to edge_), which did not match the name registered with register_setting().
* Exclude Pages mu-plugin: no longer raises warnings under WP-CLI and cron, where REQUEST_URI is not set, and now matches excluded pages with or without a trailing slash and their paginated URLs (/about/page/2/), which never matched before because saved paths end in "/".
* WooCommerce Batcache manager mu-plugin: timestamps now use gmdate() instead of temporarily changing the PHP default timezone.
* Flush Cache on Comment Delete: added the ABSPATH direct-access guard and gmdate() timestamps.
* Uninstall: the recursive delete helper is renamed pcm_rrmdir() so it cannot collide with another plugin's rrmdir(), the object cache is flushed once instead of once per file, and the Defensive Mode options and Edge Cache status transient are now removed.
* Removed unused files: the empty admin/public/js/toolbar_remove_branding.js (still enqueued on every page) and the unreferenced remove-old-mu-plugins.php and remove-mu-plugins-batcache-on-uninstall.php duplicates.

#### **Version 6.3.3 (Sep 2, 2026)**

* Edge Cache tab: the Defensive Mode status check is now isolated so a failure in it can never affect the Enable/Disable Edge Cache controls or the Purge Edge Cache button, and a failure shows an error message instead of leaving the status on "Finding status".
* Security: removed the unused admin/custom-functions/cache-purge-admin-bar.php, whose pressable_cache_purge AJAX handler had neither a nonce nor a capability check.
* Fixed the Cache Settings link disappearing from the admin bar menu: its node id was the generic 'settings', so any other plugin registering an admin bar node with that id overwrote it. It now uses the namespaced id 'pcm-cache-settings', is shown to users with manage_options (the capability the settings page itself requires), is hidden only while viewing the plugin's own settings page, and is now also available in the front-end Flush Cache toolbar menu.

#### **Version 6.2.3 (Sep 2, 2026)**

* Fixed fatal error "Cannot redeclare class Batcache_Manager" on sites that still had the legacy hyphen-named mu-plugins/pcm-batcache-manager.php written by March-July 2026 builds alongside the current pcm_batcache_manager.php.
* pcm_batcache_manager.php: wrapped the Batcache_Manager class and its instantiation in a class_exists() guard so a duplicate copy of the mu-plugin can never cause a fatal.
* flush_batcache_for_woo_individual_page.php: removes the legacy mu-plugins/pcm-batcache-manager.php on both enable and disable. Also fixed the fresh-enable check, which could never be true after a successful copy, so the cache flush and activation notice now fire on first enable as intended.
* remove_old_mu_plugins.php: legacy cleanup now also removes hyphen-era mu-plugin files (pcm-batcache-manager.php and the pcm-cache-wpp-cookies-pages, pcm-exclude-pages-from-batcache, pcm-exclude-query-string-gclid and pcm-extend-batcache variants in the pressable-cache-management folder) and the pre-2023 top-level pcm_exclude_pages_from_batcache.php.
* Fixed unreadable hover state in the admin bar Cache Management menu: hovered items showed white text on the mint background (1.8:1 contrast); hover text is now navy #040024 (11.3:1 contrast).
* Admin bar CSS is now scoped to the plugin's own menu items and prefixed with #wpadminbar, with !important on its colours, so styling from other plugins and admin colour schemes can no longer change how the menu looks, and the plugin no longer restyles other plugins' admin bar items (two global rules were removed).
* The toolbar stylesheet now declares core's admin-bar.css as a dependency so it always loads after it, is enqueued on admin_enqueue_scripts/wp_enqueue_scripts only when the admin bar is showing, and uses filemtime() versioning instead of time() so browsers can cache it.
* Security: added nonce verification (check_ajax_referer) to the admin bar Flush Object Cache, Purge Edge Cache and Flush Object & Edge Cache AJAX handlers, which previously checked only user capability and were open to CSRF.
* Security: added nonce verification to the Defensive Mode status AJAX endpoint.
* Security: removed the unused admin/custom-functions/cache-purge-admin-bar.php, whose pressable_cache_purge AJAX handler had neither a nonce nor a capability check.

#### **Version 6.1.3 (Sep 2, 2026)**

* exclude_pages_from_batcache_mu_plugin.php: wrapped cancel_the_cache() and disable_edge_cache() in function_exists() guards, matching the pattern already used in the gclid mu-plugin template. Behavior is unchanged; the init hook still fires once.
* pressable_cache_management_mu_plugin_index.php: switched all require statements to require_once, so the loader safely skips any file another mechanism has already included.
* exclude_pages_from_batcache.php: the mu-plugins index and the exclude-pages mu-plugin are now overwritten whenever their content differs from the bundled source (md5 comparison, same approach as the WooCommerce Batcache manager sync), instead of only being written when absent. Previously, live sites kept their original copies indefinitely and never received fixes to these files.

#### **Version 6.1.2 (Sep 2, 2026)**

* Refactored cache flushing logic to improve clarity and maintainability

#### **Version 6.1.1 (Sep 1, 2026)**

* Added NULL-GUARD FIX for batcache manager plugin
* Bump wp-coding-standards/wpcs from 3.2.0 to 3.4.1 to handle vulnerability warning for

#### **Version 6.1.1 (Mar 17, 2026)**

**Filename Standardization**
* Renamed 25 PHP files from underscore to hyphen naming convention for consistency with WordPress coding standards
* Updated all require_once, include_once, copy(), and plugin_dir_path() references across the codebase to match new filenames
* Standardized deployed mu-plugin filenames (pcm-extend-batcache.php, pcm-exclude-pages-from-batcache.php, etc.)
* Removed legacy underscore duplicate files at root level (remove_old_mu_plugins.php, remove_mu_plugins_batcache_on_uninstall.php)
* Updated mu-plugin index file to reference hyphenated deployed filenames
* Updated uninstall cleanup to reference hyphenated filenames

#### **Version 6.1.0 (Mar 12, 2026)**

* Added feature to enhance Edge Cache

#### **Version 6.0.0 (Mar 12, 2026)**

* Added defensive mode feature for Edge Cache

#### **Version 5.9.9 (Mar 08, 2026)**

* Updated language string to support admin menu
* Add features to track max age
* Updated transcient for status checker
* Updated settings
* Updated validation method for exclude cache

#### **Version 5.8.7 (Mar 07, 2026)**

* Fix botton bug
* Update checkbox button color to red when disabled
* Bug fix
* Bypass Edge Cache header when Batcache checker checks for cache status
* Fix grid and margins

#### **Version 5.5.5 (Mar 06, 2026)**

* Update Edge Cache page UI
* Update button color
* Updated tooltip for Batcache status checker

#### **Version 5.3.2 (Mar 05, 2026)**

* Updated the grid to fill the full width of the centered container

#### **Version 5.3.1 (Mar 05, 2026)**

* Updated plugin updater

#### **Version 5.3.0 (Mar 05, 2026)**

**UI & Design**

* Redesigned settings page with card-based layout, toggle switches, and Inter font typography
* Added “Cache Management by” header above Pressable logo in branded header
* Made footer ♥ icon clickable in both branding states, linking to the branding settings page
* Timestamps (Last flushed at:) are now always visible showing — when never flushed
* Timestamps display on a single straight line using flexbox layout
* Bold text inside timestamps now renders correctly rather than displaying raw `<b>` tags
* Darkened timestamp and label text for improved readability
* Added interactive chip UI for cache exclusion URL input
* Added branded admin bar modals replacing browser `alert()` popups

**Batcache Status Badge**

* Fixed Batcache status check to read the correct `x-nananana` header instead of scanning the response body
* Fixed probe request to send no session cookies and mimic a real browser request
* Removed `Cache-Control: no-cache` from the probe request which caused CDN bypass
* Added a 90-second transient cache on the status result
* Added ↺ refresh button to re-check status via AJAX
* Added tooltip explaining Batcache behavior
* Status transient clears after a manual cache flush

**Cache Flush Improvements**

* Flush on plugin/theme update now records the plugin or theme name
* Flush on post/page edit records the post title and post type
* Page URL field now shows the human-readable URL instead of the Batcache MD5 hash
* Page URL now saves correctly when flushing from preview toolbar
* Renamed Object Cache page button **Flush Cache → Flush All Cache**

**GitHub Auto-Updates**

* Integrated `YahnisElsts/plugin-update-checker v5.6`
* Plugin checks the GitHub repository for new releases automatically
* WordPress shows update notices when a GitHub release is published
* Added `readme.txt` for the update details popup
* Added `SETUP.md` with instructions for future GitHub releases
* Removed unused library files to reduce plugin size

**Translations**

* Added French (fr_FR) translation
* Added Dutch (nl_NL) translation
* Added Simplified Chinese (zh_CN) translation
* Added Hindi (hi_IN) translation
* Updated Spanish (es_ES) translation
* Fixed `load_plugin_textdomain()` path so all locales load correctly
* Wrapped all UI strings for translation
* All tooltip and badge strings included in all languages

**Uninstall Cleanup**

* Rewrote `uninstall.php` to remove all option keys created by the plugin
* Added `$wpdb->query()` cleanup for plugin-update-checker transients

---

#### **Version 5.2.2 (Oct 15, 2025)**

* Fixed admin bar option not updating quickly after Edge Cache is enabled or disabled

#### **Version 5.2.1 (Oct 7, 2025)**

* Added option to purge Edge Cache for a single URL
* Removed API connection features for Edge Cache
* Added ability to control Edge Cache without API connection
* Added dropdown to flush Object and Edge Cache together
* Added auto-purge for WooCommerce products updated via API
* Removed all support for the CDN

#### **Version 5.1.0 (Jul 30, 2025)**

* Updated permissions: Administrators, Editors, and users with `manage_woocommerce` can see the **Flush Cache** option

#### **Version 5.0.0 (May 30, 2025)**

* Removed CDN tab as CDN feature has been phased out from Pressable

#### **Version 4.9.9 (Mar 22, 2025)**

* Added functionality to exclude specific pages from Batcache caching, ensuring they are not cached by the Edge Cache
* Updated description for the option exlude page from Batcache to include Edge Cache

#### **Version 4.8.9 (Feb 22, 2025)**

* Fix bug to resolve issue with cache terminating when a single page is excluded from cache.

#### **Version 4.7.9 (Jan 28, 2025)**

* Fix bug that breaks site when excluding single file from CDN

#### **Version 4.6.9 (Nov 15, 2024)**

* Added features to exclude home page from caching

#### **Version 4.5.9 (Oct 31, 2024)**

* Added a check if the "Name" key exists in $plugin_info before trying to access it to prevent  "Undefined array key 'Name'"

#### **Version 4.4.9 (Oct 3, 2024)**

* Fix: ensure HTML/CSS is not output on every page load including AJAX requests

#### **Version 4.3.9 (July 24, 2024)**

* Updated Pressable branding

#### **Version 4.2.9 (July 22, 2024)**

* Fixed bugs

#### **Version 4.2.8 (July 22, 2024)**

* Sync the plugin CDN and Edge Cache state with MyPressable Control Panel when the plugin is authenticated
* Disable CDN state by defualt on plugin install
* Hide CDN tab if /cdn api endpoint is not found

#### **Version 4.2.7 (June 27, 2024)**

* Fixed bug with <p> tag added to robots.txt code snippet when extend cache option is enabled for some sites
* Updated from v4.2.6 - v4.2.7

#### **Version 4.2.5 (March 18, 2024)**

* Fixed the warning error bug with DOMDocument – PHP Warning: DOMDocument::loadHTML():

#### **Version 4.2.2 (December 1, 2023)**

* Fixed footer conflict with Yoursite plugin which causes critical error

#### **Version 4.2.1 (September 14, 2023)**

* Add notice to disable CDN if Edge Cache is enabled
* Fixed bug with edge Cache turn on/off not syncing properly with MyPressable Control Panel

#### **Version 4.2.0 (June 22, 2023)**

 * Changed the location for mu-plugins used to flush cache when Woo product is updated via API

#### **Version 4.1.0 (June 22, 2023)**

 * Fixed issue double function deceleration

#### **Version 4.0.0 (June 21, 2023)**

 * Removed edge cache purge time stamp from database

#### **Version 3.10.10 (June 20, 2023)**

 * Features to flush WooCommerce product page automatically when product are updated via Woo API
 * Ability for Shop managers to flush cache via Admin top bar
 * Ability to extend cache for URL's inside data-srcset attributes
 * Features to manage Edge Cache option
 * Resolve conflict that causes Imagify plugin generated .webp images from displaying
 * Ability to auto turn on Edge Cache if it is disabled from MPCP when Edge cache is purged

#### **Version 3.9.10 (June 8, 2023)**

* Fixed bug of purge CDN button which is displaying when CDN is disabled
* Hide visible hyperlink on footer page to hide branding
* Fixed  issue with </link> tag not appending to RSS feed page
* Fixed bug for broken images inside <picture> tag that uses scr and srcset attribute when Imagify .webp is configures on a site

#### **Version 3.8.10 (May 12, 2023)**

* Added features and notification to check if Cloudflare is interfering with Batcache

#### **Version 3.7.10 (May 2, 2023)**

* Code cleanup and changelog update

#### **Version 3.6.10 (Apr 20, 2023)**

* Excluded gclid option from the UI
* Excluded wpp_ cookies option from the UI

#### **Version 3.5.10 (Mar 23, 2023)**

* Updated new option

#### **Version 3.4.10 (Mar 23, 2023)**

*  Hide option from UI which does not function correctly yet

#### **Version 3.3.10 (Mar 20, 2023)**

* Updated batcache code

#### **Version 3.3.9 (Feb 26, 2023)**

* Updated language functionality

#### **Version 3.3.8 (Feb 23, 2023)**

* Added support to move mu-plugin from PCM to a private folder

#### **Version 3.3.7 (Feb 20, 2023)**

* Bug fixes and new features added

#### **Version 3.3.6 (Feb 07, 2023)**

* Updated footer icon

#### **Version 3.3.5 (Jan 07, 2023)**

* Updated extending cache option to execute via mu-plugin
* Added option to flush cache when comment is deleted
* Added notification to know if plugin or theme was updated 
* Disable plugin automatically when used on another platform
* Add option to flush website cache automatically when page or post is deleted after publishing this works for post types as well
* Added option to exclude pages from Batcache

#### **Version 3.3.4 (Aug 12, 2022)**

* Fixed function conflict on Flush cache on theme plugin update

#### **Version 3.3.4 (Aug 12, 2022)**

*  Fixed Zend OPcache API is restricted by "restrict_api" configuration directive warning on extended batcache 
*  Fixed admin notice not displaying when extend batcache is enabled and disabled

#### **Version 3.3.4 (Aug 4, 2022)**

Fixed bug for site id not entering on multi-network site

#### **Version 3.3.4 (Jul 10, 2022)**

* Fixed TTFB performance issue that slows down WordPress admin
* Renamed authentication button to save option
* Rename authentication button tab button to save option
* Hide save button if connection is successful for added security
* Cached the API key using transient for fast performance 
* Added new admin notice warning to alert user if CDN is flushed twice within a minute
* Added admin notice to alert user to connect to the api if API credentials is not saved
* Updated toggle option to enable/disable CDN to button
* Added settings option from the plugin area
* Added button option to connect and disconnect API
* Added option to clear API credentials when API is disconnected
* Added nonce to button for added security
* Fixed bug that shows CDN option when plugin is not yet connected to the API
* Added error message to alert user if the plugin is installed on site hosted on another platform

#### **Version 3.2.3 (Jul 03, 2022)**

Fixed CSS conflict issue with some third-party plugin

#### **Version 3.1.4 (May 21, 2022)**

* Added warning notice to CDN cache extender when enabled to notify user to disable the option if it causes any issue(The CDN extender features is buggy and know

#### **Version 3.0.3 (May 21, 2022)**

* Fixed issue with api_connection which adds extra time to site TTFB

#### **Version 3.0.2 (April 28, 2022)**

* Fixed ?extend_cdn appended to the word style.css which is added to blog post/page

#### **Version 3.0.2 (April 22, 2022)**

* Applied patch to prevent HTML injection from all CDN exemption features
cdn_exclude_css, cdn_exclude_js_json, cdn_exclude_jpg_png_webp, cdn_exclude_specificfile.

#### **Version 3.0.1 (April 17, 2022)**

* Exclude Google Tag Manager gtm.js from Pressable CDN to fix Google tracking issue bug
