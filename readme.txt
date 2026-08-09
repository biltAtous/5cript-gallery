=== Gallery 5cript ===
 
Contributors: biltatous 
Tags: image, gallery, modal, dialog, popup
Requires at least: 6.6
Tested up to: 7.0.3
Stable tag: 2.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A WordPress plugin that uses the modern and accessible dialog HTML element to display images and videos.

== Description ==

Welcome to Gallery 5cript—the WordPress gallery plugin built from scratch in 2024, designed for the websites of today! 🚀<br>  
<br>  
✨ 1. Modern Dialog: Built-in dialog element for seamless interactions, accessibility, and SEO optimization.<br>  
📸 2. Optimized Images: Uses the picture element with custom WordPress sizes, delivering the right image for every device.<br>  
🎨 3. Cutting-edge Front-End: Developed with TailwindCSS and TypeScript for reliable, modern and responsive interface.<br>  
🎥 4. Video & Captions: Supports video galleries and captions, adding more depth to your content.<br>  
🧹 5. Clean Database: Uses custom database tables, keeping your posts and meta tables clutter-free.<br>  
🔗 6. API: Manage galleries programmatically with RESTful endpoints.<br>  
<br>  
Gallery 5cript—Built for the modern web! ✨ Download for free!<br>  
<br>

LIVE DEMO: [Link Text](https://gallery.5cript.com/)

== API Endpoints ==

Gallery 5cript exposes the following API endpoints to manage galleries programmatically:

1. **List all galleries**
   - **Endpoint**: `/5cript-gallery/v1/galleries`
   - **Method**: GET
   - **Description**: Retrieves all gallery IDs.

2. **Get a specific gallery**
   - **Endpoint**: `/5cript-gallery/v1/gallery/{id}`
   - **Method**: GET
   - **Description**: Retrieves details of a gallery by its ID.
   - **Parameters**:
     - `id` (integer): The ID of the gallery.

3. **Get all images in a gallery**
   - **Endpoint**: `/5cript-gallery/v1/gallery/{id}/images`
   - **Method**: GET
   - **Description**: Retrieves all images for a specific gallery by ID.
   - **Parameters**:
     - `id` (integer): The ID of the gallery.

To enable or disable the API, visit the plugin settings in the WordPress admin area. By default, the API is enabled.

== Why Dialog ==

The dialog element was introduced in 2014 and has had full cross-browser support since 2022. While there are many plugins that offer similar functionality, none (to my knowledge at the time of writing) utilize the dialog element. This is likely due to concerns about backward compatibility, which could pose issues for the end users of those plugins.

But why use dialog, you ask?

    - It's automatically centered.
    - It appears on top of everything else using the 'top-layer', not just z-index.
    - It auto-focuses, providing better accessibility for users.
    - It comes with an out-of-the-box Esc key function to close the modal.
    - We've enhanced the dialog with additional accessibility features, including ARIA labels and best practices.

== More perks ==

    - We're using the picture element with various WordPress image sizes, allowing the browser to choose the most appropriate one to download.
    - All front-end JavaScript is strongly typed with TypeScript.
    - It supports YouTube videos.
    - Captions are supported as well.
    - You can add your own custom CSS.
    - It has its own database tables, so it doesn't add extra load to the already heavily used post and meta tables. This also ensures that you can delete it without leaving any residue.
    - New: API


    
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

== Demo ==
You can find a demo here: [Link Text](https://gallery.5cript.com/)

== 3rd Party Services ==
This plugin rely on youtube embed functionality to serve videos. That is only if you choose to display videos in your galleries.
A link to that service: https://www.youtube.com/
Policy about embed videos: https://support.google.com/youtube/search?q=policy+embed+video&oq=policy+embde+video&spell=1#zippy=%2Care-you-allowed-to-embed-youtube-videos
Generic terms and conditions of Youtube: https://www.youtube.com/static?template=terms
Even though the youtube-nocookie.com is used, aka "Enable privacy-enhanced mode", it is necessary that websites that making use of this plugin to require users to accept cookies that allow for third-party use.


== Changelog ==

= 2.1.0 =
* Fixed a Safari-specific dialog rendering issue that could cause the gallery lightbox to appear as a horizontal strip.
* Added Safari-specific lightbox sizing for improved cross-browser compatibility.

= 2.0.1 = 
* Tested with wp version 7.0.3
* Tested with PHP 8.4

= 2.0.0 = 
* Refactored completely the templates to respect DRY principles.
* Lazy Loading
* Massively improved CSS in the front end
* Added optional hoverover for images with captions
* Duplicate gallery feature to facilitate i18ns
* Edit title is now necessary

= 1.3.0 = 
* Added plugin settings to disable front end scripts and styles. By default it's disabled.

= 1.2.0 = 
* Added API endpoints to facilitate gallery management for decoupled applications. Available through plugin settings.

= 1.1.0 = 
* Updated hooks to avoid errors in wp version 6.7.1 .

= 1.0.3 = 
* UI bug, horizontal scrollbar in dialog that should not be there. Displays image if there is not an image alt.

= 1.0.1 =
* Minor lightbox CSS changes. Centered the image better in picture element.

= 1.0.0 =
* Plugin released.