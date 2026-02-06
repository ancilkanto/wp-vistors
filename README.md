# WP Visitors

A lightweight WordPress plugin to track and display website visitors. This plugin automatically tracks unique visitors by IP address and provides an easy way to display the total visitor count on your website.

## Description

WP Visitors is a simple yet powerful plugin that tracks unique visitors to your WordPress website. It stores visitor information (IP address and user agent) in a custom database table and provides both frontend display capabilities and admin panel management.

## Features

- **Automatic Visitor Tracking**: Automatically tracks unique visitors by IP address when they visit your website
- **Visitor Count Display**: Display total visitor count anywhere on your site using a simple shortcode
- **Admin Panel Management**: View all tracked visitors in the WordPress admin panel with a comprehensive list table
- **Search Functionality**: Search visitors by IP address or user agent
- **Sortable Columns**: Sort visitors by IP address or creation date
- **Pagination Support**: Navigate through large visitor lists with pagination
- **Unique Visitor Detection**: Prevents duplicate entries for the same IP address
- **Formatted Display**: Visitor count is displayed with zero-padding for numbers below 1000 (e.g., 0042)

## Installation

1. Upload the `wp-visitors` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. The plugin will automatically create the necessary database table upon activation

## Requirements

- WordPress 5.0 or higher
- PHP 7.0 or higher
- MySQL 5.6 or higher

## Usage

### Displaying Visitor Count

To display the total number of visitors on your website, use the following shortcode anywhere in your posts, pages, or widgets:

```
[wp_visitors_count]
```

**Example:**
- Add `[wp_visitors_count]` to a page or post
- The shortcode will output: `<div class="wp-visitors-count">0042</div>` (where 0042 is the visitor count)

**Styling:**
You can style the visitor count display by targeting the `.wp-visitors-count` CSS class in your theme's stylesheet:

```css
.wp-visitors-count {
    font-size: 24px;
    font-weight: bold;
    color: #333;
}
```

### Admin Panel

After activation, you can view all tracked visitors by navigating to **Visitors** in your WordPress admin menu. The admin panel provides:

- **List View**: See all visitors with their IP addresses, user agents, and visit timestamps
- **Search**: Search for specific visitors by IP address or user agent
- **Sorting**: Sort visitors by IP address or creation date (ascending/descending)
- **Pagination**: Configure items per page (default: 20)

## How It Works

1. **Visitor Tracking**: When a visitor loads any page on your website, the plugin checks their IP address against existing records
2. **Unique Detection**: If the IP address is new, it's added to the database along with the user agent and timestamp
3. **Database Storage**: All visitor data is stored in the `wp_wp_visitors` table with the following structure:
   - `id`: Auto-increment primary key
   - `ip_address`: Visitor's IP address (unique)
   - `user_agent`: Visitor's browser user agent
   - `created_at`: Timestamp of the visit

## Database Table

The plugin creates a custom table `{prefix}_wp_visitors` with the following structure:

```sql
CREATE TABLE wp_wp_visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(255) NOT NULL,
    user_agent VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY ip_address (ip_address)
)
```

## Privacy Considerations

This plugin tracks visitor IP addresses and user agents. Please ensure compliance with your local privacy laws (such as GDPR, CCPA, etc.) when using this plugin. Consider:

- Adding a privacy policy notice about visitor tracking
- Providing users with information about data collection
- Implementing data retention policies if required by law

## Uninstallation

When the plugin is deactivated, the database table remains intact. To completely remove the plugin and its data:

1. Deactivate the plugin
2. Delete the plugin files
3. Manually drop the `{prefix}_wp_visitors` table from your database (optional)

## Support

For issues, questions, or contributions, please visit the [GitHub repository](https://github.com/ancilkanto/wp-vistors).

## Changelog

### 1.0.0
- Initial release
- Automatic visitor tracking
- Shortcode for displaying visitor count
- Admin panel with visitor list
- Search and sorting functionality

## License

This plugin is licensed under the GPL v2 or later.

```
Copyright (C) 2024 Ancil K Anto

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.
```

## Author

**Ancil K Anto**

- GitHub: [@ancilkanto](https://github.com/ancilkanto)
- Plugin URI: https://github.com/ancilkanto/wp-vistors

## Credits

Built with WordPress best practices and security standards in mind.
