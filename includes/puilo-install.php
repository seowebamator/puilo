<?php
/**
 * Install & uninstall
 *
 * @package PUILO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Set default options when the plugin is activated.
 *
 * @return void
 */
function puilo_set_options() {

	$saved_version = get_option( 'puilo_version' );

	if ( false === $saved_version ) {
		add_option( 'puilo_version', PUILO_PLUGIN_VERSION );
	} elseif ( version_compare( $saved_version, PUILO_PLUGIN_VERSION, '<' ) ) {
		update_option( 'puilo_version', PUILO_PLUGIN_VERSION );
	}
	add_option( 'puilo_modify_title', 0 );
	add_option( 'puilo_modify_content', 1 );
	add_option( 'puilo_modify_word', 1 );
}


/**
 * Remove options when the plugin is deactivated.
 *
 * @return void
 */
function puilo_unset_options() {

	delete_option( 'puilo_version' );
	delete_option( 'puilo_modify_title' );
	delete_option( 'puilo_modify_content' );
	delete_option( 'puilo_modify_word' );
}



register_activation_hook( PUILO_PLUGIN_FILE, 'puilo_set_options' );
register_deactivation_hook( PUILO_PLUGIN_FILE, 'puilo_unset_options' );
