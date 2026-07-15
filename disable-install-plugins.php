<?php
/**
 * Plugin Name: Disable Install Plugins
 * Description: Restrict selected plugin-management controls in wp-admin without affecting WP-CLI or automated updates.
 * Version: 0.1.1
 * Requires at least: 7.0
 * Requires PHP: 8.2
 * Author: Tempered Ltd
 * License: GPL-3.0-or-later
 * Text Domain: disable-install-plugins
 * Domain Path: /languages
 *
 * @package TemperedDisableInstallPlugins
 */

defined( 'ABSPATH' ) || exit;

define( 'TEMPERED_DISABLE_INSTALL_PLUGINS_VERSION', '0.1.1' );
define( 'TEMPERED_DISABLE_INSTALL_PLUGINS_FILE', __FILE__ );
define( 'TEMPERED_DISABLE_INSTALL_PLUGINS_PATH', plugin_dir_path( __FILE__ ) );

require_once TEMPERED_DISABLE_INSTALL_PLUGINS_PATH . 'includes/config.php';
require_once TEMPERED_DISABLE_INSTALL_PLUGINS_PATH . 'includes/admin.php';

TemperedDisableInstallPlugins\Admin\bootstrap();
