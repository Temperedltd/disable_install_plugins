<?php
/**
 * Admin policy tests.
 *
 * @package TemperedDisableInstallPlugins
 */

declare( strict_types=1 );

use PHPUnit\Framework\TestCase;
use const TemperedDisableInstallPlugins\Config\ACTIVATE;
use const TemperedDisableInstallPlugins\Config\AUTO_UPDATES;
use const TemperedDisableInstallPlugins\Config\DELETE;
use const TemperedDisableInstallPlugins\Config\INSTALL;
use function TemperedDisableInstallPlugins\Admin\filter_bulk_actions;
use function TemperedDisableInstallPlugins\Admin\filter_plugin_action_links;
use function TemperedDisableInstallPlugins\Admin\is_allowed;
use function TemperedDisableInstallPlugins\Admin\request_operation;
use function TemperedDisableInstallPlugins\Admin\should_enforce;

final class AdminTest extends TestCase {
	protected function tearDown(): void {
		unset(
			$GLOBALS['dip_capabilities'],
			$GLOBALS['dip_capability_checks'],
			$GLOBALS['dip_doing_cron'],
			$GLOBALS['dip_filter_calls'],
			$GLOBALS['dip_filter_values'],
			$GLOBALS['dip_is_admin']
		);
	}

	public function test_policy_is_limited_to_interactive_admin_requests(): void {
		$GLOBALS['dip_is_admin']   = true;
		$GLOBALS['dip_doing_cron'] = false;

		self::assertTrue( should_enforce() );

		$GLOBALS['dip_doing_cron'] = true;
		self::assertFalse( should_enforce() );

		$GLOBALS['dip_doing_cron'] = false;
		$GLOBALS['dip_is_admin']   = false;
		self::assertFalse( should_enforce() );
	}

	public function test_request_routes_map_only_to_ui_operations(): void {
		self::assertSame( INSTALL, request_operation( 'plugin-install.php', '' ) );
		self::assertSame( INSTALL, request_operation( 'update.php', 'install-plugin' ) );
		self::assertSame( ACTIVATE, request_operation( 'update.php', 'activate-plugin' ) );
		self::assertSame( DELETE, request_operation( 'plugins.php', 'delete-selected' ) );
		self::assertSame( ACTIVATE, request_operation( 'plugins.php', 'deactivate' ) );
		self::assertSame( AUTO_UPDATES, request_operation( 'plugins.php', 'enable-auto-update' ) );
		self::assertSame( AUTO_UPDATES, request_operation( 'plugins.php', 'disable-auto-update' ) );
		self::assertSame( AUTO_UPDATES, request_operation( 'plugins.php', 'enable-auto-update-selected' ) );
		self::assertNull( request_operation( 'plugins.php', 'update-selected' ) );
		self::assertNull( request_operation( 'index.php', '' ) );
	}

	public function test_exception_capability_allows_restricted_operation(): void {
		$GLOBALS['dip_capabilities']['dip_install_plugins'] = true;

		self::assertTrue( is_allowed( INSTALL ) );
		self::assertSame( array( 'dip_install_plugins' ), $GLOBALS['dip_capability_checks'] );
	}

	public function test_row_actions_follow_configured_policy(): void {
		$GLOBALS['dip_filter_values'] = array(
			'tempered_disable_install_plugins_disable_activate' => true,
		);

		$actions = filter_plugin_action_links(
			array(
				'activate'   => 'Activate',
				'deactivate' => 'Deactivate',
				'delete'     => 'Delete',
				'edit'       => 'Edit',
			)
		);

		self::assertSame( array( 'edit' => 'Edit' ), $actions );
	}

	public function test_default_bulk_actions_keep_activate_and_auto_update_controls(): void {
		$actions = filter_bulk_actions(
			array(
				'activate-selected'            => 'Activate',
				'deactivate-selected'          => 'Deactivate',
				'delete-selected'              => 'Delete',
				'enable-auto-update-selected'  => 'Enable automatic updates',
				'disable-auto-update-selected' => 'Disable automatic updates',
			)
		);

		self::assertArrayNotHasKey( 'delete-selected', $actions );
		self::assertArrayHasKey( 'activate-selected', $actions );
		self::assertArrayHasKey( 'enable-auto-update-selected', $actions );
	}
}
