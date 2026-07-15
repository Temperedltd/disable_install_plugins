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

	public function test_plugin_loader_and_runtime_versions_match(): void {
		$plugin_contents = file_get_contents( dirname( __DIR__, 2 ) . '/disable-install-plugins.php' );
		$loader_contents = file_get_contents( dirname( __DIR__, 2 ) . '/mu-plugin-loader.php' );

		self::assertIsString( $plugin_contents );
		self::assertIsString( $loader_contents );
		self::assertSame( 1, preg_match( '/Version:\s+([^\s]+)/', $plugin_contents, $plugin_version ) );
		self::assertSame( 1, preg_match( '/Version:\s+([^\s]+)/', $loader_contents, $loader_version ) );
		self::assertSame(
			1,
			preg_match(
				"/TEMPERED_DISABLE_INSTALL_PLUGINS_VERSION',\s*'([^']+)'/",
				$plugin_contents,
				$runtime_version
			)
		);
		self::assertSame( $plugin_version[1], $loader_version[1] );
		self::assertSame( $plugin_version[1], $runtime_version[1] );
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
