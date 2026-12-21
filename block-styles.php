<?php
/**
 * Plugin Name: Block Styles
 * Description: Choose a block style preset and save it into the user global styles.
 * Version: 0.1.0
 * License: MIT
 * License URI: https://opensource.org/licenses/MIT
 * Text Domain: block-styles
 */

namespace Block_Styles;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BLOCK_STYLES_PLUGIN_DIR = __DIR__;

require_once __DIR__ . '/classes/class-base.php';
require_once __DIR__ . '/classes/class-style.php';
require_once __DIR__ . '/classes/class-admin-page.php';
require_once __DIR__ . '/classes/class-styles-collection.php';
require_once __DIR__ . '/classes/class-theme-json.php';
require_once __DIR__ . '/classes/class-preview.php';

Base::get_instance();