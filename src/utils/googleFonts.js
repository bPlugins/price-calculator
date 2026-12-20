// Whether a font chosen in the Typography settings may load from Google Fonts, set by PHP (PCLBPlugin::onInit) from
// "Load Google Fonts" on the Settings page; off by default. settingsUrl (editor only, administrators only) is where to turn it on.
export const getGoogleFonts = () => ({
	enabled: 'undefined' !== typeof pclbgooglefonts && true === pclbgooglefonts,
	settingsUrl: 'undefined' !== typeof pclbgooglefontsurl && 'string' === typeof pclbgooglefontsurl ? pclbgooglefontsurl : ''
});
