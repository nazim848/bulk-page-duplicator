# Duplicate Page & Post – Page Duplicator with Bulk Copy

A free WordPress plugin to duplicate any page, post or custom post type with one click. It can also create many pages from one template, with different text on each. Formerly Bulk Page Duplicator; the slug and text domain are still `bulk-page-duplicator`.

[View it on WordPress.org](https://wordpress.org/plugins/bulk-page-duplicator/)

## Features

- One-click Duplicate in post lists, the admin bar, the block editor and the classic editor, plus a bulk action.
- Settings for the copy's status, title text, redirect, post types and roles (Tools > Page Duplicator > Settings).
- Copies custom fields, terms, featured images, SEO data (Yoast, Rank Math, AIOSEO, SEOPress) and page builder layouts (Elementor, Beaver Builder, Bricks).
- Bulk Duplicate (Tools > Page Duplicator): text replacement, CSV import, dry run and rollback.
- Page Generators, Template Sync, a Generated Pages List block and WP-CLI commands.

See [readme.txt](readme.txt) for full documentation.

## Changelog

### 1.4.0

- New name, with one-click duplication first.
- Settings for one-click duplication: status, title text, redirect, post types and roles.
- Tools > Bulk Page Duplicator is now Tools > Page Duplicator, with a tab for each screen.
- Fixed Page Generators running when only opened or saved.
- Tested with WordPress 7.2.

### 1.3.0

The WordPress.org [readme.txt](readme.txt) includes CSV examples, shortcode options, WP-CLI commands, and the full changelog. Every feature is free.

- Named `{{placeholders}}` from CSV header rows, and quoted CSV values that may contain commas.
- Custom field (ACF, Meta Box, Pods) replacement in duplication, generators and sync.
- "Generated Pages List" block and `[bpd_generated_pages]` shortcode.
- WP-CLI: `wp bulk-page-duplicator generator list|run` and `wp bulk-page-duplicator sync`.
- Exact-case placeholders preserve input capitalization, such as "iPhone Town"; preview existing templates with Dry Run before generating new pages.

### 1.2.0

- One-click and bulk "Duplicate" actions in post lists, the admin bar and both editors.
- Page Generators: reusable templates with rows; re-run to create, update or trash items.
- Template Sync: push template changes to generated pages, with preview, hand-edit protection and revisions.
- Bulk duplication copies the template's excerpt, menu order and (optionally) terms.

### 1.1.1

- Security, data-integrity, rollback, compatibility, and large-site performance fixes.

### 1.1.0

-  Feature: Custom Post Type Support - Duplicate any post type.
-  Feature: Multiple placeholder support - Now you can replace multiple texts.
-  Feature: CSV/TXT Import - Load replacement values in bulk from files.
-  Feature: Dry Run Mode - Preview what will be created before execution.
-  Feature: Enhanced Template Selector - Searchable dropdown with thumbnails and metadata.
-  Feature: Featured Image Support - Option to copy the featured image to duplicates.
-  Feature: Improved Results Log - Added summaries, status filtering, and CSV export.
-  Feature: Real-time Progress Feedback - ETA, current item tracking, and browser notifications.
-  Feature: Saved Preferences - Remembers user settings (post type, status, options).
-  Feature: Taxonomy Assignment - Bulk assign categories and tags to created items.
-  Feature: Undo/Rollback - History of operations with the ability to bulk-delete created pages.
-  Feature: Validation & Error Prevention - Real-time checking for placeholders and duplicates.
-  Feature: Extended Page Builder Support - Added Beaver Builder and Bricks Builder compatibility.

### 1.0.1

-  Fixed capitalization for hyphenated names and improved multi-word placeholder replacement in slugs.

### 1.0.0

-  Initial release

## License

This plugin is free software, released under the GPLv2 or later.
