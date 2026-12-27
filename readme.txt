=== Dynamic Field for Elementor Forms - Populate Anything ===
Contributors: addonsorg
Tags: elementor, forms, dynamic field, custom field, user input
Requires at least: 5.0
Tested up to: 7.2
Stable tag: 2.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Pull data from URL Query Parameter, posts, users, terms, Database, CSV, or custom sources and display them directly inside your forms.

== Description ==

[youtube https://www.youtube.com/watch?v=K8HDgRYOOUs]

**DEMO**: <https://demo.add-ons.org/demo-dynamic-field/?key=wordpress.org&checkbox=Check1|Check2|checkURL&radio=Radio%202>
**Document**: <https://add-ons.org/document-dynamic-field-for-elementor-forms/>
**Pro Version**: <https://add-ons.org/plugin/dynamic-field-for-elementor-forms/>

**Dynamic Field for Elementor Forms - Populate Anything** supercharges your native Elementor Forms by automatically pulling live, dynamic data directly into your form fields! Stop manually typing out dozens of radio buttons or select dropdown options.

Whether you need to auto-populate a "Select Product" dropdown with your WooCommerce products, instantly grab the logged-in User's Email, pull parameters straight from the URL string (`?ref=affiliate_id`), or read a table of your database or a CSV file, this add-on makes it effortless.

It works globally and integrates seamlessly with Elementor's native Input, Select, Checkbox, Radio, and Hidden fields. Save time, reduce data entry errors, and build powerful, intelligent workflows.

== Dynamic Options for Select, Radio, Checkbox ==

[youtube https://www.youtube.com/watch?v=0TuhqE4RIGw]

== Features & Data Sources ==
* **Works with All Field Types:** Perfectly overrides native Text, Email, Url, Password, Hidden, Search, Select, Radio, and Checkboxes fields without writing any custom code.
* **URL Query Parameters:** Grab values from the URL query string (e.g. `?product_id=15`) to prefill inputs or dynamically filter fields automatically. Ideal for affiliate tracking or linked smart forms.
* **WordPress Posts & Custom Post Types:** Dynamically generate a dropdown or radio list of any post type (Posts, Pages, WooCommerce Products or CPTs). Visitors see the title, and the form sends the Title, Slug, ID or a Custom Field.
* **User Data:** Fill in the data of the logged-in user: Username, Display Name, Email or any custom User Meta, for example `billing_phone`.
* **Post Meta:** Fill in a custom field of the page or post that shows the form, for example a product code or a price.
* **Taxonomy Terms:** Automatically populate field options pulling from Categories, Tags, or WooCommerce Product Categories. The form sends the term Name, Slug or ID.
* **WordPress Options:** Grab direct system values from the `wp_options` table to load site-wide settings or dynamic theme data.
* **Current Date / Time:** Automatically insert timestamps into hidden fields when a form is loaded. Fully supports custom PHP date/time formats (`Y-m-d H:i:s`).

== PRO Data Sources ==
* **Database Table (Pro):** Fetch data straight from any table in the database of your website (e.g., your own custom CRM table like `wp_custom_leads`). Specify the exact Table Name and Column easily.
* **.CSV Files (Pro):** Automatically import thousands of drop-down options direct from a `.csv` file uploaded via your Media Library or linked via an external URL. Incredible for huge, frequently updated datasets.
* **Shortcodes (Pro):** Run any WordPress shortcode (e.g., `[my_custom_stock]`) and inject its dynamic output straight into your field. Can be used for powerful cross-plugin integrations.

== Why Choose Populate Anything? ==
If you want to build advanced, auto-adapting forms that feel personalized to your users, this is the tool. It dramatically saves administrative time—if you add a new "Service" Post to your website, your Elementor Form dropdown will update automatically. No more manual form editing!



== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/dynamic-field-for-elementor-forms`.  
2. Activate the plugin from the **Plugins** menu in WordPress.  
3. Open Elementor and create a new form.  
4. Open a field and go to its **Advanced** tab.  
5. Choose the **Dynamic Source** and write the **Dynamic Key**. For options, set **Dynamic type** to Options and choose the source.  
6. Save and test your form.

== Screenshots ==

1. Add a Dynamic Field to Elementor form.  

== Changelog ==
= 2.0.5 =
* Security: Values from links, titles and files can no longer add scripts to radio buttons, checkboxes and textareas. Please update.
* Security: Only users who can manage the site can add the Option, Database and CSV sources to a form.
* Fixed: With the Elementor element cache on, one visitor could see the values of another visitor
* Fixed: A value of 0 in the link was ignored
* Fixed: Several default values for checkboxes, and default values with special characters such as "Fish & Chips"
* Fixed: Titles that contain the "|" character were cut into two parts
* Fixed: CSV files saved by Excel, empty cells, quotes and PHP 8.4 notices
* Fixed: Option and Shortcode had no key when they were used for options
* Fixed: Opening the editor deleted the CSS files of the whole site
* Added: Choose what the form sends for posts (Title, Slug, ID or a custom field) and for terms (Name, Slug or ID)
* Improved: The first line "Please choose|" of a dropdown stays above the dynamic options

= 2.0.4 =
* Improved: The values of a database column are cached

= 2.0.3 =  
- Added: Order by Title of post type

= 2.0.2 =  
- Fixed: Default value select

= 1.0.0 =  
* Initial release.