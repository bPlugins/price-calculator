import { __ } from '@wordpress/i18n';

import { gutenbergTabIcon } from './icons';

// Bundled with the plugin, so the dashboard loads no image from another server
import logo from '../images/icon.png';
import thumbnail from '../images/thumbnail.jpg';

const slug = 'price-calculator';

// What PHP passes to the dashboard (PCLBPlugin::renderDashboard): page data, the saved settings and the nonces of their AJAX saves
export const dashboardInfo = (info) => {
	const { version, adminUrl = '', startUrl = '', currentUser = null, deleteDataOnUninstall = false, uninstallNonce = '', googleFonts = false, googleFontsNonce = '' } = info;

	return {
		name: __('Price Calculator', 'price-calculator'),
		description: __('Let customers slide to a quantity and see their price instantly, including your bulk discounts, right on the page.', 'price-calculator'),
		slug,
		version,
		adminUrl,
		currentUser,
		// Settings page: the saved values and the nonces of their AJAX saves
		deleteDataOnUninstall,
		uninstallNonce,
		googleFonts,
		googleFontsNonce,
		displayOurPlugins: true,
		media: {
			logo,
			thumbnail,
			video: ''
		},
		pages: {
			org: `https://wordpress.org/plugins/${slug}/`,
			landing: 'https://bblockswp.com/demo/price-calculator/',
			docs: 'https://bblockswp.com/docs/price-calculator-block'
		},
		startButton: {
			label: __('Start Now', 'price-calculator'),
			url: startUrl
		}
	}
}

export const welcomeInfo = (adminUrl) => ({
	keywords: [__('Quantity Pricing', 'price-calculator'), __('Bulk Discounts', 'price-calculator'), __('Slider', 'price-calculator'), __('Currency', 'price-calculator')],
	keywordsLabel: __('Features', 'price-calculator'),
	gettingStarted: {
		tabs: [
			{
				key: 'gutenberg',
				label: 'Gutenberg',
				icon: gutenbergTabIcon,
				steps: [
					{
						num: 1,
						title: __('Add the Price Calculator Block', 'price-calculator'),
						body: __('Open the block editor on any page or post. Click the <strong>+</strong> icon in the top-left corner or type <strong>/Price Calculator</strong> to find and insert the block.', 'price-calculator'),
						link: { url: `${adminUrl}post-new.php?post_type=page`, label: __('Open Editor', 'price-calculator') }
					},
					{
						num: 2,
						title: __('Set Your Pricing Rules', 'price-calculator'),
						body: __('Select the block to open its settings in the sidebar. Set the <strong>maximum quantity</strong>, the <strong>unit price</strong> and the <strong>currency</strong>, then add a price rule for each quantity range to offer bulk discounts.', 'price-calculator')
					},
					{
						num: 3,
						title: __('Style It & Publish', 'price-calculator'),
						body: __('Use the Style tab to adjust colors, typography, the slider and the box. Publish, and visitors see their price update as they slide.', 'price-calculator')
					}
				]
			}
		]
	},
	// The same entries as the readme's changelog
	changelogs: [
		{
			version: '1.2.0 - 21 Dec 2026',
			type: 'security',
			list: [
				'<strong>New:</strong> Dashboard under Tools > Price Calculator with Welcome, Settings (Load Google Fonts and Delete data on uninstall) and Our Plugins.',
				'<strong>Privacy:</strong> Google Fonts are off by default and load only after an administrator turns them on.',
				'<strong>Security:</strong> Colour, width, alignment and shadow values are checked before they reach the block\'s CSS.',
				'<strong>Fix:</strong> Scripts and styles are versioned with the plugin version instead of a timestamp.',
				'<strong>Performance:</strong> Smaller editor script; unused code-editor and Pro-label code is no longer bundled.',
				'<strong>Fix:</strong> The block\'s stylesheet no longer changes the Dashicons font elsewhere on the page.',
				'<strong>Readme:</strong> Refreshed description, new External services and Source Code sections, and the bundled libraries listed.'
			]
		},
		{
			version: '1.1.1 - 14 Jun 2026',
			type: 'update',
			list: [
				'<strong>Update:</strong> Block API Version 3'
			]
		},
		{
			version: '1.1.0',
			type: 'fix',
			list: [
				'<strong>Fix:</strong> render issue'
			]
		},
		{
			version: '1.0.9',
			type: 'update',
			list: [
				'Reduce assets loads'
			]
		},
		{
			version: '1.0.8',
			type: 'new',
			list: [
				'Add translate feature'
			]
		},
		{
			version: '1.0.7',
			type: 'fix',
			list: [
				'Fix Width'
			]
		},
		{
			version: '1.0.6',
			type: 'fix',
			list: [
				'Fix HTML Render'
			]
		}
	],
	changelogsLimit: 5
})

export const settingsInfo = {
	ajaxAction: 'pclbSaveUninstallOption',
	cleanupItems: [
		__('Plugin settings, including Load Google Fonts', 'price-calculator')
	]
}
