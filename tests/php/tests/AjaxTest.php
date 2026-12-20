<?php
/**
 * The admin-ajax saves of the Settings page: each checks a nonce and manage_options before it changes anything.
 *
 * @package PCLB
 */

use PCLB\Options;

/**
 * Settings answer administrators only.
 */
class AjaxTest extends WP_Ajax_UnitTestCase {

	/**
	 * Starts with nothing stored.
	 */
	public function set_up() {
		parent::set_up();

		remove_action( 'admin_init', '_maybe_update_core' );
		remove_action( 'admin_init', '_maybe_update_plugins' );
		remove_action( 'admin_init', '_maybe_update_themes' );

		delete_option( Options::OPTION );
	}

	/**
	 * Sends one admin-ajax request as the given role.
	 *
	 * @param string $role   User role.
	 * @param string $action Ajax action.
	 * @param array  $post   Posted values; a callable is called after the user is set (nonces).
	 * @return array|null The decoded JSON answer.
	 */
	private function call( $role, $action, $post ) {
		wp_set_current_user( self::factory()->user->create( [ 'role' => $role ] ) );
		$post = array_map(
			function ( $value ) {
				return is_callable( $value ) ? $value() : $value;
			},
			$post
		);

		$_POST                = $post;
		$_REQUEST             = $post;
		$this->_last_response = '';

		try {
			$this->_handleAjax( $action );
		} catch ( WPAjaxDieContinueException $e ) {
			unset( $e );
		} catch ( WPAjaxDieStopException $e ) {
			unset( $e );
		}

		return json_decode( $this->_last_response, true );
	}

	/**
	 * A lazily created nonce, so it belongs to the user the request runs as.
	 *
	 * @param string $action Nonce action.
	 * @return Closure
	 */
	private function nonce( $action ) {
		return function () use ( $action ) {
			return wp_create_nonce( $action );
		};
	}

	/**
	 * Data for both saves: action and the getter of the value it saves.
	 *
	 * @return array
	 */
	public function saves() {
		return [
			'delete data on uninstall' => [ 'pclbSaveUninstallOption', 'deleteDataOnUninstall' ],
			'load Google Fonts'        => [ 'pclbSaveGoogleFonts', 'googleFonts' ],
		];
	}

	/**
	 * Only an administrator with a valid nonce changes the setting; it can be turned off again.
	 *
	 * @dataProvider saves
	 *
	 * @param string $action Ajax action.
	 * @param string $getter Options method that reads the value.
	 */
	public function test_save_needs_nonce_and_manage_options( $action, $getter ) {
		$post = [
			'nonce'   => $this->nonce( $action ),
			'enabled' => 'true',
		];

		$this->assertFalse( $this->call( 'subscriber', $action, $post )['success'] );
		$this->assertFalse( $this->call( 'editor', $action, $post )['success'] );
		$this->assertFalse( Options::$getter(), 'Without manage_options nothing changes' );

		$this->call(
			'administrator',
			$action,
			[
				'nonce'   => 'wrong',
				'enabled' => 'true',
			]
		);
		$this->assertFalse( Options::$getter(), 'A bad nonce changes nothing' );

		$this->assertTrue( $this->call( 'administrator', $action, $post )['success'] );
		$this->assertTrue( Options::$getter() );

		$post['enabled'] = 'false';
		$this->assertTrue( $this->call( 'administrator', $action, $post )['success'] );
		$this->assertFalse( Options::$getter() );
	}
}
