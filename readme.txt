=== Duplicate Page & Post – Page Duplicator with Bulk Copy ===
Contributors: nazim848
Donate link: https://buymeacoffee.com/nazim848
Tags: duplicate page, duplicate post, clone page, clone post, bulk duplicate
Requires at least: 5.0
Tested up to: 7.2
Stable tag: 1.4.0
Requires PHP: 7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Duplicate any page, post or custom post type with one click. Clone one item as a draft, or bulk duplicate pages from a template.

== Description ==
Need to duplicate a page? Hover over it, click **Duplicate**, and you have a new draft with the same content, images, fields and layout. No copying and pasting, and no rebuilding.

It works the same way when you want to duplicate a post or a custom post type. When you need more than one copy, you can duplicate a whole selection, or turn one page into many with different text on each.

Every feature is free.

= Duplicate a page or post in one click =
You will find the Duplicate link wherever you are working:

* In the Pages and Posts lists, under each title.
* In the block editor and the classic editor.
* In the admin bar, while viewing or editing a page.
* In the Bulk actions menu, to clone several items at once.

= What gets copied =
* Content, excerpt, parent page, page template and menu order.
* Featured image, categories, tags and other terms.
* Custom fields, including ACF and Meta Box.
* Page builder layouts: Elementor, Beaver Builder and Bricks.
* SEO titles and descriptions: Yoast SEO, Rank Math, All in One SEO and SEOPress.

The original is never changed.

= Choose how duplicate pages and posts are made =
Under `Tools > Page Duplicator > Settings` you can set:

* The status of the copy: draft, pending review, private or published.
* Text to add before or after the title, such as "(Copy)".
* Whether to stay on the list or open the copy in the editor.
* Which post types show the Duplicate link, and which user roles can use it.

= Bulk duplicate pages with different text =
Creating a page for every city, service or product? Build one page as a template, enter the text to replace, and add one line for each new page. The plugin replaces that text in titles, slugs, content, custom fields, page builder data and SEO fields.

* Paste your values or import a CSV file.
* Preview every title and slug with a dry run before anything is created.
* Undo a whole run from Recent Operations.

= Keep your copies up to date =
* **Page Generators** save a template and its list of values, so you can add new pages later.
* **Template Sync** pushes changes in the template to the pages made from it. You see a preview first, and pages edited by hand are skipped unless you choose otherwise.
* **Generated Pages List** is a block and shortcode for "Areas we serve" style pages.
* **WP-CLI commands** run generators and syncs from the command line.

== Installation ==
1. In your WordPress admin, go to `Plugins > Add New Plugin` and search for "Duplicate Page & Post – Page Duplicator with Bulk Copy".
2. Click `Install Now`, then `Activate`.
3. Go to `Pages > All Pages`, hover over a page and click `Duplicate`.

To change how copies are made, go to `Tools > Page Duplicator > Settings`. To create many pages from a template, go to `Tools > Page Duplicator`.

== Frequently Asked Questions ==

= How do I duplicate a page in WordPress? =
Go to `Pages > All Pages`, hover over the page and click `Duplicate`. The copy appears in the list as a draft. You can also click `Duplicate` in the admin bar or in the editor, which opens the copy straight away.

= How do I duplicate a post? =
The same way: go to `Posts > All Posts`, hover over the post and click `Duplicate`. Its categories, tags and featured image are copied too.

= Can I duplicate several pages at once? =
Yes. Tick the pages in the list, choose `Duplicate` from the Bulk actions menu and click `Apply`.

= Can I duplicate an Elementor page? =
Yes. The Elementor layout is copied with the page. Beaver Builder and Bricks layouts are copied too.

= Can I duplicate custom post types? =
Yes, any public custom post type. WooCommerce products are the exception, because WooCommerce has its own Duplicate link that handles SKUs.

= Can I publish the copy straight away? =
Yes. Choose "Published" under `Tools > Page Duplicator > Settings`. People who are not allowed to publish still get a draft.

= Can I remove "(Copy)" from the title? =
Yes. Clear "Text after the title" under `Tools > Page Duplicator > Settings`, or replace it with your own text.

