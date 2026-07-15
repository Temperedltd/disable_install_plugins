<?php
/**
 * Plugin Name: Disable Install Plugins Loader
 * Description: Loads Disable Install Plugins from its MU plugin directory.
 * Version: 0.1.0
 * Requires at least: 7.0
 * Requires PHP: 8.2
 * Author: Tempered Ltd
 * License: GPL-3.0-or-later
 *
 * @package TemperedDisableInstallPlugins
 */

defined( 'ABSPATH' ) || exit;

$tempered_disable_install_plugins_file = __DIR__ . '/disable-install-plugins/disable-install-plugins.php';

if ( file_exists( $tempered_disable_install_plugins_file ) ) {
	require_once $tempered_disable_install_plugins_file;
}

unset( $tempered_disable_install_plugins_file );
