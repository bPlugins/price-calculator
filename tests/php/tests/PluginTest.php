<?php
/**
 * Plugin bootstrap: constants, versions and the hooks the main file adds.
 *
 * @package PCLB
 */

/**
 * Loads the plugin the way WordPress does and checks what it sets up.
 */
class PluginTest extends WP_UnitTestCase {

	/**
	 * Reads the Version: header of plugin.php.
	 *
	 * @return string
	 */
	private function headerVersion() {
		return get_file_data( PCLB_DIR_PATH . 'plugin.php', [ 'Version' => 'Version' ] )['Version'];
	}

	/**
	 * The constants and files every other part relies on.
	 */
	public function test_constants_and_files() {
		$this->assertTrue( defined( 'PCLB_VERSION' ) );
		$this->assertTrue( defined( 'PCLB_DIR_URL' ) );
		$this->assertTrue( defined( 'PCLB_DIR_PATH' ) );
		$this->assertStringEndsWith( '/', PCLB_DIR_PATH );

		foreach ( [ 'plugin.php', 'index.php', 'readme.txt', 'build/block.json', 'build/render.php', 'build/index.js', 'build/view.js' ] as $file ) {
			$this->assertFileExists( PCLB_DIR_PATH . $file, "$file ships" );
		}
		$this->assertTrue( class_exists( 'PCLBPlugin' ) );
	}

	/**
	 * WordPress.org reads the readme, the plugin list reads the header: they must agree.
	 */
	public function test_version_header_matches_readme_stable_tag() {
		$readme = file_get_contents( PCLB_DIR_PATH . 'readme.txt' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		$this->assertMatchesRegularExpression( '/^\d+\.\d+\.\d+$/', $this->headerVersion() );
		$this->assertSame( 1, preg_match( '/^Stable tag:\s*(\S+)/mi', $readme, $m ) );
		$this->assertSame( $m[1], $this->headerVersion() );
	}

	/**
	 * The version constant is the header version, also with WP_DEBUG (asset versions are never time()).
	 */
	public function test_version_constant_matches_header() {
		$main = file_get_contents( PCLB_DIR_PATH . 'plugin.php' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		$this->assertSame( 1, preg_match( "/define\(\s*'PCLB_VERSION'[^;]*'(\d+\.\d+\.\d+)'\s*\)/", $main, $m ), 'PCLB_VERSION names a version' );
		$this->assertSame( $this->headerVersion(), $m[1] );
		$this->assertSame( $this->headerVersion(), PCLB_VERSION );
		$this->assertStringNotContainsString( 'time()', $main );
	}

	/**
	 * block.json's version is the ?ver= of the block's scripts and styles, so it moves with the plugin.
	 */
	public function test_block_json_version_matches_header() {
		$block = json_decode( file_get_contents( PCLB_DIR_PATH . 'build/block.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		$this->assertSame( $this->headerVersion(), $block['version'] );
	}

	/**
	 * The block registers on init, and its scripts get the plugin's translations in the editor.
	 */
	public function test_hooks_and_script_translations() {
		$this->assertNotFalse( has_action( 'init' ) );
		$plugin = null;
		foreach ( $GLOBALS['wp_filter']['enqueue_block_editor_assets']->callbacks as $callbacks ) {
			foreach ( $callbacks as $callback ) {
				if ( is_array( $callback['function'] ) && $callback['function'][0] instanceof PCLBPlugin ) {
					$plugin = $callback['function'][0];
				}
			}
		}
		$this->assertInstanceOf( PCLBPlugin::class, $plugin, 'setTranslations is hooked to enqueue_block_editor_assets' );

		$plugin->setTranslations();
		foreach ( [ 'pclb-price-calculator-editor-script', 'pclb-price-calculator-view-script' ] as $handle ) {
			$this->assertArrayHasKey( $handle, wp_scripts()->registered, "$handle is registered by block.json" );
			$this->assertSame( 'price-calculator', wp_scripts()->registered[ $handle ]->textdomain, $handle );
		}
	}
}