= Who can duplicate pages and posts? =
Anyone who can edit an item and create new items of that type. You can switch this off for individual roles in the settings. Bulk Duplicate, Page Generators, Template Sync and Settings are for administrators only.

= How do I create many pages with different text? =
1. Go to `Tools > Page Duplicator` and choose your template, for example "Plumber in London".
2. Enter the text to replace: `London`.
3. Add one value per line: `Manchester`, `Leeds`, `Bristol`.
4. Click `Dry Run (Preview)` to check the result, then `Start Duplication`.

Pages whose slug already exists are skipped, never overwritten.

= Can I replace more than one piece of text? =
Yes. Separate the placeholders with commas, such as `London, UK`, and give each line the same number of values: `Paris, France`. Put double quotes around a value that contains a comma: `"Paris, France", EU`. Quoted values cannot contain line breaks.

= What should my CSV file look like? =
Use one row per page. If the first row has column names, the plugin offers to use them as placeholders:

    City,Phone Number
    Manchester,0161 496 0000
    Birmingham,0121 496 0000

Then write `{{city}}` and `{{phone_number}}` in your template wherever the values should appear.

= Does replacing text keep capital letters? =
Text matching the placeholder exactly as typed is replaced with your value exactly as entered, so "iPhone Town" stays as it is. Other versions follow the original: `LONDON` becomes `PARIS`.

= Can I undo a bulk run? =
Yes. Recent Operations on the Bulk Duplicate screen can delete everything a run created.

= What happens to pages I edited by hand when I sync a template? =
They are skipped unless you tick "Overwrite". A revision is saved before any page is changed.

= How do I list my generated pages? =
Add the "Generated Pages List" block, or use the shortcode with your template's ID: `[bpd_generated_pages template="123" columns="3" orderby="title" show_excerpt="yes"]`. Use `generator="45"` instead to list one generator's pages. Only published items are shown, 100 by default and up to 500 with `limit="500"`.

= Which WP-CLI commands are available? =
Run them as an administrator with `--user`:

* `wp bulk-page-duplicator generator list --user=admin`
* `wp bulk-page-duplicator generator run 45 --dry-run --user=admin`
* `wp bulk-page-duplicator sync 123 --fields=content,excerpt --dry-run --user=admin`

Remove `--dry-run` to apply the changes. `generator run` accepts `--no-update` to leave existing pages alone, and `sync` accepts `--overwrite-edited` to replace hand-edited pages.

= What happened to Bulk Page Duplicator? =
This is the same plugin with a new name. Your pages, generators and settings are unchanged, and the bulk tool is now at `Tools > Page Duplicator`.

= Does uninstalling delete my copies? =
No. Uninstalling removes the plugin's settings, history and generators. The pages and posts you created are kept.

== Screenshots ==

1. Duplicate a page or post with one click from the list. The copy is saved as a draft.
2. Duplicate from the block editor while you work.
3. Settings: choose the copy's status, title text, redirect, post types and user roles.
4. Select several pages and duplicate them together from the Bulk actions menu.
5. Bulk Duplicate: create many pages from one template, with different text on each.
6. Dry run: check every title and slug before anything is created.
7. Results log, and Recent Operations to undo a whole run.
8. Page Generators: each value with its page. Add a value to create a new page later.
9. Template Sync: preview which pages will change. Pages edited by hand are skipped.
10. Generated Pages List block, for "Areas we serve" style pages.

== Changelog ==

= 1.4.0 =
**New**

* The plugin is now called "Duplicate Page & Post – Page Duplicator with Bulk Copy". Existing pages, generators, shortcodes and WP-CLI commands keep working.
* Settings for one-click duplication (`Tools > Page Duplicator > Settings`): status of the copy, text before or after the title, where to go afterwards, and which post types and roles can use it.
* "Settings" and "Bulk Duplicate" links on the Plugins screen.

**Changed**

* `Tools > Bulk Page Duplicator` is now `Tools > Page Duplicator`, with tabs for Bulk Duplicate, Page Generators, Template Sync and Settings. Old links still work.
* Tested with WordPress 7.2.

**Fixed**

* Page Generators no longer run on their own. Opening or saving a generator could create its missing pages straight away; now pages are created only when you click "Save and Run".

