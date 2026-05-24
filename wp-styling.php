<?php
/*
 * Plugin Name: Wp Styling
 * Plugin URI: https://github.com/merkushin/wp-styling
 * Description: A safe styling refresh for admin UI.
 * Requires PHP: 8.4.1
 * Author: Dmitry Merkushin
 * Version: 0.1.0
 * License: GPL v2 or later
 *
 * @version   0.1.0
 * @since     0.1.0
*/

namespace WpStyling;

require_once __DIR__ . '/vendor/autoload.php';

use WpStyling\Plugin;

$plugin_file = __FILE__;
$plugin = new Plugin( $plugin_file );
add_action( 'init', [ $plugin, 'init' ] );
