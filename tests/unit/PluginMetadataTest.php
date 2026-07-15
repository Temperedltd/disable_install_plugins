<?php
/**
 * Plugin metadata and repository contract tests.
 *
 * @package TemperedDisableInstallPlugins
 */

declare( strict_types=1 );

use PHPUnit\Framework\TestCase;

final class PluginMetadataTest extends TestCase {
	public function test_plugin_entrypoint_declares_expected_metadata(): void {
		$contents = file_get_contents( dirname( __DIR__, 2 ) . '/disable-install-plugins.php' );

		self::assertIsString( $contents );
		self::assertStringContainsString( 'Plugin Name: Disable Install Plugins', $contents );
		self::assertStringContainsString( 'Author: Tempered Ltd', $contents );
		self::assertStringContainsString( 'Requires at least: 7.0', $contents );
		self::assertStringContainsString( 'Requires PHP: 8.2', $contents );
	}

	public function test_plugin_never_mutates_roles(): void {
		$files = array_merge(
			array( dirname( __DIR__, 2 ) . '/disable-install-plugins.php' ),
			glob( dirname( __DIR__, 2 ) . '/includes/*.php' ) ?: array()
		);

		foreach ( $files as $file ) {
			$contents = file_get_contents( $file );
			self::assertIsString( $contents );
			self::assertStringNotContainsString( 'add_cap(', $contents );
			self::assertStringNotContainsString( 'remove_cap(', $contents );
		}
	}
}
