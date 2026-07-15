<?php
/**
 * Configuration tests.
 *
 * @package TemperedDisableInstallPlugins
 */

declare( strict_types=1 );

use PHPUnit\Framework\TestCase;
use const TemperedDisableInstallPlugins\Config\ACTIVATE;
use const TemperedDisableInstallPlugins\Config\AUTO_UPDATES;
use const TemperedDisableInstallPlugins\Config\DELETE;
use const TemperedDisableInstallPlugins\Config\INSTALL;
use function TemperedDisableInstallPlugins\Config\capability;
use function TemperedDisableInstallPlugins\Config\is_restricted;

final class ConfigTest extends TestCase {
	protected function tearDown(): void {
		unset( $GLOBALS['dip_filter_calls'], $GLOBALS['dip_filter_values'] );
	}

	public function test_safe_defaults_restrict_install_and_delete_only(): void {
		self::assertTrue( is_restricted( INSTALL ) );
		self::assertTrue( is_restricted( DELETE ) );
		self::assertFalse( is_restricted( ACTIVATE ) );
		self::assertFalse( is_restricted( AUTO_UPDATES ) );
	}

	public function test_each_restriction_can_be_configured_by_filter(): void {
		$GLOBALS['dip_filter_values'] = array(
			'tempered_disable_install_plugins_disable_install'      => false,
			'tempered_disable_install_plugins_disable_delete'       => false,
			'tempered_disable_install_plugins_disable_activate'     => true,
			'tempered_disable_install_plugins_disable_auto_updates' => true,
		);

		self::assertFalse( is_restricted( INSTALL ) );
		self::assertFalse( is_restricted( DELETE ) );
		self::assertTrue( is_restricted( ACTIVATE ) );
		self::assertTrue( is_restricted( AUTO_UPDATES ) );
	}

	public function test_operations_have_separate_exception_capabilities(): void {
		self::assertSame( 'dip_install_plugins', capability( INSTALL ) );
		self::assertSame( 'dip_delete_plugins', capability( DELETE ) );
		self::assertSame( 'dip_activate_plugins', capability( ACTIVATE ) );
		self::assertSame( 'dip_manage_plugin_auto_updates', capability( AUTO_UPDATES ) );
	}
}
