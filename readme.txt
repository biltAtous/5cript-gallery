=== Gallery 5cript ===
 
Contributors: biltatous 
Tags: image gallery, video gallery, image, video, modal, dialog
Requires at least: 6.5
Tested up to: 6.2
Stable tag: 1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
 
A WordPress plugin that uses the modern and accessible dialog HTML element to display images and videos.
 
== Description ==
 
Dialog element was introduced in 2014 and it's fully cross browser support since two years (since 2022).
There are many plugins that offer similar functionality but none (at the time of writing) as far as I am aware of, is using dialog.
That is probably due to backward compatibility issues that might cause to the end users of those plugins.
But why dialog you say? 
- It's automatically centered.
- Gets on top of everything with 'top-layer' not z-index anymore.
- It's autofocused which provides better accessibility to people with needs.
- Out of the box Esc keystroke to close the modal.
- Additionally we enriched the dialog with more accssibility aria labels and best practises.
- We are using the picture element with the different wordpress image sizes to let the browser decide what's best to download.
- All the front end JS is strongly typed with TypeScript.
- It supports youtube videos.
- Captions as well.
- Add your custom CSS.
 
== Installation ==
 
1. Upload the plugin folder to your /wp-content/plugins/ folder.
1. Go to the **Plugins** page and activate the plugin.
 
== Frequently Asked Questions ==
 
= How do I use this plugin? =
 
Add a new gallery, then add images to your gallery. You can reorder, add caption, add youtube video or delete them.
Then you obtain the gallery shortcode and simply paste it in the page you would like your gallery to appear.
 
= How to uninstall the plugin? =
If you want to disable and keep the data: Simply deactivate and delete the plugin. 
If you want to delete everything including the data, go to settings and click on delete data. Then proceed to deactivate and delete the plugin. Warning: you won't be able to retrieve any of your galleries after that.

== Screenshots ==
1. Description of the first screenshot.
1. Description of the second screenshot. 
 
== Changelog ==
= 1.0 =
* Plugin released.