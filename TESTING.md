# Testing Checklist

Use this checklist after installing or updating the Saint Paul's 1928 BCP Calendar plugin. Run all checks in a staging environment before deploying to production.

---

## 1. Activation and Deactivation

- [ ] Activate the plugin; confirm no fatal errors in the PHP error log or WP debug log.
- [ ] Confirm that a page titled "1928 Book of Common Prayer Calendar" with slug `1928-bcp-calendar` exists under Pages after activation.
- [ ] Confirm that `/1928-bcp-calendar/` returns HTTP 200.
- [ ] Deactivate the plugin; confirm no fatal errors.
- [ ] Reactivate the plugin and confirm the calendar page was not duplicated.
- [ ] If any plugin URL returns 404 after activation, visit **Settings → Permalinks** and click **Save Changes**, then recheck.

---

## 2. Route Integrity — Valid URLs (must return 200)

- [ ] `/1928-bcp-calendar/` — calendar base page
- [ ] `/1928-bcp-calendar/2026/05/` — month view
- [ ] `/1928-bcp-calendar/2026/04/05/` — day view (Easter Day 2026)
- [ ] `/1928-bcp-calendar/feast/easter-day/` — canonical feast page
- [ ] `/1928-bcp-calendar/feast/ascension-day/`
- [ ] `/1928-bcp-calendar/feast/whitsunday/`
- [ ] `/1928-bcp-calendar/feast/trinity-sunday/`
- [ ] `/1928-bcp-calendar/feast/christmas-day/`
- [ ] `/1928-bcp-calendar/feast/epiphany/`
- [ ] `/1928-bcp-calendar/feast/all-saints-day/`
- [ ] `/1928-bcp-calendar/feast/palm-sunday/`
- [ ] `/1928-bcp-calendar/feast/maundy-thursday/`
- [ ] `/1928-bcp-calendar/feast/good-friday/`
- [ ] `/1928-bcp-calendar/feast/easter-even/`
- [ ] `/1928-bcp-calendar/feast/monday-in-easter-week/`
- [ ] `/1928-bcp-calendar/feast/tuesday-in-easter-week/`
- [ ] `/1928-bcp-calendar/feast/circumcision-of-christ/`
- [ ] `/1928-bcp-calendar/season/advent/`
- [ ] `/1928-bcp-calendar/season/christmas/`
- [ ] `/1928-bcp-calendar/season/epiphany/`
- [ ] `/1928-bcp-calendar/season/lent/`
- [ ] `/1928-bcp-calendar/season/easter/`
- [ ] `/1928-bcp-calendar/season/trinity/`
- [ ] First and last supported month pages: `/1928-bcp-calendar/2025/01/` and `/1928-bcp-calendar/2028/12/`

---

## 3. Route Integrity — Invalid URLs (must return HTTP 404)

- [ ] `/1928-bcp-calendar/2026/02/30/` — invalid date (February 30)
- [ ] `/1928-bcp-calendar/2026/11/31/` — invalid date (November 31)
- [ ] `/1928-bcp-calendar/2029/01/` — out-of-range year (above max)
- [ ] `/1928-bcp-calendar/2024/12/` — out-of-range year (below min)
- [ ] `/1928-bcp-calendar/feast/fake-feast/` — unrecognised feast slug
- [ ] `/1928-bcp-calendar/feast/not-a-real-feast/` — another unrecognised slug
- [ ] `/1928-bcp-calendar/season/ordinary-time/` — unrecognised season slug
- [ ] `/1928-bcp-calendar/season/fake/` — unrecognised season slug
- [ ] Confirm these return the theme's actual 404 template, not a WordPress soft-404 or placeholder page.

---

## 4. SEO — Page Titles

View page source (`Ctrl+U`) and find the `<title>` tag on each route type.

- [ ] Feast page — format: `{Feast Name} – 1928 Book of Common Prayer | {Site Name}`
  - Example: `Easter Day – 1928 Book of Common Prayer | Saint Paul's`
- [ ] Season page — format: `{Season Name} – Anglican Liturgical Calendar (1928 BCP) | {Site Name}`
  - Example: `Eastertide – Anglican Liturgical Calendar (1928 BCP) | Saint Paul's`
- [ ] Day page with a feast — format: `{Feast Name} – {Month Day, Year} – 1928 BCP | {Site Name}`
  - Example: `Easter Day – April 5, 2026 – 1928 BCP | Saint Paul's`
- [ ] Day page with no feast entry — format: `{Month Day, Year} – Anglican Calendar | {Site Name}`
- [ ] Month page — format: `{Month Year} – 1928 BCP Calendar | {Site Name}`
  - Example: `May 2026 – 1928 BCP Calendar | Saint Paul's`
- [ ] Confirm that non-calendar WordPress pages (e.g. home page, a post) are NOT affected by plugin title filters.
- [ ] Confirm there is exactly ONE `<title>` tag in the page source for each plugin route.

---

## 5. SEO — Meta Description

- [ ] Feast page: view source and confirm `<meta name="description">` is present and references the feast title and "1928 Book of Common Prayer".
- [ ] Season page: confirm `<meta name="description">` is present and references the season name and "Anglican Book of Common Prayer".
- [ ] Day page: confirm `<meta name="description">` is present and references the date or feast name.
- [ ] Month page: confirm `<meta name="description">` is present and references the month and year.
- [ ] Confirm description content is unique per page (not the same boilerplate on every route).
- [ ] Confirm no page has more than one `<meta name="description">` tag.

---

## 6. SEO — Canonical URLs

