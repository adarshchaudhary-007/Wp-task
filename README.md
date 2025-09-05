# WordPress WooCommerce Project

This project contains a WordPress installation with WooCommerce and a customized Storefront Child theme for an e-commerce website.

## Project Structure

- WordPress core files
- WooCommerce plugin
- Storefront theme
- Custom Storefront Child theme with WooCommerce template overrides

## Setup Instructions

### Prerequisites

- Local web server (like XAMPP, WAMP, or MAMP)
- PHP 7.4 or higher
- MySQL/MariaDB database

### Installation Steps

1. **Set up a database**
   - Create a new MySQL database for WordPress
   - Note the database name, username, and password

2. **Configure WordPress**
   - The `wp-config.php` file has been pre-configured with the following settings:
     - Database Name: `wordpress`
     - Database User: `root`
     - Database Password: `` (empty)
     - Database Host: `localhost`
   - Update these values if your database configuration differs

3. **Move files to web server**
   - Copy the entire `wordpress` directory to your web server's document root

4. **Run the WordPress installation**
   - Navigate to the site in your browser (e.g., http://localhost/wordpress)
   - Follow the WordPress installation wizard

5. **Activate the required components**
   - Log in to the WordPress admin dashboard
   - Navigate to Plugins > Installed Plugins
   - Activate the WooCommerce plugin
   - Navigate to Appearance > Themes
   - Activate the Storefront Child theme

6. **Create dummy products**
   - After activating the theme and WooCommerce, you'll see a notice in the admin dashboard
   - Click the "Create Dummy Products" button to generate 15 sample products

## Features

### Storefront Child Theme

The child theme includes:

- Custom styling for WooCommerce elements
- Template overrides for WooCommerce product pages
- Automatic parent theme style inheritance

### WooCommerce Template Overrides

The following WooCommerce templates have been customized:

- `single-product/price.php` - Enhanced price display with savings calculation

### Dummy Products Generator

A script is included to generate 15 sample products across various categories:

- Clothing
- Electronics
- Home goods
- Accessories
- Sports equipment
- Stationery

## Development Notes

### Adding More Template Overrides

To override additional WooCommerce templates:

1. Copy the template from `wp-content/plugins/woocommerce/templates/` to `wp-content/themes/storefront-child/woocommerce/`
2. Maintain the same directory structure
3. Customize the template as needed

### Modifying Styles

Custom WooCommerce styles are located in:
`wp-content/themes/storefront-child/woocommerce/custom-woocommerce.css`

## Project Requirements Fulfilled

- ✅ WordPress installation
- ✅ WooCommerce installation and activation
- ✅ Storefront theme installation
- ✅ Storefront Child theme creation
- ✅ WooCommerce template overrides
- ✅ Dummy product creation functionality