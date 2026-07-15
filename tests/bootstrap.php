<?php
/**
 * PHPUnit bootstrap.
 *
 * @package TemperedDisableInstallPlugins
 */

if ( file_exists( dirname( __DIR__ ) . '/vendor/autoload.php' ) ) {
	require_once dirname( __DIR__ ) . '/vendor/autoload.php';
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! function_exists( 'apply_filters' ) ) {
	function apply_filters( string $hook_name, mixed $value, mixed ...$args ): mixed {
		$GLOBALS['dip_filter_calls'][] = array_merge( array( $hook_name, $value ), $args );

		return $GLOBALS['dip_filter_values'][ $hook_name ] ?? $value;
	}
}

if ( ! function_exists( 'is_admin' ) ) {
	function is_admin(): bool {
		return (bool) ( $GLOBALS['dip_is_admin'] ?? true );
	}
}

if ( ! function_exists( 'wp_doing_cron' ) ) {
	function wp_doing_cron(): bool {
		return (bool) ( $GLOBALS['dip_doing_cron'] ?? false );
	}
}

if ( ! function_exists( 'current_user_can' ) ) {
	function current_user_can( string $capability ): bool {
		$GLOBALS['dip_capability_checks'][] = $capability;

		return (bool) ( $GLOBALS['dip_capabilities'][ $capability ] ?? false );
	}
}

if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( mixed $key ): string {
		return strtolower( preg_replace( '/[^a-z0-9_\-]/', '', (string) $key ) ?? '' );
	}
}

if ( ! function_exists( 'wp_unslash' ) ) {
	function wp_unslash( mixed $value ): mixed {
		return $value;
	}
}

if ( ! function_exists( 'add_action' ) ) {
	function add_action( string $hook_name, callable|string|array $callback, int $priority = 10 ): void {
		$GLOBALS['dip_actions'][] = array( $hook_name, $callback, $priority );
	}
}

if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( string $hook_name, callable|string|array $callback, int $priority = 10 ): void {
		$GLOBALS['dip_filters'][] = array( $hook_name, $callback, $priority );
	}
}

require_once dirname( __DIR__ ) . '/includes/config.php';
require_once dirname( __DIR__ ) . '/includes/admin.php';
