import { __ } from '@wordpress/i18n';

const slug = 'price-calculator';

// What PHP passes to the Settings page (PCLBPlugin::renderDashboard): the saved values and the nonces of their AJAX saves
export const dashboardInfo = (info) => {
	const { version, deleteDataOnUninstall = false, uninstallNonce = '', googleFonts = false, googleFontsNonce = '' } = info;

	return {
		name: __('Price Calculator', 'price-calculator'),
		slug,
		version,
		deleteDataOnUninstall,
		uninstallNonce,
		googleFonts,
		googleFontsNonce
	}
}

export const settingsInfo = {
	ajaxAction: 'pclbSaveUninstallOption',
	cleanupItems: [
		__('Plugin settings, including Load Google Fonts', 'price-calculator')
	]
}
