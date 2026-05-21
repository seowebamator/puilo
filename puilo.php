<?php
/**
 * Plugin Name:         Puilo
 * Plugin URI:          https://www.helper-wp.com/plugins/puilo/
 * Description:         This plugin replaces the surname of Russian dictator Vladimir Putin in WordPress publications. More see <a href="https://en.wikipedia.org/wiki/Putin_khuilo!" target="_blank">in Wikipedia</a>.
 * Version:             1.3.4
 * Requires at least:   5.2
 * Requires PHP:        7.4
 * Author:              Webamator
 * Author URI:          https://www.helper-wp.com/wordpress-freelancer/
 * License:             GPL v2 or later
 * License URI:         http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:         puilo
 * Domain Path:         /languages/
 *
 * @package PUILO
 */

/*
	This program is free software; you can redistribute it and/or modify
	it under the terms of the GNU General Public License as published by
	the Free Software Foundation; either version 2 of the License, or
	(at your option) any later version.

	This program is distributed in the hope that it will be useful,
	but WITHOUT ANY WARRANTY; without even the implied warranty of
	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
	GNU General Public License for more details.

	You should have received a copy of the GNU General Public License
	along with this program; if not, write to the Free Software
	Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PUILO_PLUGIN_FILE', __FILE__ );
define( 'PUILO_PLUGIN_VERSION', '1.3.4' );

require_once plugin_dir_path( PUILO_PLUGIN_FILE ) . 'includes/puilo-install.php';
require_once plugin_dir_path( PUILO_PLUGIN_FILE ) . 'includes/puilo-admin.php';
require_once plugin_dir_path( PUILO_PLUGIN_FILE ) . 'includes/puilo-filters.php';
