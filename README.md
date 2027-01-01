# Driftwood Cove (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/driftwood-cove-wordpress/actions/workflows/ci.yml/badge.svg)

A full WordPress block theme for **Driftwood Cove**, a five-villa resort in Portland, Jamaica that takes direct bookings: a live availability calendar, seasonal prices broken down night by night and stay enquiries with clash checks. It is a concept site: the resort, people and prices are fictional, and every page says so. No paid plugins or booking engines.

**Live site:** https://driftwoodcove.42web.io

Designed and Developed by Tajé Pierre André Thomas.

## Screenshots

From the live site, January 2027.

| | |
| --- | --- |
| ![Home with the availability search](docs/screenshots/home.jpg)<br>Home with the availability search | ![Plan your stay: live calendar with nightly prices](docs/screenshots/plan-your-stay.jpg)<br>Plan your stay: live calendar with nightly prices |
| ![Contact page with the check-your-status panel](docs/screenshots/status-check.jpg)<br>Contact page with the check-your-status panel | |

## Features

- An availability search that shows which villas are free for the chosen dates and what each costs
- A live calendar on each villa page that crosses out nights already held or confirmed
- Minimum stays enforced by season (green, high and festive)
- A price breakdown by season, plus cleaning fee, service charge, total and deposit
- Stay enquiries that refuse dates already taken; marking one Dates held or Confirmed removes those nights, Declined or Cancelled opens them again
- An arrivals list on the dashboard, villa pages with a photo mosaic, and experiences, gallery and rates pages
- "From" prices say they are green season rates; hotel structured data for search engines
- PayPal sandbox test checkout (no real money): the 30% deposit with PayPal (test) after a stay enquiry; a paid deposit holds the dates
- A status check: every booking, order or message gets a reference (for example DRIFT-128) in its thank-you message and email, and visitors enter it with their email under the contact form to see where it stands
- An "at a glance" dashboard widget: for every list, how many are waiting, how many came in this week and in all
- Colours that mean the same thing everywhere: one main action colour for buttons, green for confirmed or done, amber for waiting, grey for closed, and red only for errors (all at WCAG AA contrast)

## Stack

WordPress block theme (full site editing) · PHP 7.4+ · JavaScript (vanilla) · CSS · MySQL · schema.org structured data · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** the whole `driftwood/` block theme (templates, parts, patterns, styles, `theme.json`, scripts and every PHP file in `inc/`), and `mu-plugins/driftwood-enhancements.php` (green-season wording on "from" prices and the live quote, and hidden footer social icons).
- **PayPal test checkout (in this repo):** `paypal-sandbox-checkout/`, a plugin that adds PayPal sandbox test payments (no real money); see [PayPal test checkout (sandbox)](#paypal-test-checkout-sandbox).
- **Stock (not in this repo's custom code):** WordPress itself, and `ipsum/`, the WordPress team's Ipsum theme (version 1.0), installed alongside as the shared base theme. Ipsum is not checked by PHPCS.

## Folder layout

```
driftwood/                      the Driftwood Cove block theme
  functions.php              loads the code in inc/
  inc/
    villas.php               loads the villa code below
    villas/                  villas-and-seasons.php, enquiries.php, booking-form.php,
                             blocks.php, dashboard-and-seo.php
    core.php                 loads the shared core below
    core/                    shared core (nearly the same in all five showcase themes)
      setup.php              builds the demo site on activation
      settings.php           Business details screen (hours, contact, currency)
      fields.php             custom fields on posts
      blocks.php             dynamic blocks
      inbox.php, forms.php   working forms: dashboard inbox, REST endpoint, spam traps
      status-check.php       references and the visitor status check (POST /wp-json/<prefix>/v1/check)
      dashboard.php          the "at a glance" dashboard widget
      media.php, icons.php, helpers.php, seo.php
    content.php              the demo content built on activation
  templates/, parts/         block templates and template parts
  patterns/                  block patterns (page layouts)
  styles/, theme.json        colours, type and spacing
  assets/                    CSS, JavaScript, fonts and photos
ipsum/                       stock Ipsum theme (shared base, not custom)
mu-plugins/
  driftwood-enhancements.php   site enhancements (loads on its own)
paypal-sandbox-checkout/     PayPal test checkout plugin (sandbox only, no real money)
tests/                       PHP tests (php tests/run.php)
phpcs.xml.dist               PHPCS rules
composer.json, composer.lock PHPCS and the WordPress standard
```

## Install

1. Copy `driftwood/` and `ipsum/` into `wp-content/themes/`.
2. Activate **Driftwood Cove** under Appearance > Themes. On activation it builds the whole demo site (pages, menu, sample content and photos).
3. Copy `mu-plugins/driftwood-enhancements.php` into `wp-content/mu-plugins/`; it loads on its own.
4. Change opening hours, contact details and currency under **Business details** in the dashboard.
5. Optional: install `paypal-sandbox-checkout/` for PayPal test payments, as described under [PayPal test checkout (sandbox)](#paypal-test-checkout-sandbox).

## PayPal test checkout (sandbox)

`paypal-sandbox-checkout/` is a small plugin that adds **PayPal sandbox test payments**: no real money moves, it only ever talks to PayPal's sandbox, and every payment box says "Test only: PayPal sandbox, no real money. Pay with a PayPal sandbox buyer account." The same plugin runs on all of Taje's WordPress concept sites, and this repo's copy holds only the parts this site uses.

**What visitors see on this site**

- **Stay enquiry (villa pages):** after the enquiry is sent, the thank-you message offers "Pay the 30% deposit now (test)". The deposit is 30% of the quoted total the theme saved with the enquiry (its own nightly rates by season, cleaning and service). Before PayPal is asked, the dates are checked again; a paid deposit sets the enquiry to "Dates held", so those nights are blocked for others, and is added to the enquiry's summary in the dashboard.

Amounts are always worked out on the server from the site's own records (never taken from the browser). Prices on this site are already in US$. PayPal must report the payment as completed, in US$, for exactly that amount and reference before anything is marked paid, and each PayPal payment can be used only once. If the host can't reach PayPal, the visitor is told so and nothing is marked paid.

**Taje's steps**

1. **Install the plugin.** Zip the `paypal-sandbox-checkout/` folder (or use the ready-made `paypal-sandbox-checkout.zip`), then in WordPress go to **Plugins > Add New Plugin > Upload Plugin**, choose the zip, click **Install Now** and **Activate**. Until the keys are saved it does nothing visible: the site works exactly as before.
2. **Get sandbox keys.** On developer.paypal.com open **Apps & Credentials**, switch to **Sandbox**, and open (or create) an app. Copy its **Client ID** and **Secret**.
3. **Save them.** In WordPress go to **Settings > PayPal test checkout**, paste both and click **Save keys**. The secret is never shown again (the box just says it is saved). Click **Check connection**: "Connected" means this host can reach PayPal; "PayPal couldn't be reached from this host" means the host blocks calls out to PayPal, and the buttons would not work there.
4. **Test it** with a sandbox buyer (personal) account from **Testing Tools > Sandbox Accounts** on developer.paypal.com. Paid test payments are listed at the bottom of **Settings > PayPal test checkout**.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly (block patterns, which only hold page layout, are left out) and that every file the theme loads by path exists. A further test checks the PayPal test checkout's money format, its J$ to US$ demo conversion and its check of PayPal's answer (completed, US$, exact amount, same reference).

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
