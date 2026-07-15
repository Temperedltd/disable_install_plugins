<?php
/**
 * WP-admin restrictions.
 *
 * @package TemperedDisableInstallPlugins
 */

namespace TemperedDisableInstallPlugins\Admin;

use function TemperedDisableInstallPlugins\Config\capability;
use function TemperedDisableInstallPlugins\Config\is_restricted;
use const TemperedDisableInstallPlugins\Config\ACTIVATE;
use const TemperedDisableInstallPlugins\Config\AUTO_UPDATES;
use const TemperedDisableInstallPlugins\Config\DELETE;
use const TemperedDisableInstallPlugins\Config\INSTALL;

defined( 'ABSPATH' ) || exit;

/**
 * Registers wp-admin-only policy hooks.
 */
function bootstrap(): void {
	if ( ! should_enforce() ) {
		return;
	}

	add_action( 'admin_menu', __NAMESPACE__ . '\\hide_install_menu', 999 );
	add_action( 'network_admin_menu', __NAMESPACE__ . '\\hide_install_menu', 999 );
	add_action( 'admin_head', __NAMESPACE__ . '\\hide_add_plugin_button' );
	add_action( 'admin_init', __NAMESPACE__ . '\\block_restricted_request', 1 );

	add_filter( 'plugin_action_links', __NAMESPACE__ . '\\filter_plugin_action_links' );
	add_filter( 'network_admin_plugin_action_links', __NAMESPACE__ . '\\filter_plugin_action_links' );
	add_filter( 'bulk_actions-plugins', __NAMESPACE__ . '\\filter_bulk_actions' );
	add_filter( 'bulk_actions-plugins-network', __NAMESPACE__ . '\\filter_bulk_actions' );
	add_filter( 'plugin_auto_update_setting_html', __NAMESPACE__ . '\\filter_auto_update_setting' );
	add_filter( 'manage_plugins_columns', __NAMESPACE__ . '\\filter_plugin_columns' );
	add_filter( 'manage_plugins-network_columns', __NAMESPACE__ . '\\filter_plugin_columns' );
}

/**
 * Whether this process is an interactive wp-admin request.
 */
function should_enforce(): bool {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return false;
	}

	if ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) {
		return false;
	}

	return is_admin();
}

/**
 * Whether the current user passes this plugin's policy gate.
 *
 * WordPress' corresponding core capability checks still apply.
 *
 * @param string $operation Operation name.
 */
function is_allowed( string $operation ): bool {
	return ! is_restricted( $operation ) || current_user_can( capability( $operation ) );
}

/**
 * Removes the Plugins > Add Plugin menu item.
 */
function hide_install_menu(): void {
	if ( ! is_allowed( INSTALL ) ) {
		remove_submenu_page( 'plugins.php', 'plugin-install.php' );
	}
}

/**
 * Hides the Add Plugin page-title button, which has no WordPress filter.
 */
function hide_add_plugin_button(): void {
	global $pagenow;

	if ( 'plugins.php' !== $pagenow || is_allowed( INSTALL ) ) {
		return;
	}

	echo '<style id="disable-install-plugins-add-new">.plugins-php .page-title-action{display:none}</style>';
}

/**
 * Removes restricted row actions.
 *
 * @param array<string,string> $actions Plugin row actions.
 * @return array<string,string>
 */
function filter_plugin_action_links( array $actions ): array {
	if ( ! is_allowed( ACTIVATE ) ) {
		unset( $actions['activate'], $actions['deactivate'], $actions['network_activate'], $actions['network_deactivate'] );
	}

	if ( ! is_allowed( DELETE ) ) {
		unset( $actions['delete'] );
	}

	return $actions;
}

/**
 * Removes restricted bulk actions.
 *
 * @param array<string,string> $actions Bulk actions.
 * @return array<string,string>
 */
function filter_bulk_actions( array $actions ): array {
	if ( ! is_allowed( ACTIVATE ) ) {
		unset( $actions['activate-selected'], $actions['deactivate-selected'] );
	}

	if ( ! is_allowed( DELETE ) ) {
		unset( $actions['delete-selected'] );
	}

	if ( ! is_allowed( AUTO_UPDATES ) ) {
		unset( $actions['enable-auto-update-selected'], $actions['disable-auto-update-selected'] );
	}

	return $actions;
}

/**
 * Hides the per-plugin automatic update control.
 *
 * @param string $html Existing setting HTML.
 */
function filter_auto_update_setting( string $html ): string {
	return is_allowed( AUTO_UPDATES ) ? $html : '';
}

/**
 * Removes the automatic updates column when its controls are restricted.
 *
 * @param array<string,string> $columns Plugin table columns.
 * @return array<string,string>
 */
function filter_plugin_columns( array $columns ): array {
	if ( ! is_allowed( AUTO_UPDATES ) ) {
		unset( $columns['auto-updates'] );
	}

	return $columns;
}

/**
 * Blocks direct wp-admin requests for restricted actions.
 */
function block_restricted_request(): void {
	global $pagenow;

	$operation = request_operation( (string) $pagenow, request_action() );

	if ( null === $operation || is_allowed( $operation ) ) {
		return;
	}

	wp_die(
		esc_html__( 'This plugin-management action has been disabled by site policy.', 'disable-install-plugins' ),
		esc_html__( 'Action disabled', 'disable-install-plugins' ),
		array( 'response' => 403 )
	);
}

/**
 * Returns the current request action.
 */
function request_action(): string {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- This reads routing data only; WordPress verifies nonces before performing each action.
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';

	if ( '-1' === $action && isset( $_REQUEST['action2'] ) ) {
		$action = sanitize_key( wp_unslash( $_REQUEST['action2'] ) );
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	return $action;
}

/**
 * Maps a wp-admin route to a protected operation.
 *
 * @param string $page   Current wp-admin PHP file.
 * @param string $action Sanitised request action.
 */
function request_operation( string $page, string $action ): ?string {
	if ( 'plugin-install.php' === $page ) {
		return INSTALL;
	}

	if ( 'update.php' === $page && in_array( $action, array( 'install-plugin', 'upload-plugin' ), true ) ) {
		return INSTALL;
	}

	if ( 'update.php' === $page && 'activate-plugin' === $action ) {
		return ACTIVATE;
	}

	if ( 'update.php' === $page && 'delete-plugin' === $action ) {
		return DELETE;
	}

	if ( 'plugins.php' === $page ) {
		if ( in_array( $action, array( 'activate', 'activate-selected', 'deactivate', 'deactivate-selected' ), true ) ) {
			return ACTIVATE;
		}

		if ( in_array( $action, array( 'delete', 'delete-selected' ), true ) ) {
			return DELETE;
		}

		if (
			in_array(
				$action,
				array(
					'enable-auto-update',
					'disable-auto-update',
					'enable-auto-update-selected',
					'disable-auto-update-selected',
				),
				true
			)
		) {
			return AUTO_UPDATES;
		}
	}

	if ( 'admin-ajax.php' === $page && 'toggle-auto-updates' === $action ) {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- This reads routing data only; the AJAX handler verifies its nonce before changing state.
		$type = isset( $_REQUEST['type'] ) ? sanitize_key( wp_unslash( $_REQUEST['type'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		return 'plugin' === $type ? AUTO_UPDATES : null;
	}

	return null;
}
