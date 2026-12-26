<?php

/**
 * Settings for one-click duplication.
 *
 * @package BulkPageDuplicator
 */

if (!defined('ABSPATH')) exit;

class Bulk_Page_Duplicator_Settings {
	/**
	 * Option holding the settings.
	 */
	const OPTION = 'bpd_duplicate_settings';

	/**
	 * Default settings. They match how one-click duplication worked before settings existed.
	 *
	 * Roles and post types are stored as exclusions so that ones added later are available by default.
	 *
	 * @return array
	 */
	public static function get_defaults() {
		return array(
			'status'              => 'draft',
			'title_prefix'        => '',
			/* translators: %s: title of the item being duplicated. */
			'title_suffix'        => trim(sprintf(__('%s (Copy)', 'bulk-page-duplicator'), '')),
			'redirect'            => 'auto',
			'disabled_roles'      => array(),
			'disabled_post_types' => array(),
		);
	}

	/**
	 * Get the saved settings merged with the defaults.
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option(self::OPTION, array());
		return self::normalize(is_array($saved) ? $saved : array());
	}

	/**
	 * Statuses a copy can be given.
	 *
	 * @return array Labels keyed by status.
	 */
	public static function get_status_choices() {
		return array(
			'draft'   => __('Draft', 'bulk-page-duplicator'),
			'pending' => __('Pending review', 'bulk-page-duplicator'),
			'private' => __('Private', 'bulk-page-duplicator'),
			'publish' => __('Published', 'bulk-page-duplicator'),
		);
	}

	/**
	 * Where to go after duplicating one item.
	 *
	 * @return array Labels keyed by choice.
	 */
	public static function get_redirect_choices() {
		return array(
			'auto' => __('Stay on the list, or open the copy when duplicating from the editor or admin bar', 'bulk-page-duplicator'),
			'edit' => __('Always open the copy in the editor', 'bulk-page-duplicator'),
			'list' => __('Always go to the list of pages or posts', 'bulk-page-duplicator'),
		);
	}

	/**
	 * Roles that can be switched on or off: those able to edit content, except administrators.
	 *
	 * @return array Role names keyed by role.
	 */
	public static function get_role_choices() {
		$choices = array();
		foreach (wp_roles()->roles as $role => $details) {
			$capabilities = isset($details['capabilities']) ? array_filter((array) $details['capabilities']) : array();
			if (!empty($capabilities['manage_options']) || (empty($capabilities['edit_posts']) && empty($capabilities['edit_pages']))) {
				continue;
			}
			$choices[$role] = translate_user_role($details['name']);
		}

		return $choices;
	}

	/**
	 * Whether the current user's role may use one-click duplication.
	 *
	 * This only narrows access: capability checks for the item still apply.
	 *
	 * @return bool
	 */
	public static function current_user_allowed() {
		if (current_user_can('manage_options')) {
			return true;
		}

		$settings = self::get();
		$roles = (array) wp_get_current_user()->roles;

		return empty($settings['disabled_roles']) || empty($roles) || (bool) array_diff($roles, $settings['disabled_roles']);
	}

	/**
	 * Whether a post type shows Duplicate links.
	 *
	 * @param string $post_type Post type.
	 * @return bool
	 */
	public static function is_post_type_enabled($post_type) {
		$settings = self::get();
		return !in_array($post_type, $settings['disabled_post_types'], true);
	}

	/**
	 * Build the title for a copy.
	 *
	 * @param string $title Title of the source item.
	 * @return string
	 */
	public static function build_title($title) {
		if ('' === $title) {
			return '';
		}

		$settings = self::get();
		return implode(' ', array_filter(array($settings['title_prefix'], $title, $settings['title_suffix']), 'strlen'));
	}

	/**
	 * Sanitize settings before they are saved.
	 *
	 * WordPress can run this twice for one save, so already-sanitized values pass through unchanged.
	 *
	 * @param mixed $input Submitted or stored settings.
	 * @return array
	 */
	public static function sanitize($input) {
		$input = is_array($input) ? $input : array();

		if (!empty($input['submitted'])) {
			// The form lists what is allowed. Convert it to exclusions, keeping any for
			// roles or post types that are not registered right now.
			$saved = self::get();
			$core = new Bulk_Page_Duplicator_Core();
			$input['disabled_roles'] = self::get_exclusions($input, 'roles', array_keys(self::get_role_choices()), $saved['disabled_roles']);
			$input['disabled_post_types'] = self::get_exclusions($input, 'post_types', $core->get_duplicable_post_types(), $saved['disabled_post_types']);
		}

		return self::normalize($input);
	}

	/**
	 * Turn a list of ticked choices into a list of exclusions.
	 *
	 * @param array    $input   Submitted settings.
	 * @param string   $key     Key of the ticked choices.
	 * @param string[] $choices Choices shown on the form.
	 * @param string[] $saved   Exclusions saved earlier.
	 * @return string[]
	 */
	private static function get_exclusions($input, $key, $choices, $saved) {
		$ticked = isset($input[$key]) ? array_filter((array) $input[$key], 'is_string') : array();
		return array_merge(array_diff($choices, $ticked), array_diff($saved, $choices));
	}

	/**
	 * Fill in defaults and drop invalid values.
	 *
	 * @param array $settings Settings.
	 * @return array
	 */
	private static function normalize($settings) {
		$defaults = self::get_defaults();
		$settings = array_merge($defaults, array_intersect_key($settings, $defaults));

		foreach (array('title_prefix', 'title_suffix') as $key) {
			$settings[$key] = is_string($settings[$key]) ? sanitize_text_field($settings[$key]) : $defaults[$key];
		}
		if (!is_string($settings['status']) || !array_key_exists($settings['status'], self::get_status_choices())) {
			$settings['status'] = $defaults['status'];
		}
		if (!is_string($settings['redirect']) || !array_key_exists($settings['redirect'], self::get_redirect_choices())) {
			$settings['redirect'] = $defaults['redirect'];
		}
		foreach (array('disabled_roles', 'disabled_post_types') as $key) {
			$settings[$key] = array_values(array_unique(array_filter((array) $settings[$key], 'is_string')));
		}

		return $settings;
	}
}
