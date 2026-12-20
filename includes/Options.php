<?php
namespace PCLB;

if ( !defined( 'ABSPATH' ) ) { exit; }

/**
 * Options class
 * Everything the plugin stores lives in one option, pclbOptions, and is read and written here.
 *
 * @package PCLB
 */
class Options {
	/**
	 * The option that holds all the plugin's settings.
	 */
	const OPTION = 'pclbOptions';

	/**
	 * Options of earlier versions, moved into pclbOptions once and then deleted. Versions up to 1.1.1
	 * stored nothing, so there is nothing to move yet; a renamed or retired option goes here.
	 */
	const LEGACY_OPTIONS = [];

	/**
	 * Constructor.
	 * Registers options-related hooks.
	 */
	public function __construct() {
		add_action( 'wp_ajax_pclbSaveUninstallOption', [ $this, 'saveUninstallOption' ] );
		add_action( 'wp_ajax_pclbSaveGoogleFonts', [ $this, 'saveGoogleFonts' ] );
	}

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return [
			'deleteDataOnUninstall'	=> false,
			// Whether a font chosen in a calculator's Typography settings loads from Google Fonts. Off until an administrator turns it on.
			'googleFonts'			=> false,
		];
	}

	/**
	 * Retrieves all plugin options, merged with defaults.
	 *
	 * @return array The plugin options.
	 */
	public static function getOptions() {
		$options = get_option( self::OPTION, false );

		if ( false === $options ) {
			$options = self::migrate();
		}

		return wp_parse_args( is_array( $options ) ? $options : [], self::defaults() );
	}

	/**
	 * Updates plugin options. Only the keys of defaults() are kept.
	 *
	 * @param array $new_options The options to update.
	 * @return bool True on success, false on failure.
	 */
	public static function updateOptions( $new_options ) {
		$options = self::getOptions();
		$updated_options = array_intersect_key( array_merge( $options, (array) $new_options ), self::defaults() );
		return update_option( self::OPTION, $updated_options );
	}

	/**
	 * Moves the options of earlier versions into pclbOptions and deletes them. It runs once: it always saves
	 * pclbOptions, also when there was nothing to move.
	 *
	 * @return array The saved options.
	 */
	private static function migrate() {
		$options = self::defaults();

		update_option( self::OPTION, $options );

		foreach ( self::LEGACY_OPTIONS as $name ) {
			delete_option( $name );
		}

		return $options;
	}

	/**
	 * Saves the "delete data on uninstall" option via AJAX.
	 *
	 * @return void
	 */
	public function saveUninstallOption() {
		check_ajax_referer( 'pclbSaveUninstallOption', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'price-calculator' ), 403 );
		}

		$enabled = isset( $_POST['enabled'] ) && 'true' === sanitize_text_field( wp_unslash( $_POST['enabled'] ) );

		self::updateOptions( [ 'deleteDataOnUninstall' => $enabled ] );

		wp_send_json_success( [
			'enabled' => $enabled,
			'message' => $enabled
				? __( 'All plugin data will be deleted when uninstalled.', 'price-calculator' )
				: __( 'Plugin data will be preserved when uninstalled.', 'price-calculator' )
		] );
	}

	/**
	 * Whether data is deleted when the plugin is uninstalled ("Delete data on uninstall" on the Settings page).
	 *
	 * @return bool
	 */
	public static function deleteDataOnUninstall() {
		return (bool) self::getOptions()['deleteDataOnUninstall'];
	}

	/**
	 * Whether an administrator allowed fonts to load from Google Fonts ("Load Google Fonts" on the Settings page).
	 *
	 * @return bool
	 */
	public static function googleFonts() {
		return (bool) self::getOptions()['googleFonts'];
	}

	/**
	 * Saves the "Load Google Fonts" option via AJAX.
	 *
	 * @return void
	 */
	public function saveGoogleFonts() {
		check_ajax_referer( 'pclbSaveGoogleFonts', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'price-calculator' ), 403 );
		}

		$enabled = isset( $_POST['enabled'] ) && 'true' === sanitize_text_field( wp_unslash( $_POST['enabled'] ) );

		self::updateOptions( [ 'googleFonts' => $enabled ] );

		wp_send_json_success( [
			'enabled' => $enabled,
			'message' => $enabled
				? __( 'Google Fonts are on. Fonts chosen in the calculators now load from Google.', 'price-calculator' )
				: __( 'Google Fonts are off. Nothing is loaded from Google.', 'price-calculator' )
		] );
	}
}
new Options();
