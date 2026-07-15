<?php
/**
 * Runtime configuration.
 *
 * @package TemperedDisableInstallPlugins
 */

namespace TemperedDisableInstallPlugins\Config;

defined( 'ABSPATH' ) || exit;

const INSTALL      = 'install';
const DELETE       = 'delete';
const ACTIVATE     = 'activate';
const AUTO_UPDATES = 'auto_updates';

/**
 * Returns whether an operation is restricted in wp-admin.
 *
 * Constants take precedence over defaults and filters run last.
 *
 * @param string $operation Operation name.
 */
function is_restricted( string $operation ): bool {
	$defaults = array(
		INSTALL      => true,
		DELETE       => true,
		ACTIVATE     => false,
		AUTO_UPDATES => false,
	);

	$constants = array(
		INSTALL      => 'TEMPERED_DIP_DISABLE_INSTALL',
		DELETE       => 'TEMPERED_DIP_DISABLE_DELETE',
		ACTIVATE     => 'TEMPERED_DIP_DISABLE_ACTIVATE',
		AUTO_UPDATES => 'TEMPERED_DIP_DISABLE_AUTO_UPDATES',
	);

	if ( ! array_key_exists( $operation, $defaults ) ) {
		return false;
	}

	$restricted = $defaults[ $operation ];
	$constant   = $constants[ $operation ];

	if ( defined( $constant ) ) {
		$restricted = (bool) constant( $constant );
	}

	/**
	 * Filters whether a plugin-management operation is restricted in wp-admin.
	 *
	 * The dynamic portion is one of install, delete, activate, or auto_updates.
	 *
	 * @param bool $restricted Whether the operation is restricted.
	 */
	return (bool) apply_filters( "tempered_disable_install_plugins_disable_{$operation}", $restricted );
}

/**
 * Returns the exception capability for an operation.
 *
 * @param string $operation Operation name.
 */
function capability( string $operation ): string {
	$capabilities = array(
		INSTALL      => 'dip_install_plugins',
		DELETE       => 'dip_delete_plugins',
		ACTIVATE     => 'dip_activate_plugins',
		AUTO_UPDATES => 'dip_manage_plugin_auto_updates',
	);

	$capability = $capabilities[ $operation ] ?? 'do_not_allow';

	/**
	 * Filters the exception capability for an operation.
	 *
	 * The dynamic portion is one of install, delete, activate, or auto_updates.
	 *
	 * @param string $capability Exception capability.
	 */
	return (string) apply_filters( "tempered_disable_install_plugins_{$operation}_capability", $capability );
}
