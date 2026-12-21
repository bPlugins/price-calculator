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

	/**
	 * The dashboard's Start Now link opens a new page holding one Price Calculator block, only with a valid nonce,
	 * and the block markup comes from the plugin, never from the URL.
	 */
	public function test_start_now_page_needs_nonce_and_takes_no_content_from_url() {
		$page = self::factory()->post->create_and_get( [ 'post_type' => 'page' ] );
		$post = self::factory()->post->create_and_get( [ 'post_type' => 'post' ] );

		$_GET = [
			'pclb_start' => '1',
			'pclb_title' => 'Prices <b>now</b>',
			'content'    => '<script>alert(1)</script>',
			'nonce'      => 'not-a-nonce',
		];
		$this->assertSame( 'Original', apply_filters( 'default_title', 'Original', $page ) );
		$this->assertSame( '', apply_filters( 'default_content', '', $page ) );

		$_GET['nonce'] = wp_create_nonce( 'pclbCreatePage' );
		$this->assertSame( 'Prices now', apply_filters( 'default_title', 'Original', $page ) );
		$this->assertSame( '<!-- wp:pclb/price-calculator /-->', apply_filters( 'default_content', '', $page ) );
		$this->assertSame( 'Original', apply_filters( 'default_title', 'Original', $post ), 'Pages only' );
		$this->assertSame( '', apply_filters( 'default_content', '', $post ), 'Pages only' );

		$_GET = [];
	}

	/**
	 * The dashboard sits under Tools for administrators only, and its container carries the page data and the settings' nonces.
	 */
	public function test_dashboard_menu_and_data() {
		global $submenu;
		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		$plugin = ( new ReflectionClass( PCLBPlugin::class ) )->newInstanceWithoutConstructor();

		wp_set_current_user( self::factory()->user->create( [ 'role' => 'editor' ] ) );
		$submenu = [];
		$plugin->adminMenu();
		$this->assertEmpty( $submenu['tools.php'] ?? [], 'An editor gets no menu item' );

		wp_set_current_user( self::factory()->user->create( [ 'role' => 'administrator', 'display_name' => 'Ada Admin' ] ) );
		$submenu = [];
		$plugin->adminMenu();
		$this->assertSame( 'price-calculator', $submenu['tools.php'][0][2] ?? null );

		ob_start();
		$plugin->renderDashboard();
		$html = ob_get_clean();
		$this->assertSame( 1, preg_match( "/data-info='([^']*)'/", $html, $m ) );
		$info = json_decode( html_entity_decode( $m[1], ENT_QUOTES ), true );

		$this->assertSame( PCLB_VERSION, $info['version'] );
		$this->assertSame( admin_url(), $info['adminUrl'] );
		$this->assertSame( 'Ada Admin', $info['currentUser']['name'] );
		$this->assertFalse( $info['googleFonts'] );
		$this->assertFalse( $info['deleteDataOnUninstall'] );
		$this->assertSame( 1, wp_verify_nonce( $info['googleFontsNonce'], 'pclbSaveGoogleFonts' ) );
		$this->assertSame( 1, wp_verify_nonce( $info['uninstallNonce'], 'pclbSaveUninstallOption' ) );

		parse_str( (string) wp_parse_url( $info['startUrl'], PHP_URL_QUERY ), $query );
		$this->assertSame( 'page', $query['post_type'] );
		$this->assertSame( 1, wp_verify_nonce( $query['nonce'], 'pclbCreatePage' ) );
		$this->assertArrayNotHasKey( 'content', $query, 'The block markup is not in the URL' );
	}
}
