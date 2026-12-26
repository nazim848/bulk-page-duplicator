<?php

/**
 * One-click duplication settings.
 *
 * Expects $bpd_settings, $bpd_post_types and $bpd_core.
 *
 * @package BulkPageDuplicator
 */
if (!defined('ABSPATH')) exit;

$bpd_option = Bulk_Page_Duplicator_Settings::OPTION;
$bpd_roles = Bulk_Page_Duplicator_Settings::get_role_choices();
?>
<div class="wrap">
	<h1><?php esc_html_e('Page Duplicator Settings', 'bulk-page-duplicator'); ?></h1>
	<p>
		<?php esc_html_e('To duplicate a page or post, hover over it in its list and click "Duplicate". You can also duplicate from the admin bar or while editing.', 'bulk-page-duplicator'); ?>
	</p>
	<p>
		<a href="<?php echo esc_url(admin_url('edit.php?post_type=page')); ?>"><?php esc_html_e('Go to Pages', 'bulk-page-duplicator'); ?></a> |
		<a href="<?php echo esc_url(admin_url('tools.php?page=bulk-page-duplicator')); ?>"><?php esc_html_e('Create many copies at once with Bulk Duplicate', 'bulk-page-duplicator'); ?></a>
	</p>

	<form action="options.php" method="post">
		<?php settings_fields(Bulk_Page_Duplicator_Settings_Admin::PAGE_SLUG); ?>
		<input type="hidden" name="<?php echo esc_attr($bpd_option); ?>[submitted]" value="1">
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="bpd-status"><?php esc_html_e('Status of the copy', 'bulk-page-duplicator'); ?></label></th>
				<td>
					<select id="bpd-status" name="<?php echo esc_attr($bpd_option); ?>[status]" aria-describedby="bpd-status-help">
						<?php foreach (Bulk_Page_Duplicator_Settings::get_status_choices() as $bpd_value => $bpd_label) : ?>
							<option value="<?php echo esc_attr($bpd_value); ?>" <?php selected($bpd_settings['status'], $bpd_value); ?>><?php echo esc_html($bpd_label); ?></option>
						<?php endforeach; ?>
					</select>
					<p class="description" id="bpd-status-help"><?php esc_html_e('People who are not allowed to publish always get a draft instead of a private or published copy.', 'bulk-page-duplicator'); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="bpd-title-prefix"><?php esc_html_e('Text before the title', 'bulk-page-duplicator'); ?></label></th>
				<td><input type="text" class="regular-text" id="bpd-title-prefix" name="<?php echo esc_attr($bpd_option); ?>[title_prefix]" value="<?php echo esc_attr($bpd_settings['title_prefix']); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="bpd-title-suffix"><?php esc_html_e('Text after the title', 'bulk-page-duplicator'); ?></label></th>
				<td>
					<input type="text" class="regular-text" id="bpd-title-suffix" name="<?php echo esc_attr($bpd_option); ?>[title_suffix]" value="<?php echo esc_attr($bpd_settings['title_suffix']); ?>" aria-describedby="bpd-title-help">
					<p class="description" id="bpd-title-help"><?php esc_html_e('Leave both fields empty to keep the original title.', 'bulk-page-duplicator'); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e('After duplicating', 'bulk-page-duplicator'); ?></th>
				<td>
					<fieldset>
						<legend class="screen-reader-text"><?php esc_html_e('After duplicating', 'bulk-page-duplicator'); ?></legend>
						<?php foreach (Bulk_Page_Duplicator_Settings::get_redirect_choices() as $bpd_value => $bpd_label) : ?>
							<label><input type="radio" name="<?php echo esc_attr($bpd_option); ?>[redirect]" value="<?php echo esc_attr($bpd_value); ?>" <?php checked($bpd_settings['redirect'], $bpd_value); ?>> <?php echo esc_html($bpd_label); ?></label><br>
						<?php endforeach; ?>
					</fieldset>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e('Show Duplicate links for', 'bulk-page-duplicator'); ?></th>
				<td>
					<fieldset>
						<legend class="screen-reader-text"><?php esc_html_e('Show Duplicate links for', 'bulk-page-duplicator'); ?></legend>
						<?php foreach ($bpd_post_types as $bpd_post_type) : ?>
							<label><input type="checkbox" name="<?php echo esc_attr($bpd_option); ?>[post_types][]" value="<?php echo esc_attr($bpd_post_type->name); ?>" <?php checked(!in_array($bpd_post_type->name, $bpd_settings['disabled_post_types'], true)); ?>> <?php echo esc_html($bpd_post_type->labels->name); ?></label><br>
						<?php endforeach; ?>
					</fieldset>
					<?php if (class_exists('WooCommerce')) : ?>
						<p class="description"><?php esc_html_e('WooCommerce products have their own Duplicate link.', 'bulk-page-duplicator'); ?></p>
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e('Who can duplicate', 'bulk-page-duplicator'); ?></th>
				<td>
					<fieldset>
						<legend class="screen-reader-text"><?php esc_html_e('Who can duplicate', 'bulk-page-duplicator'); ?></legend>
						<?php foreach ($bpd_roles as $bpd_role => $bpd_label) : ?>
							<label><input type="checkbox" name="<?php echo esc_attr($bpd_option); ?>[roles][]" value="<?php echo esc_attr($bpd_role); ?>" <?php checked(!in_array($bpd_role, $bpd_settings['disabled_roles'], true)); ?>> <?php echo esc_html($bpd_label); ?></label><br>
						<?php endforeach; ?>
					</fieldset>
					<p class="description"><?php esc_html_e('Administrators can always duplicate. Everyone else can only duplicate items they are allowed to edit.', 'bulk-page-duplicator'); ?></p>
				</td>
			</tr>
		</table>
		<?php submit_button(); ?>
	</form>
</div>
