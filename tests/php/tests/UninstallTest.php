<?php
/**
 * uninstall.php deletes the plugin's data only when "Delete data on uninstall" is on.
 *
 * @package PCLB
 */

use PCLB\Options;

/**
 * Runs uninstall.php the way WordPress does.
 */
class UninstallTest extends WP_UnitTestCase {

	/**
	 * Runs uninstall.php.
	 */
	private function uninstall() {
		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'price-calculator/plugin.php' );
		}
		include PCLB_DIR_PATH . 'uninstall.php';
	}

	/**
	 * Off (the default): everything stays.
	 */
	public function test_keeps_data_by_default() {
		Options::updateOptions( [ 'googleFonts' => true ] );

		$this->uninstall();

		$this->assertIsArray( get_option( Options::OPTION ) );
		$this->assertTrue( Options::googleFonts() );
	}

	/**
	 * On: pclbOptions is deleted, and posts with the block stay.
	 */
	public function test_deletes_options_when_on() {
		Options::updateOptions( [ 'deleteDataOnUninstall' => true ] );
		$post = self::factory()->post->create( [ 'post_content' => '<!-- wp:pclb/price-calculator /-->' ] );

		$this->uninstall();

		$this->assertFalse( get_option( Options::OPTION ) );
		$this->assertSame( '<!-- wp:pclb/price-calculator /-->', get_post( $post )->post_content );
	}
}
