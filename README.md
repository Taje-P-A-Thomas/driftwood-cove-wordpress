# Driftwood Cove (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/driftwood-cove-wordpress/actions/workflows/ci.yml/badge.svg)

A full WordPress block theme for **Driftwood Cove**, a five-villa resort in Portland, Jamaica that takes direct bookings: a live availability calendar, seasonal prices broken down night by night and stay enquiries with clash checks. It is a concept site: the resort, people and prices are fictional, and every page says so. No paid plugins or booking engines.

**Live site:** https://driftwoodcove.42web.io

Built by Taje Thomas.

## Features

- An availability search that shows which villas are free for the chosen dates and what each costs
- A live calendar on each villa page that crosses out nights already held or confirmed
- Minimum stays enforced by season (green, high and festive)
- A price breakdown by season, plus cleaning fee, service charge, total and deposit
- Stay enquiries that refuse dates already taken; marking one Dates held or Confirmed removes those nights, Declined or Cancelled opens them again
- An arrivals list on the dashboard, villa pages with a photo mosaic, and experiences, gallery and rates pages
- "From" prices say they are green season rates; hotel structured data for search engines

## Stack

WordPress block theme (full site editing) · PHP 7.4+ · JavaScript (vanilla) · CSS · MySQL · schema.org structured data · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** the whole `driftwood/` block theme (templates, parts, patterns, styles, `theme.json`, scripts and every PHP file in `inc/`), and `mu-plugins/driftwood-enhancements.php` (green-season wording on "from" prices and the live quote, and hidden footer social icons).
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
      media.php, icons.php, helpers.php, seo.php
    content.php              the demo content built on activation
  templates/, parts/         block templates and template parts
  patterns/                  block patterns (page layouts)
  styles/, theme.json        colours, type and spacing
  assets/                    CSS, JavaScript, fonts and photos
ipsum/                       stock Ipsum theme (shared base, not custom)
mu-plugins/
  driftwood-enhancements.php   site enhancements (loads on its own)
tests/                       PHP tests (php tests/run.php)
phpcs.xml.dist               PHPCS rules
composer.json, composer.lock PHPCS and the WordPress standard
```

## Install

1. Copy `driftwood/` and `ipsum/` into `wp-content/themes/`.
2. Activate **Driftwood Cove** under Appearance > Themes. On activation it builds the whole demo site (pages, menu, sample content and photos).
3. Copy `mu-plugins/driftwood-enhancements.php` into `wp-content/mu-plugins/`; it loads on its own.
4. Change opening hours, contact details and currency under **Business details** in the dashboard.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly (block patterns, which only hold page layout, are left out) and that every file the theme loads by path exists.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
