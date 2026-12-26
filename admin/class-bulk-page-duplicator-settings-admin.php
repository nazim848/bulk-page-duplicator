<?php

/**
 * Settings screen for one-click duplication, and the review request.
 *
 * @package BulkPageDuplicator
 */

if (!defined('ABSPATH')) exit;

class Bulk_Page_Duplicator_Settings_Admin {
	/**
	 * Admin page slug and settings group.
	 */
	const PAGE_SLUG = 'bpd-settings';

	/**
	 * User meta: number of items duplicated with one click.
	 */
	const COUNT_META = 'bpd_duplicate_count';

	/**
	 * User meta: set once the review request has been answered.
	 */
	const REVIEW_META = 'bpd_review_dismissed';

	/**
	 * Successful uses before asking for a review.
	 */
	const REVIEW_AFTER_DUPLICATES = 5;
	const REVIEW_AFTER_BULK_RUNS = 3;

	/**
	 * Register admin hooks.
	 */
	public function init() {
		add_action('admin_menu', array($this, 'add_admin_menu'));
		add_action('admin_init', array($this, 'register_settings'));
		add_action('bpd_after_duplicate_post', array($this, 'count_duplicate'));
		add_action('admin_notices', array($this, 'show_review_request'));
		add_action('admin_post_bpd_review', array($this, 'handle_review_response'));
	}

	/**
	 * URL of the settings screen.
	 *
	 * @return string
	 */
	public static function get_page_url() {
		return admin_url('options-general.php?page=' . self::PAGE_SLUG);
	}

	/**
	 * Register the Settings > Page Duplicator screen.
	 */
	public function add_admin_menu() {
		add_options_page(
			__('Page Duplicator Settings', 'bulk-page-duplicator'),
			__('Page Duplicator', 'bulk-page-duplicator'),
			'manage_options',
			self::PAGE_SLUG,
			array($this, 'render_page')
		);
	}

	/**
	 * Register the setting with WordPress.
	 */
	public function register_settings() {
		register_setting(self::PAGE_SLUG, Bulk_Page_Duplicator_Settings::OPTION, array(
			'type'              => 'array',
			'sanitize_callback' => array('Bulk_Page_Duplicator_Settings', 'sanitize'),
		));
	}

	/**
	 * Render the settings screen.
	 */
	public function render_page() {
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have permission to access this page.', 'bulk-page-duplicator'));
		}

		$bpd_settings = Bulk_Page_Duplicator_Settings::get();
		$bpd_core = new Bulk_Page_Duplicator_Core();
		$bpd_post_types = array_filter(array_map('get_post_type_object', $bpd_core->get_duplicable_post_types()));

		include dirname(__FILE__) . '/views/settings-page.php';
	}

	/**
	 * Count a one-click duplicate for the current user.
	 */
	public function count_duplicate() {
		$user_id = get_current_user_id();
		if ($user_id && !get_user_meta($user_id, self::REVIEW_META, true)) {
			update_user_meta($user_id, self::COUNT_META, absint(get_user_meta($user_id, self::COUNT_META, true)) + 1);
		}
	}

	/**
	 * Ask for a review once, on this plugin's own screens, after it has been used several times.
	 */
	public function show_review_request() {
		$screen = get_current_screen();
		$screens = array('settings_page_' . self::PAGE_SLUG, 'tools_page_bulk-page-duplicator', 'tools_page_' . Bulk_Page_Duplicator_Generators_Admin::PAGE_SLUG);
		if (!$screen || !in_array($screen->id, $screens, true) || !current_user_can('manage_options')) {
			return;
		}

		$user_id = get_current_user_id();
		if (get_user_meta($user_id, self::REVIEW_META, true)) {
			return;
		}

		if (absint(get_user_meta($user_id, self::COUNT_META, true)) < self::REVIEW_AFTER_DUPLICATES) {
			$core = new Bulk_Page_Duplicator_Core();
			if (count($core->get_batch_history(self::REVIEW_AFTER_BULK_RUNS)) < self::REVIEW_AFTER_BULK_RUNS) {
				return;
			}
		}

		$url = wp_nonce_url(admin_url('admin-post.php?action=bpd_review'), 'bpd_review');
		?>
		<div class="notice notice-info">
			<p><?php esc_html_e('Is this plugin saving you time? An honest review on WordPress.org helps other people find it. You will not be asked again.', 'bulk-page-duplicator'); ?></p>
			<p>
				<a class="button button-secondary" href="<?php echo esc_url(add_query_arg('response', 'review', $url)); ?>"><?php esc_html_e('Write a review', 'bulk-page-duplicator'); ?></a>
				<a class="button-link" style="margin-left: 8px;" href="<?php echo esc_url($url); ?>"><?php esc_html_e('No thanks', 'bulk-page-duplicator'); ?></a>
			</p>
		</div>
		<?php
	}

	/**
	 * Remember that the review request was answered, then continue.
	 */
	public function handle_review_response() {
		check_admin_referer('bpd_review');
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have permission to access this page.', 'bulk-page-duplicator'));
		}

		update_user_meta(get_current_user_id(), self::REVIEW_META, 1);
		delete_user_meta(get_current_user_id(), self::COUNT_META);

		if (isset($_GET['response']) && 'review' === sanitize_key(wp_unslash($_GET['response']))) {
			wp_redirect('https://wordpress.org/support/plugin/bulk-page-duplicator/reviews/#new-post'); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- Fixed WordPress.org URL.
			exit;
		}

		$referer = wp_get_referer();
		wp_safe_redirect($referer ? $referer : self::get_page_url());
		exit;
	}
}
