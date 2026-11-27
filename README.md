# WP-Polls – All Active Polls

A lightweight WordPress page template that displays all active polls created with the [WP-Polls](https://wordpress.org/plugins/wp-polls/) plugin.

The template displays polls from newest to oldest, adds descending sequential numbering based only on the active polls, and shows each poll's publication date using the date format configured in WordPress.

## Features

- Displays every active poll created with WP-Polls.
- Orders polls by publication timestamp, newest first.
- Numbers the displayed polls in descending order, starting with the total number of active polls.
- Uses the date format configured under **Settings → General** in WordPress.
- Displays each poll using the official `[poll]` shortcode provided by WP-Polls.
- Does not modify the WP-Polls settings or its Voting Form Footer.
- Does not require changes to `functions.php` or a separate plugin.

## Requirements

- WordPress 5.3 or later (the template uses `wp_date()`).
- A theme that supports PHP page templates.
- The [WP-Polls](https://wordpress.org/plugins/wp-polls/) plugin installed and activated.
- WP-Polls' standard database table and fields, including `pollq_id`, `pollq_timestamp` and `pollq_active`.

## Installation

1. Download `template-polls.php` from this repository.
2. Upload it to the directory of your active WordPress theme. A child theme is recommended so that the file is not lost when the parent theme is updated.
3. In the WordPress administration area, create a new page or edit an existing one.
4. In the page settings, select **WP-Polls – All Active Polls** as the page template.
5. Publish or update the page.

The template uses the active theme's `get_header()` and `get_footer()` functions. Its appearance will therefore depend partly on the theme's layout and CSS.

## How it works

The template checks whether the `poll` shortcode is registered. If it is, it retrieves active polls from the WP-Polls database table (`{$wpdb->prefix}pollsq`).

Polls are ordered by `pollq_timestamp` in descending order. The first displayed poll receives the highest number; the number decreases by one for each subsequent poll. Only active polls are counted.

Publication dates are formatted with `wp_date()` and the date format configured in **Settings → General**.

Each poll is rendered through the WP-Polls shortcode:

```php
[poll id="POLL_ID"]
```

The template does not alter the plugin's Voting Form Footer. Any footer content configured in WP-Polls remains in effect.

## Customisation

The main wrapper around each poll uses the CSS class:

```css
.wp-polls-active-poll
```

You can use this class in your theme's stylesheet to customise the spacing, typography or other presentation details.

The heading text is currently in English. The strings are prepared for translation using the `wp-polls-all-active-polls` text domain.

## Troubleshooting

- **The template is not available in the page editor:** Check that the file is in the active theme (or child theme) directory and that the theme supports PHP page templates. Some block themes use a different template system.
- **The page says WP-Polls is not installed or activated:** Make sure WP-Polls is active and that its `[poll]` shortcode is registered.
- **No active polls are displayed:** Check that at least one poll is marked as active in WP-Polls.

## License

This project is licensed under the GNU General Public License, version 2 or (at your option) any later version. See [LICENSE](LICENSE).
