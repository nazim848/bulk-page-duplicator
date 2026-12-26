<?php

/**
 * Tabs that join the plugin's screens under one Tools > Page Duplicator menu item.
 *
 * Every screen keeps its own page slug, so existing links and bookmarks still work.
 *
 * @package BulkPageDuplicator
 */

if (!defined('ABSPATH')) exit;

class Bulk_Page_Duplicator_Tabs {
	/**
	 * Slug of the screen shown in the menu.
	 */
	const MAIN_SLUG = 'bulk-page-duplicator';

	/**
	 * Register hooks.
	 */
	public function init() {
		add_action('admin_head', array($this, 'hide_menu_items'));
		add_filter('submenu_file', array($this, 'highlight_menu_item'));
	}

	/**
	 * Tab labels keyed by page slug.
	 *
	 * @return array
	 */
	public static function get_tabs() {
		return array(
			self::MAIN_SLUG                                  => __('Bulk Duplicate', 'bulk-page-duplicator'),
			Bulk_Page_Duplicator_Generators_Admin::PAGE_SLUG => __('Page Generators', 'bulk-page-duplicator'),
			Bulk_Page_Duplicator_Sync_Admin::PAGE_SLUG       => __('Template Sync', 'bulk-page-duplicator'),
			Bulk_Page_Duplicator_Settings_Admin::PAGE_SLUG   => __('Settings', 'bulk-page-duplicator'),
		);
	}

	/**
	 * Keep only the main screen in the menu. The others stay registered and open from their tabs.
	 */
	public function hide_menu_items() {
		foreach (array_keys(self::get_tabs()) as $slug) {
			if (self::MAIN_SLUG !== $slug) {
				remove_submenu_page('tools.php', $slug);
			}
		}
	}

	/**
	 * Highlight Tools > Page Duplicator on every tab.
	 *
	 * @param string|null $submenu_file Current submenu file.
	 * @return string|null
	 */
	public function highlight_menu_item($submenu_file) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only menu state.
		$page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
		return array_key_exists($page, self::get_tabs()) ? self::MAIN_SLUG : $submenu_file;
	}

	/**
	 * Print the page title and tabs. WordPress moves admin notices below them.
	 *
	 * @param string $current Slug of the current screen.
	 */
	public static function render_header($current) {
		?>
		<h1><?php esc_html_e('Page Duplicator', 'bulk-page-duplicator'); ?></h1>
		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e('Page Duplicator screens', 'bulk-page-duplicator'); ?>" style="margin-bottom: 16px;">
			<?php foreach (self::get_tabs() as $slug => $label) : ?>
				<a href="<?php echo esc_url(admin_url('tools.php?page=' . $slug)); ?>" class="nav-tab<?php echo $current === $slug ? ' nav-tab-active' : ''; ?>"<?php echo $current === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html($label); ?></a>
			<?php endforeach; ?>
		</nav>
		<hr class="wp-header-end">
		<?php
	}
}
