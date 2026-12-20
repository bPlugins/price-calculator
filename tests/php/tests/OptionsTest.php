<?php
/**
 * pclbOptions: the one option the plugin stores.
 *
 * @package PCLB
 */

use PCLB\Options;

/**
 * Options are read and written through \PCLB\Options.
 */
class OptionsTest extends WP_UnitTestCase {

	/**
	 * Starts every test with nothing stored.
	 */
	public function set_up() {
		parent::set_up();
		delete_option( Options::OPTION );
	}

	/**
	 * A new site gets the defaults: nothing deleted on uninstall, no Google Fonts, and the option is saved once.
	 */
	public function test_defaults() {
		$options = Options::getOptions();

		$this->assertSame( [ 'deleteDataOnUninstall' => false, 'googleFonts' => false ], $options );
		$this->assertSame( $options, get_option( Options::OPTION ), 'The one-time move saves pclbOptions' );
		$this->assertFalse( Options::googleFonts() );
		$this->assertFalse( Options::deleteDataOnUninstall() );
	}

	/**
	 * updateOptions() changes the keys it is given, keeps the rest, and stores no unknown key.
	 */
	public function test_update_merges_known_keys() {
		Options::updateOptions( [ 'googleFonts' => true ] );
		Options::updateOptions( [ 'deleteDataOnUninstall' => true, 'other' => 'x' ] );

		$this->assertTrue( Options::googleFonts() );
		$this->assertTrue( Options::deleteDataOnUninstall() );
		$this->assertArrayNotHasKey( 'other', get_option( Options::OPTION ) );
	}

	/**
	 * The editor and view scripts get the Google Fonts flag, false until an administrator turns it on.
	 */
	public function test_google_fonts_flag_reaches_the_scripts() {
		foreach ( [ false, true ] as $on ) {
			Options::updateOptions( [ 'googleFonts' => $on ] );
			foreach ( [ 'pclb-price-calculator-editor-script', 'pclb-price-calculator-view-script' ] as $handle ) {
				wp_scripts()->registered[ $handle ]->extra['before'] = [];
			}
			// Registers the block again, as on init, without adding the plugin's hooks a second time
			unregister_block_type( 'pclb/price-calculator' );
			( new ReflectionClass( PCLBPlugin::class ) )->newInstanceWithoutConstructor()->onInit();

			foreach ( [ 'pclb-price-calculator-editor-script', 'pclb-price-calculator-view-script' ] as $handle ) {
				$before = implode( "\n", array_filter( (array) wp_scripts()->get_data( $handle, 'before' ) ) );
				$this->assertStringContainsString( 'var pclbgooglefonts = ' . ( $on ? 'true' : 'false' ) . ';', $before, $handle );
			}
		}
	}
}