- [ ] Feast page (`/feast/easter-day/`): confirm `<link rel="canonical">` points to the exact feast URL.
- [ ] Season page (`/season/easter/`): confirm canonical points to the exact season URL.
- [ ] Day page (`/2026/04/05/`): confirm canonical points to the exact date URL.
- [ ] Month page (`/2026/05/`): confirm canonical points to the exact month URL.
- [ ] Confirm non-calendar pages are not given plugin-generated canonicals.
- [ ] If AIOSEO is active: confirm only ONE canonical link appears in the source (no duplicate from both plugin and AIOSEO).

---

## 7. SEO — Structured Data (JSON-LD)

- [ ] Feast page: confirm `<script type="application/ld+json">` is present and contains `AboutPage` and `BreadcrumbList` nodes.
- [ ] Feast page with FAQs: confirm `FAQPage` node is also present.
- [ ] Day page: confirm `Event` and `BreadcrumbList` nodes are present.
- [ ] Season page: confirm `BreadcrumbList` node is present.
- [ ] Month page: confirm a `BreadcrumbList` node is present.
- [ ] Non-calendar page: confirm no plugin JSON-LD is output.
- [ ] Run one feast page and one day page through [Google's Rich Results Test](https://search.google.com/test/rich-results).

---

## 8. Sitemap

- [ ] Visit `/wp-sitemap.xml` and confirm the `spbcpcalendar` provider entry is present.
- [ ] Visit `/wp-sitemap-spbcpcalendar-1.xml` and confirm all expected URL types are present:
  - Six season hub URLs (`/season/advent/`, etc.)
  - All complete feast URLs (currently 32)
  - All month URLs from `2025/01/` through `2028/12/` (48 entries)
  - Populated day URLs for movable and fixed feasts across all supported years
- [ ] Confirm unpopulated day URLs (days with no feast) are NOT in the sitemap.
- [ ] Confirm incomplete feasts (those with only `public => true` but not `complete => true`) are NOT in the sitemap.
- [ ] If AIOSEO is active with Additional Pages enabled: confirm the AIOSEO sitemap also contains the plugin URLs.

---

## 9. Content — Feast Pages

- [ ] Open `/feast/easter-day/` and confirm: theological note renders as paragraphs, Collect section shows full text, Epistle and Gospel show scripture references, FAQs render as a definition list, Related Feasts section appears.
- [ ] Open `/feast/good-friday/` and confirm all three Collects note is visible and the liturgical colour is red.
- [ ] Open a non-public feast (e.g. `/feast/st-andrew/`) and confirm it returns HTTP 404 (not a placeholder or feast page).

---

## 10. Content — Day and Month Views

- [ ] Open `/1928-bcp-calendar/2026/05/` and confirm the May 2026 grid renders with Saint Philip and Saint James on May 1, Fourth Sunday after Easter on May 3, Fifth Sunday after Easter on May 10, Ascension Day on May 14, Sunday after Ascension on May 17, Whitsunday on May 24, Monday in Whitsun Week on May 25, and Tuesday in Whitsun Week on May 26.
- [ ] Open `/1928-bcp-calendar/2026/06/` and confirm the June grid shows Trinity Sunday on May 31 (check previous month nav), First Sunday after Trinity on June 7, Saint Barnabas on June 11, Second Sunday after Trinity on June 14, Third Sunday after Trinity on June 21, Nativity of Saint John Baptist on June 24, Saint Peter on June 29.
- [ ] Open `/1928-bcp-calendar/2026/07/` and confirm the July grid shows Fourth Sunday after Trinity on June 28 (check previous month nav), Fifth Sunday after Trinity on July 5, Sixth Sunday after Trinity on July 12, Seventh Sunday after Trinity on July 19, Saint James on July 25, Eighth Sunday after Trinity on July 26.
- [ ] Open `/1928-bcp-calendar/2026/04/05/` (Easter Day 2026) and confirm entries render without empty collect/epistle/gospel sections.
- [ ] Confirm feast entries in the month grid link to their canonical feast page when `complete => true`.
- [ ] Confirm entries without `complete => true` show as plain text with no link.
- [ ] Confirm prev/next month navigation does not link outside 2025–2028.
- [ ] Confirm prev/next day navigation on a day page does not link outside 2025–2028.

---

## 11. Security and Access Control

- [ ] Visit `https://yoursite.com/wp-content/plugins/spbcp-calendar/tools/validate-calendar-data.php` and confirm it returns HTTP 403 (Forbidden).
- [ ] Visit `https://yoursite.com/wp-content/plugins/spbcp-calendar/tools/extract-propers-1928.php` and confirm it returns HTTP 403 (Forbidden).
- [ ] Confirm plugin PHP data files (`fixed-feasts.php`, `movable-feasts.php`, `propers-1928.php`) each exit immediately when accessed directly (the `defined('ABSPATH') || exit` guard is present in each).

---

## 12. Plugin Compatibility

- [ ] Confirm the plugin does not produce PHP warnings or notices in `WP_DEBUG` mode (`define('WP_DEBUG', true)`).
- [ ] Confirm there is no conflict with The Events Calendar plugin routes or views.
- [ ] Confirm no `/calendar/` routes are created by this plugin.
- [ ] If AIOSEO is active: disable it temporarily and verify the plugin's own canonical and description tags appear in `wp_head`. Re-enable AIOSEO and verify the plugin's canonical and description are now delivered via AIOSEO's output (single tags only).

---

## 13. CLI Validator

Run from the plugin root before every release:

```
php tools/validate-calendar-data.php
```

Or via WP-CLI:

```
wp eval-file wp-content/plugins/spbcp-calendar/tools/validate-calendar-data.php
```

- [ ] Confirm exit code is `0` (PASS or WARN only).
- [ ] Confirm no `FAIL` lines appear for any `complete => true` feast.
- [ ] `WARN` lines for incomplete or staging feasts are acceptable.
