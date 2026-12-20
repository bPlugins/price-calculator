=== Price Calculator Block – Give customers instant price estimates ===
Contributors: bplugins, abuhayat, charlescormier
Donate link: https://www.buymeacoffee.com/abuhayat
Tags: block, price calculator, price calculate, quantity calculator, Gutenberg block
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 1.2.0
Requires PHP: 7.4
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Create and display pricing calculator sliders on your website.

== Description ==

Create and display pricing calculator sliders on your website. It supports all the options related to any price calculator.
You can create different pricing rules on different quantities, e.g. if you sell 1 unit with a price of 10 then you probably offer a discount when a customer buys 5 pice, so you can create a pricing rule on the basis of the quantity.


**[Demos](https://bblockswp.com/demo/price-calculator/)**


= Features =
- **Fully Customizable**: All the options you need to arrange the showcase to your liking are available here.


= How to use =
- First, install the Price Calculator block plugin
- Add the Price Calculator block from the block category called "Widgets" in the Gutenberg editor.
- You can change block settings from the right-side settings sidebar.
- Optional: in **Tools > Price Calculator**, turn on **Load Google Fonts** if you want the fonts chosen in the Typography settings to load from Google Fonts (off by default), or turn on **Delete data on uninstall**.
- Enjoy!

* For installation help click on Installation Tab


= Feedback =
- Did you like this plugin? Dislike it? Do you have a feature request? [Please share your feedback with us](mailto:support@bplugins.com 'Send feedback')


### Check out the Parent Plugin of this plugin-

[**B Blocks**](https://bblockswp.com) – A blocks collection and page building tool for Gutenberg.


### Check out our other WordPress Plugins-

[**Html5 Video Player**](https://bplugins.com/products/html5-video-player/) – Display videos as single and playlist in multiple skins.

[**PDF Poster**](https://bplugins.com/products/pdf-poster/) – Display/Embed PDF files with different styles.

[**Html5 Audio Player**](https://bplugins.com/products/html5-audio-player/) – Listen audios with awesome visuals.

[**StreamCast**](https://bplugins.com/products/streamcast-radio-player/) – Customizable radio player with different skins.

[**3D Viewer**](https://bplugins.com/products/3d-viewer/) – Embed 3D models and 3D products with interaction.

[**Advanced Post Block**](https://bplugins.com/products/advanced-post-block/) – Show posts and custom posts in different layouts.


== Installation ==

= From Gutenberg Editor: =
1. Go to the WordPress Block/Gutenberg Editor
2. Search For **Price Calculator**
3. Click on the **Price Calculator** to add the block

= Download & Upload: =
1. Download the **Price Calculator** block plugin (*.zip file*)
2. In your admin area, go to the Plugins menu and click on **Add New**
3. Click on **Upload Plugin** and choose the **`price-calculator.zip`** file and click on **Install Now**
4. Activate the plugin and Enjoy!

= Manually: =
1. Download and upload the **Price Calculator** block plugin to the **`/wp-content/plugins/`** directory
2. Activate the plugin through the Plugins menu in WordPress


== Frequently Asked Questions ==

= Is Price Calculator block free? =

Yes, the Price Calculator block is a free Gutenberg block plugin.

= Does it work with any WordPress theme? =

Yes, it will work with any standard WordPress theme.

= Can I change block settings? =

Yes, you can change block settings from the Gutenberg block editor's right sidebar.

= How many times can I reuse a block? =

You can use unlimited times as you want.

= Where can I get support? =

You can post your questions on the [support forum here](https://wordpress.org/support/plugin/price-calculator/)


== Screenshots ==

1. Default
2. Customize Range
3. Customize
4. Settings


== Changelog ==

= 1.2.0 - 21 Dec 26 =
* **New:** Settings page (Tools > Price Calculator) with Load Google Fonts and Delete data on uninstall.
* **Privacy:** Google Fonts are off by default and load only after an administrator turns them on.
* **Security:** Colour, width, alignment and shadow values are checked before they reach the block's CSS.
* **Fix:** Scripts and styles are versioned with the plugin version instead of a timestamp.
* **Performance:** Smaller editor script; unused code-editor and Pro-label code is no longer bundled.
* **Readme:** New External services and Source Code sections, and the bundled libraries listed.

= 1.1.1 - 14 Jun 26 =
* **Update:** Block API Version 3

= 1.1.0 =
* **Fix:** render issue

= 1.0.9 =
* Reduce assets loads

= 1.0.8 =
* Add translate feature

= 1.0.7 =
* Fix Width

= 1.0.6 =
* Fix HTML Render

= 1.0.5 =
* Reduce PHP Code
* Performance Improvement

= 1.0.4 =
* Reduce PHP Code.

= 1.0.3 =
* Add option for currency.

= 1.0.2 =
* Performance upgrade.

= 1.0.1 =
* Fix Range Style.

= 1.0.0 =
* Initial Release.


== Source Code ==

The JavaScript and CSS in the `build` folder are compiled. Their human-readable source (the `src` folder) and the build tools (`package.json`, `webpack.config.js` and `babel.config.js`) are public on GitHub:

* **Plugin source code:** [https://github.com/bPlugins/price-calculator](https://github.com/bPlugins/price-calculator)
* **Source of each release:** every release from 1.2.0 on has a [tag](https://github.com/bPlugins/price-calculator/tags) named after its version number. The tag that matches the Stable tag above holds the exact source of this version.
* **Shared components that `src` imports:** [github.com/bPlugins/bpl-tools](https://github.com/bPlugins/bpl-tools), version [3.1.1](https://github.com/bPlugins/bpl-tools/tree/v3.1.1)

To build it yourself, with Node.js 20.19 or later:

1. Download or clone both repositories above, at the tag of this version for the plugin and the named version for `bpl-tools`, and put the `price-calculator` and `bpl-tools` folders side by side in the same parent folder.
2. In `bpl-tools`, run `npm install --legacy-peer-deps`.
3. In `price-calculator`, run `npm install`, then `npm run build`.
4. The compiled files are written to `build`.

You can also report bugs and contribute on GitHub.


== External services ==

This plugin can connect to the service below. It is contacted only after the action described for it, and nothing is contacted when the plugin is simply installed and active.

= Google Fonts (fonts.googleapis.com and fonts.gstatic.com) =
Off by default. Fonts load from Google only after an administrator turns on **Load Google Fonts** on the plugin's Settings page (Tools > Price Calculator), and only for a price calculator that has a font family chosen in its Typography settings. While it is off, nothing is requested from Google and a chosen font shows only if your theme or the visitor's device has it.

* **When:** Only while Load Google Fonts is on, when a page that shows such a calculator is opened, in the editor and on your site.
* **Data sent:** The browser of the person viewing the page requests the font from Google, which receives the font name, their IP address, and their browser details.
* **Terms of service:** https://developers.google.com/fonts/terms
* **Privacy policy:** https://policies.google.com/privacy

The links in the block's Help panel (documentation, support, reviews and other plugins) and in this readme open only when clicked.


== Third-Party Libraries ==

This plugin bundles the following third-party JavaScript libraries.

= Libraries bundled into the build =
These are compiled into the JavaScript in `build/`. Their readable source is in `node_modules` after the build steps under Source Code.

* **Immer 11.2.14:** Updates the price rules in the block settings, compiled into `build/index.js`. MIT. https://github.com/immerjs/immer
* **dnd kit (core 6.3.1, sortable 10.0.0, modifiers 9.0.0, utilities 3.2.2):** Drag-and-drop sorting of the price rules in the editor. MIT. https://github.com/clauderic/dnd-kit

= bpl-tools =
* Source / GitHub: https://github.com/bPlugins/bpl-tools
* License: GPL-2.0-or-later – https://www.gnu.org/licenses/gpl-2.0.html
* Purpose: Shared library of the block editor controls and the Settings page. In this plugin it makes no requests of its own; Google Fonts is listed under External services.
