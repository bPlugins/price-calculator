<?php
/**
 * Plugin Name: Price Calculator Block – give customers instant price estimates
 * Description: Calculate price of products based on quantity
 * Version: 1.2.0
 * Author: bplugins
 * Author URI: https://bplugins.com
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: price-calculator
 * Requires at least: 6.5
 * Requires PHP: 7.4
 */

// ABS PATH
if ( !defined( 'ABSPATH' ) ) { exit; }

// Constant
define( 'PCLB_VERSION', '1.2.0' );
define( 'PCLB_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'PCLB_DIR_PATH', plugin_dir_path( __FILE__ ) );

require_once PCLB_DIR_PATH . 'includes/Options.php';

if( !class_exists( 'PCLBPlugin' ) ){
	/**
	 * Main plugin class for Price Calculator Block.
	 *
	 * @since 1.0.0
	 */
	class PCLBPlugin {
		/**
		 * The plugin's dashboard under Tools (?page=price-calculator): Welcome, Settings and Our Plugins.
		 */
		const PAGE = 'price-calculator';

		/**
		 * Constructor. Registers WordPress hooks.
		 *
		 * @since 1.0.0
		 */
		public function __construct(){
			add_action( 'init', [$this, 'onInit'] );
			add_action( 'enqueue_block_editor_assets', [$this, 'setTranslations'] );
			add_action( 'enqueue_block_editor_assets', [$this, 'enqueueBlockEditorAssets'] );
			add_action( 'admin_menu', [$this, 'adminMenu'] );
			add_action( 'admin_enqueue_scripts', [$this, 'adminEnqueueScripts'] );
			add_filter( 'default_title', [$this, 'defaultTitle'], 10, 2 );
			add_filter( 'default_content', [$this, 'defaultContent'], 10, 2 );

			add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), [$this, 'pluginActionLinks'] );
		}

		/**
		 * Registers the block type from the build directory.
		 *
		 * @since 1.0.0
		 * @return void
		 */
		public function onInit() {
			register_block_type( __DIR__ . '/build' );

			// Whether a font chosen in the Typography settings may load from Google Fonts: off until an administrator
			// turns on "Load Google Fonts" (Tools > Price Calculator). `var`, so a page with both scripts declares it once.
			$data = 'var pclbgooglefonts = ' . wp_json_encode( \PCLB\Options::googleFonts() ) . ';';
			wp_add_inline_script( 'pclb-price-calculator-editor-script', $data, 'before' );
			wp_add_inline_script( 'pclb-price-calculator-view-script', $data, 'before' );
		}

		/**
		 * Sets up script translations for editor and view scripts.
		 *
		 * @since 1.0.8
		 * @return void
		 */
		public function setTranslations() {
			wp_set_script_translations( 'pclb-price-calculator-editor-script', 'price-calculator', PCLB_DIR_PATH . 'languages' );
			wp_set_script_translations( 'pclb-price-calculator-view-script', 'price-calculator', PCLB_DIR_PATH . 'languages' );
		}

		/**
		 * Tells the Typography control where an administrator can turn Google Fonts on, while they are off.
		 *
		 * @since 1.2.0
		 * @return void
		 */
		public function enqueueBlockEditorAssets() {
			$fonts_url = ! \PCLB\Options::googleFonts() && current_user_can( 'manage_options' ) ? admin_url( 'tools.php?page=' . self::PAGE . '#/settings' ) : '';
			wp_add_inline_script( 'pclb-price-calculator-editor-script', 'var pclbgooglefontsurl = ' . wp_json_encode( $fonts_url ) . ';', 'before' );
		}

		/**
		 * The title of the page that the dashboard's Start Now button opens.
		 *
		 * @since 1.2.0
		 * @param string   $title Default title.
		 * @param \WP_Post $post  The new post.
		 * @return string
		 */
		public function defaultTitle( $title, $post ) {
			if ( 'page' === $post->post_type && isset( $_GET['pclb_title'], $_GET['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['nonce'] ) ), 'pclbCreatePage' ) ) {
				return sanitize_text_field( wp_unslash( $_GET['pclb_title'] ) );
			}

			return $title;
		}

		/**
		 * The content of the page that the dashboard's Start Now button opens: one Price Calculator block.
		 * The block comes from here, not from the URL, so the link cannot put other content in the page.
		 *
		 * @since 1.2.0
		 * @param string   $content Default content.
		 * @param \WP_Post $post    The new post.
		 * @return string
		 */
		public function defaultContent( $content, $post ) {
			if ( 'page' === $post->post_type && isset( $_GET['pclb_start'], $_GET['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['nonce'] ) ), 'pclbCreatePage' ) ) {
				return '<!-- wp:pclb/price-calculator /-->';
			}

			return $content;
		}

		/**
		 * Registers the plugin's page under Tools.
		 *
		 * @since 1.2.0
		 * @return void
		 */
		public function adminMenu() {
			add_submenu_page(
				'tools.php',
				__( 'Price Calculator', 'price-calculator' ),
				__( 'Price Calculator', 'price-calculator' ),
				'manage_options',
				self::PAGE,
				[ $this, 'renderDashboard' ]
			);
		}

		/**
		 * Enqueues the dashboard's script and style, on that page only.
		 *
		 * @since 1.2.0
		 * @param string $hook The current admin page hook suffix.
		 * @return void
		 */
		public function adminEnqueueScripts( $hook ) {
			// The prefix of the hook name depends on the parent menu and the site language
			$suffix = '_page_' . self::PAGE;
			if ( substr( $hook, -strlen( $suffix ) ) !== $suffix ) {
				return;
			}

			$asset_file = include PCLB_DIR_PATH . 'build/admin/dashboard.asset.php';

			wp_enqueue_style( 'pclb-admin-dashboard', PCLB_DIR_URL . 'build/admin/dashboard.css', [], PCLB_VERSION );
			wp_enqueue_script( 'pclb-admin-dashboard', PCLB_DIR_URL . 'build/admin/dashboard.js', array_merge( $asset_file['dependencies'], [ 'wp-util' ] ), PCLB_VERSION, true );
			wp_set_script_translations( 'pclb-admin-dashboard', 'price-calculator', PCLB_DIR_PATH . 'languages' );
		}

		/**
		 * Renders the dashboard container, with the page data, each saved setting and the nonce of its save.
		 *
		 * @since 1.2.0
		 * @return void
		 */
		public function renderDashboard() { ?>
			<div
				id='pclbDashboard'
				data-info='<?php echo esc_attr( wp_json_encode( [
					'version' => PCLB_VERSION,
					'adminUrl' => admin_url(),
					'currentUser' => [
						'name' => wp_get_current_user()->display_name,
					],
					'startUrl' => admin_url( 'post-new.php?post_type=page&pclb_start=1&pclb_title=' . rawurlencode( __( 'Price Calculator', 'price-calculator' ) ) . '&nonce=' . wp_create_nonce( 'pclbCreatePage' ) ),
					'deleteDataOnUninstall' => \PCLB\Options::deleteDataOnUninstall(),
					'uninstallNonce' => wp_create_nonce( 'pclbSaveUninstallOption' ),
					'googleFonts' => \PCLB\Options::googleFonts(),
					'googleFontsNonce' => wp_create_nonce( 'pclbSaveGoogleFonts' )
				] ) ); ?>'
			></div>
		<?php }

		/**
		 * Adds a Settings link to the plugin's row on the Plugins screen.
		 *
		 * @since 1.2.0
		 * @param array $links Existing plugin action links.
		 * @return array
		 */
		public function pluginActionLinks( $links ) {
			if ( current_user_can( 'manage_options' ) ) {
				$links['settings'] = sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'tools.php?page=' . self::PAGE . '#/settings' ) ), esc_html__( 'Settings', 'price-calculator' ) );
			}

			return $links;
		}
	}
	new PCLBPlugin();
}