= 1.3.0 =
**New**

* Named placeholders from CSV column headers: `City,Phone Number` can become `{{city}}, {{phone_number}}`.
* Quoted CSV values containing commas, in bulk duplication and Page Generators.
* Custom field replacement in bulk duplication, Page Generators and Template Sync, including nested field data used by ACF, Meta Box and similar plugins.
* "Generated Pages List" block and `[bpd_generated_pages]` shortcode, with template or generator selection, sorting, columns and optional excerpts.
* WP-CLI commands to list and run generators and sync templates, with dry runs.

**Changed**

* A placeholder matching exactly as typed now inserts the value exactly as entered, preserving names such as "iPhone Town" and "McAllen". Other case variants still receive matching capitalization. Check existing templates with Dry Run before generating new pages.

= 1.2.0 =
**New**

* One-click "Duplicate" links in the Pages and Posts lists, the admin bar, the classic editor and the block editor, plus a "Duplicate" bulk action.
* "Bulk Duplicate" link on each page that opens the bulk tool with that page as the template.
* Page Generators (Tools > Page Generators): save a template, its placeholders and values, and run it again at any time. New values create pages, edited values update their pages, and removed values move their pages to the trash after confirmation.
* "Save as Generator" button on the bulk duplication screen. Pages created earlier from the same template are linked instead of duplicated.
* Template Sync: push template changes (content, excerpt, Elementor, Beaver Builder, Bricks, SEO meta, featured image, page template, terms, title, slug) to every generated page, with a preview, hand-edit protection and a revision saved before each change.
* Editor box showing how many pages a template generated, or which template a page came from.
* "Copy Template Terms" option, and an "Open" link on the Plugins screen.

**Improved**

* Bulk duplication now copies the template's excerpt (with placeholder replacement) and menu order.

**Fixed**

* All in One SEO 4 titles, descriptions, social titles and focus keyphrases are now copied and replaced.
* Multiple placeholders no longer interfere with each other (for example the "uk" in "Dukeville" when "UK" is also a placeholder).
* Backslashes in content and Beaver Builder settings are kept.
* Page builder and SEO options are no longer saved as off while that plugin is inactive. If Elementor replacement was turned off this way, tick "Elementor Data" once to turn it back on.

= 1.1.1 =
* Hardened AJAX authorization and output handling.
* Fixed rollback tracking for concurrent and multi-batch operations.
* Preserved multi-valued metadata and optional featured image and Elementor behavior.
* Improved large-site template, taxonomy, and dry-run performance.
* Added complete uninstall cleanup and WordPress 5.0-compatible history dates.

= 1.1.0 =
* Added support for duplicating any public post type.
* Added multiple placeholder replacement.
* Added CSV/TXT import for replacement values.
* Added Dry Run preview mode.
* Added searchable template selector with thumbnails and metadata.
* Added featured image copy option.
* Added enhanced results log with summaries, filters, and CSV export.
* Added real-time progress feedback with ETA and current item tracking.
* Added saved user preferences.
* Added taxonomy term assignment for generated items.
* Added operation history with rollback support.
* Added improved validation and duplicate prevention.
* Added extended page builder support for Beaver Builder and Bricks.

= 1.0.1 =
* Improved capitalization handling for hyphenated names.
* Improved multi-word placeholder replacement in slugs.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.4.0 =
New name and new settings for one-click duplication: copy status, title text, redirect, post types and roles. Fixes Page Generators creating pages when only opened or saved. All screens are now under Tools > Page Duplicator.

= 1.3.0 =
Adds named CSV placeholders, custom field replacement, a Generated Pages List block/shortcode and WP-CLI. Exact-case placeholders now preserve input capitalization; preview existing templates with Dry Run.

= 1.2.0 =
Adds one-click Duplicate, reusable Page Generators and Template Sync to push template changes to generated pages, plus All in One SEO 4 and multi-placeholder fixes.

= 1.1.1 =
Security, data-integrity, rollback, compatibility, and large-site performance fixes.

= 1.1.0 =
Major release with Dry Run preview, CSV import, rollback history, taxonomy assignment, and improved builder support.

== License ==
This plugin is free software released under the GPLv2 or later.
