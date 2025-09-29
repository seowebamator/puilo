<?php
/**
 * Admin settings for PUILO plugin.
 *
 * @package PUILO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Add "Settings" link to plugin action links row.
 *
 * @param array $links Plugin action links.
 * @return array
 */
function puilo_action_links( $links ) {

	$links[] = '<a href="' . esc_url( get_admin_url( null, 'options-general.php?page=options-puilo' ) ) . '">' . __( 'Settings', 'puilo' ) . '</a>';
	return $links;
}



/**
 * Register options submenu page.
 *
 * @return void
 */
function register_puilo_admin_page() {
	add_submenu_page(
		'options-general.php',
		__( 'Puilo Settings', 'puilo' ),
		__( 'Puilo Settings', 'puilo' ),
		'manage_options',
		'options-puilo',
		'puilo_options_page'
	);
}



/**
 * Output modify_title field HTML.
 *
 * @return void
 */
function puilo_modify_title_value() {
	$puilo_modify_title = get_option( 'puilo_modify_title' );
	?>
		<label><input type="checkbox" name="puilo_modify_title" value="1" <?php checked( $puilo_modify_title ); ?>> <?php echo esc_html__( 'Replaces in post title', 'puilo' ); ?></label>
		<?php
}


/**
 * Output modify_content field HTML.
 *
 * @return void
 */
function puilo_modify_content_value() {
	$puilo_modify_content = get_option( 'puilo_modify_content' );
	?>
		<label><input type="checkbox" name="puilo_modify_content" value="1" <?php checked( $puilo_modify_content ); ?>> <?php echo esc_html__( 'Replaces in post content', 'puilo' ); ?></label>
		<?php
}


/**
 * Output modify_word field HTML.
 *
 * @return void
 */
function puilo_modify_word_value() {
	$puilo_modify_word = get_option( 'puilo_modify_word' );
	?>
	<select name="puilo_modify_word">
		<option class="level-0" value="1" <?php selected( $puilo_modify_word, 1 ); ?>>puilo/пуйло</option>
		<option class="level-0" value="0" <?php selected( $puilo_modify_word, 0 ); ?>>khuilo/х@йло</option>
	</select>
	<?php
}




/**
 * Register plugin settings and fields.
 *
 * @return void
 */
function plugin_puilo_settings() {

	register_setting(
		'puilo_settings_group',
		'puilo_modify_title',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'absint',
			'default'           => 0,
		)
	);

	register_setting(
		'puilo_settings_group',
		'puilo_modify_content',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'absint',
			'default'           => 1,
		)
	);

	register_setting(
		'puilo_settings_group',
		'puilo_modify_word',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'absint',
			'default'           => 1,
		)
	);

	add_settings_section(
		'puilo_settings_section',
		__( 'Where and How to Replace', 'puilo' ),
		'',
		'puilo_settings_page'
	);

	add_settings_field(
		'modify_title_field',
		__( 'Replaces in post title', 'puilo' ),
		'puilo_modify_title_value',
		'puilo_settings_page',
		'puilo_settings_section'
	);

	add_settings_field(
		'modify_content_field',
		__( 'Replaces in post content', 'puilo' ),
		'puilo_modify_content_value',
		'puilo_settings_page',
		'puilo_settings_section'
	);

	add_settings_field(
		'modify_word_field',
		__( 'Replace on', 'puilo' ),
		'puilo_modify_word_value',
		'puilo_settings_page',
		'puilo_settings_section'
	);
}



/**
 * Reset settings to defaults if reset button pressed.
 *
 * @return void
 */
function plugin_puilo_reset_settings() {
	if ( isset( $_POST['reset_defaults'] ) && current_user_can( 'manage_options' ) ) {
		check_admin_referer( 'puilo_reset_defaults', 'puilo_reset_nonce' );

		update_option( 'puilo_modify_title', 0 );
		update_option( 'puilo_modify_content', 1 );
		update_option( 'puilo_modify_word', 1 );

		set_transient( 'puilo_reset_notice', true, 30 );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page' => 'options-puilo',
				),
				admin_url( 'options-general.php' )
			)
		);

		exit;
	}
}



/**
 * Output the plugin options page HTML.
 *
 * @return void
 */
function puilo_options_page() {

	?>

	<div class="wrap">
		
		<h2 id="title"><?php echo esc_html( __( 'Puilo Settings', 'puilo' ) ); ?></h2>
			
		<form action="options.php" method="POST">
			<?php
			if ( get_transient( 'puilo_reset_notice' ) ) {
				add_settings_error(
					'puilo_settings_group',
					'puilo_reset_message',
					__( 'Your settings are dropped', 'puilo' ),
					'updated'
				);
				delete_transient( 'puilo_reset_notice' );
			}

			settings_errors( 'puilo_settings_group' );
			settings_fields( 'puilo_settings_group' );
			do_settings_sections( 'puilo_settings_page' );
			wp_nonce_field( 'puilo_reset_defaults', 'puilo_reset_nonce' );
			echo '<div class="submit">';
			submit_button( __( 'Save Changes', 'puilo' ), 'button button-primary', 'submit', false );
			submit_button( __( 'Default Setting', 'puilo' ), 'button-secondary', 'reset_defaults', false, array( 'style' => 'margin-left:10px;' ) );
			echo '</div>';
			?>
		</form>
		
	</div>

	<?php
}



add_action( 'admin_menu', 'register_puilo_admin_page' );
add_action( 'admin_init', 'plugin_puilo_settings' );
add_action( 'admin_init', 'plugin_puilo_reset_settings' );
add_filter( 'plugin_action_links_' . plugin_basename( PUILO_PLUGIN_FILE ), 'puilo_action_links' );
