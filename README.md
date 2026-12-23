# Plandalf Checkouts for HTMLy

Add a Buy button, an inline Checkout or a Deadline timer to the bundled Tailwind theme. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/htmly

## Install

Tested on HTMLy 3.1.2 with PHP 8.4.19. The add-on uses PHP 8 functions. Back up themes/tailwind/layout.html.php and theme.json. Use the stock layout. Custom layouts need separate integration.

1. Extract [htmly-plandalf-1.0.0.zip](https://github.com/plandalf/htmly-plandalf/releases/download/v1.0.0/htmly-plandalf-1.0.0.zip) into the site root beside index.php.
2. From that directory run `php htmly-plandalf/setup.php install` with permission to write the theme and page cache. The command adds a guarded layout include and three settings, then clears the page cache. Repeat after replacing the theme.
3. With Tailwind active, sign in as an administrator, open Themes and click Settings under tailwind. The default host is admin.plandalf.dev. Deadline timers need your shop's own host ending in .plandalf.dev. Enter the hostname alone. Default mode is Live. Load on every page is off. Clear the HTMLy page cache after changing settings.

For a public visitor using Test, add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

## Use

Paste one tag in its own paragraph in a static page. Replace course with a Checkout link or slug. Pasted links use the last path segment. Replace spring with a Timer slug. Add a separate description so tags stay out of summaries.

- Buy button opens a Checkout on click. `[plandalf-checkout link="course" label="Join now" frame="modal" size="standard" align="center" class="plandalf-buy" timer="spring"]`
- Inline Checkout lets visitors pay on the page. `[plandalf-embed link="course" mode="test"]`
- Deadline timer shows time remaining. `[plandalf-timer timer="spring" frame="inline"]`

Only link is required for buttons and inline Checkouts. Only timer is required for Deadline timers. On a button timer applies the selected Deadline timer. Use label for Button text and class for CSS class.

- Opens as (frame) modal Centred box, slideout Panel from the side, bottom Sheet from the bottom, fullscreen Full screen.
- Shows as (timer frame) inline In the page, bar Floating bar, banner Strip at the top of the page.
- Checkout size (size) standard Standard, compact Compact, wide Wide, fullscreen Full screen.
- Alignment (align) left Left, center Centre, right Right.
- Mode (mode) omit for Site default, live Live, test Test.

Invalid identifiers hide the element. Signed-in users see a hint on the page. Check that your slug exists in your shop. Visitors load /js/plandalf-sdk.js asynchronously over HTTPS from your Plandalf host once on pages with elements or on every page if selected. No keys or server requests are needed. See https://plandalf.com/docs/help/troubleshooting#csp for restrictive policies.

Remove tags before uninstalling so visitors won't see raw text. Run `php htmly-plandalf/setup.php remove` and delete the htmly-plandalf folder. Saved preferences remain in config/themes/tailwind.ini.

Run `php tests.php` from the source repository. GPL-3.0 licence.
