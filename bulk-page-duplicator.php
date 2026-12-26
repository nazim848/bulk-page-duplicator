<?php
/*
Plugin Name: Duplicate Page & Post – Page Duplicator with Bulk Copy
Description: Duplicate any page, post or custom post type with one click. Clone one item as a draft, or bulk duplicate pages from a template.
Version: 1.4.0
Author: Nazim Husain
Author URI: https://nazimansari.com
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: bulk-page-duplicator
Domain Path: /languages
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.2

This plugin is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
any later version.

This plugin is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this plugin. If not, see https://www.gnu.org/licenses/gpl-2.0.html.
*/

// If this file is called directly, abort.
if (!defined('WPINC')) {
	die;
}

define('BULK_PAGE_DUPLICATOR_VERSION', '1.4.0');

define('BULK_PAGE_DUPLICATOR_PATH', plugin_dir_path(__FILE__));
define('BULK_PAGE_DUPLICATOR_URL', plugin_dir_url(__FILE__));

// Load core class
require_once BULK_PAGE_DUPLICATOR_PATH . 'includes/class-bulk-page-duplicator-settings.php';
require_once BULK_PAGE_DUPLICATOR_PATH . 'includes/class-bulk-page-duplicator.php';
require_once BULK_PAGE_DUPLICATOR_PATH . 'includes/class-bulk-page-duplicator-quick-duplicate.php';
$bulk_page_duplicator_quick_duplicate = new Bulk_Page_Duplicator_Quick_Duplicate();
$bulk_page_duplicator_quick_duplicate->init();
// Front-end list of generated pages (shortcode and block).
require_once BULK_PAGE_DUPLICATOR_PATH . 'includes/class-bulk-page-duplicator-listing.php';
$bulk_page_duplicator_listing = new Bulk_Page_Duplicator_Listing();
$bulk_page_duplicator_listing->init();
// Saved generators (private post type, registered on every request).
require_once BULK_PAGE_DUPLICATOR_PATH . 'includes/class-bulk-page-duplicator-generators.php';
$bulk_page_duplicator_generators = new Bulk_Page_Duplicator_Generators();
$bulk_page_duplicator_generators->init();
// Load template sync (revision restore runs outside the sync screen too)
require_once BULK_PAGE_DUPLICATOR_PATH . 'includes/class-bulk-page-duplicator-sync.php';
$bulk_page_duplicator_sync = new Bulk_Page_Duplicator_Sync();
$bulk_page_duplicator_sync->init();
// WP-CLI commands.
if (defined('WP_CLI') && WP_CLI) {
	require_once BULK_PAGE_DUPLICATOR_PATH . 'includes/class-bulk-page-duplicator-cli.php';
	WP_CLI::add_command('bulk-page-duplicator', 'Bulk_Page_Duplicator_CLI');
}
// Load admin class if in admin
if (is_admin()) {
	require_once BULK_PAGE_DUPLICATOR_PATH . 'admin/class-bulk-page-duplicator-admin.php';
	$bulk_page_duplicator_admin = new Bulk_Page_Duplicator_Admin();
	$bulk_page_duplicator_admin->init();

	require_once BULK_PAGE_DUPLICATOR_PATH . 'admin/class-bulk-page-duplicator-generators-admin.php';
	$bulk_page_duplicator_generators_admin = new Bulk_Page_Duplicator_Generators_Admin($bulk_page_duplicator_generators);
	$bulk_page_duplicator_generators_admin->init();

	require_once BULK_PAGE_DUPLICATOR_PATH . 'admin/class-bulk-page-duplicator-sync-admin.php';
	$bulk_page_duplicator_sync_admin = new Bulk_Page_Duplicator_Sync_Admin($bulk_page_duplicator_sync);
	$bulk_page_duplicator_sync_admin->init();

	require_once BULK_PAGE_DUPLICATOR_PATH . 'admin/class-bulk-page-duplicator-settings-admin.php';
	$bulk_page_duplicator_settings_admin = new Bulk_Page_Duplicator_Settings_Admin();
	$bulk_page_duplicator_settings_admin->init();

	require_once BULK_PAGE_DUPLICATOR_PATH . 'admin/class-bulk-page-duplicator-tabs.php';
	$bulk_page_duplicator_tabs = new Bulk_Page_Duplicator_Tabs();
	$bulk_page_duplicator_tabs->init();
}
