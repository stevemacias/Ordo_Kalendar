# Install Saint Paul's 1928 BCP Calendar

1. WordPress Dashboard > Plugins > Add New > Upload Plugin
2. Upload `spbcp-calendar.zip`
3. Activate plugin — the calendar page at `/1928-bcp-calendar/` is created automatically.
4. If clean calendar URLs return 404, visit WordPress Dashboard > Settings > Permalinks and click Save Changes to refresh rewrite rules.
5. Calendar month/day routes are currently supported for 2025 through 2028; out-of-range calendar URLs intentionally return 404.

Note: if you already have a page with slug `1928-bcp-calendar`, the plugin uses it as-is. You may add the `[spbcp_calendar]` shortcode to that page's content manually.
