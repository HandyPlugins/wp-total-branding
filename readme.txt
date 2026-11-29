=== WP Total Branding - Complete branding solution for WordPress ===
Contributors:      handyplugins, m_uysl
Tags:              branding, custom-logo, admin menu, customize, white-label
Requires at least: 5.2
Tested up to:      7.2
Stable tag:        1.4
License:           GPLv3
Requires PHP:      7.1
License URI:       http://www.gnu.org/licenses/gpl-3.0.html
Donate link:       https://handyplugins.co/donate/

Make your WordPress truly yours. Customize, clean up, and remove default WordPress footprints, features, and more.

== Description ==

WP Total Branding is a complete branding toolkit for WordPress. Take full control over your WordPress look and feel. Explore the features below:

= Features =

- Change or remove the WordPress site generator tag
- Customize the login screen: add your logo, change links, and edit the headline
- Hide the welcome screen on the WordPress dashboard
- Remove default WordPress dashboard widgets
- Add custom footer content to the dashboard (works across all sites in multisite)
- Hide specific admin menu items
- Add custom admin notices/messages
- Remove the WordPress logo from the admin bar or upload your own
- Customize the default WordPress email sender name and address
- Disable the REST API
- Change the REST API base prefix
- Add custom CSS to the login screen
- Add custom CSS to the admin dashboard
- Add custom CSS to the front-end website
- Insert global content (header or footer) across all websites

= Contributing & Bug Report =
Bug reports and pull requests are welcome on [Github](https://github.com/HandyPlugins/wp-total-branding)

__If you like WP Total Branding, then consider checking out our other projects:__

* <a href="https://handyplugins.co/magic-login-pro/" rel="friend">Magic Login Pro</a> – Easy, secure, and passwordless authentication for WordPress.
* <a href="https://handyplugins.co/sessionquota-pro/" rel="friend">SessionQuota Pro</a> – Limit concurrent sessions in WordPress.
* <a href="https://handyplugins.co/stream-integration-pro/" rel="friend">Stream Integration Pro</a> – Upload, sync, restore, and manage WordPress videos with Cloudflare Stream.
* <a href="https://handyplugins.co/easy-text-to-speech/" rel="friend">Easy Text-to-Speech</a> – Convert written content into high-quality synthesized speech for WordPress.
* <a href="https://handyplugins.co/handywriter/" rel="friend">Handywriter</a> – AI-powered writing assistant for WordPress.
* <a href="https://handyplugins.co/paddlepress-pro/" rel="friend">PaddlePress PRO</a> – Paddle plugin for WordPress.
* <a href="https://handyplugins.co/wp-accessibility-toolkit/" rel="friend">WP Accessibility Toolkit</a> – Tools to help make your WordPress site more accessible.
* <a href="https://poweredcache.com/" rel="friend">Powered Cache</a> – Caching and optimization for WordPress to help improve PageSpeed and Core Web Vitals.


== Installation ==

1. Upload the `wp-total-branding` folder to the `/wp-content/plugins/` directory
2. Activate the WP Total branding plugin through the 'Plugins' menu in WordPress. (If you are using multisite, activate network wide)
3. That's all.

== Frequently Asked Questions ==

= Is it work with multisite? =

Yes, indeed! Enable plugin by activating network wide and visit `Network Admin > Total Branding` page

== Screenshots ==
1. Management screen


== Changelog ==

= 1.4 (November 29, 2026) =
- [Fixed] Every admin request (including Heartbeat) made a loopback HTTP request to check the default login logo.
- [Fixed] "Hide WordPress Logos" did not hide the logo in the admin bar on the frontend.
- [Fixed] Scripts in the global header content (e.g. tracking codes) did not run. The header is now printed right after `<body>` on themes that support `wp_body_open()`.
- [Fixed] A custom generator name with "&" or quotes broke the Atom feed and the generator meta tag.
- [Fixed] Plugin Check errors: direct access guards, license header, output escaping.
- Tested with WP 7.2

= 1.3.3 (April 16, 2026) =
- Tested with WP 7.0

= 1.3.2 (November 26, 2025) =
- Tested with WP 6.9

= 1.3.1 (April 13, 2025) =
- Typo fix.
- Tested with WP 6.8

= 1.3 (July 10, 2024) =
- Addressed an XSS vulnerability. Props to Artem Polynko.
- Improved settings sanitization.
- Redux framework update (4.4.17)
- Tested with WP 6.6

= 1.2 (Nov 8, 2023) =
- Add composer support
- Redux framework update (4.4.9)
- Tested with WP 6.4
- Minor tweaks

= 1.1 (May 6, 2022) =
- Tested with WP 6.0
- Redux framework update (4.x)
- Update min. requirements (PHP 7.1+, WordPress 5.2+)
- Minor tweaks

= 1.0.4 (March 26, 2021) =
- Tested with WP 5.7
- Minor tweaks

= 1.0.3 (Dec 8, 2020) =
- Correct version number

= 1.0.2 (Dec 8, 2020) =
- Update ReduxCore
- Tested with WP 5.6
- Update author info

= 1.0.1 - 02 October 2017 =
- Fixing wrong tagging

= 1.0 =
 - Initial version
