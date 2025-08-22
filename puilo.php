<?php
/*
 * Plugin Name:			Puilo
 * Plugin URI:			https://wordpress.org/plugins/puilo/
 * Description:			This plugin replaces the surname of Russian dictator Vladimir Putin in WordPress publications. More see <a href="https://en.wikipedia.org/wiki/Putin_khuilo!" target="_blank">Putin khuilo!</a> in Wikipedia.
 * Version:				1.3.2
 * Requires at least:	4.8.3
 * Requires PHP:		5.6
 * Author:				Webamator
 * Author URI:			https://profiles.wordpress.org/webamator/
 * License:				GPL v2 or later
 * License URI:			http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:			puilo
 * Domain Path:			/languages/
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

	load_plugin_textdomain( 'puilo', false, basename( dirname( __FILE__ ) ) . '/languages/' );

	register_activation_hook(__FILE__, 'puilo_set_options');
	register_deactivation_hook(__FILE__, 'puilo_unset_options');

	add_action('admin_menu', 'puilo_admin_page');
	add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'puilo_action_links' );
	add_filter('the_title', 'puilo_mod_title');
	add_filter('the_excerpt', 'puilo_mod_content');
	add_filter('the_content', 'puilo_mod_content');


	function puilo_set_options() {
	
		add_option('puilo_version', '1.3.2');
		add_option('puilo_modify_title', 0);
		add_option('puilo_modify_content', 1);
		add_option('puilo_modify_word', 1);

	}


	function puilo_unset_options() {

		delete_option('puilo_version');
		delete_option('puilo_modify_title');
		delete_option('puilo_modify_content');
		delete_option('puilo_modify_word');
	}


	function puilo_admin_page() {
	
		$puiloSettings = esc_html__( 'Puilo Settings', 'puilo' );
		add_options_page($puiloSettings, $puiloSettings, 'manage_options', 'options-puilo', 'puilo_options_page');

	}

	function puilo_action_links( $links ) {

		$links[] = '<a href="'. esc_url( get_admin_url(null, 'options-general.php?page=options-puilo') ) .'">'.esc_html__( 'Settings', 'puilo' ).'</a>';
		return $links;

	}


	function puilo_mod_title($title){
		if (get_option('puilo_modify_title')) {
			$title = puilo_mod_process($title);
		}
		return $title;
	}

	function puilo_mod_content($content){
		if (get_option('puilo_modify_content')) {
			$content = puilo_mod_process($content);
		}
		return $content;
	}
	
	function puilo_mod_process($text){
    
		$puiloModify	= get_option('puilo_modify_word');

		$puiloListEn	= array("Putin", "putin");
		$puiloWordEn	= ( $puiloModify == 1 ) ? 'puilo' : 'khuilo' ;
		$puiloWordCyr	= ( $puiloModify == 1 ) ? 'пу' : 'х@' ;

		$text			= puilo_mod_data( $text, $puiloWordCyr );
		$text			= str_replace( $puiloListEn, $puiloWordEn, $text );
	
		return $text;

	}

	function puilo_mod_data($data, $fp){
	
		$puiloArray = array(
			"путин" => $fp."йло", "путін" => $fp."йло", "Путин" => $fp."йло", "Путін" => $fp."йло", 
			"путина" => $fp."йла", "путіна" => $fp."йла", "Путина" => $fp."йла", "Путіна" => $fp."йла",
			"путину" => $fp."йлу", "путіну" => $fp."йлу", "Путину" => $fp."йлу", "Путіну" => $fp."йлу",
			"путиным" => $fp."йлом", "путіним" => $fp."йлом", "Путиным" => $fp."йлом", "Путіним" => $fp."йлом",
			"путине" => $fp."йле", "путіні" => $fp."йлі", "Путине" => $fp."йле", "Путіні" => $fp."йлі"
			);
				
		$data = strtr($data, $puiloArray);
				
		return $data;
	
	}

	function puilo_update_options( $title=0, $content=1, $word=1) {

		update_option('puilo_modify_title', absint($title));
		update_option('puilo_modify_content', absint($content));
		update_option('puilo_modify_word', absint($word));

	}



	function puilo_options_page() {

		$puiloModifyTitle	= get_option('puilo_modify_title');
		$puiloModifyContent	= get_option('puilo_modify_content');
		$puiloModifyWord	= get_option('puilo_modify_word');

		if ( ! isset( $_POST['settingsUpdated'] ) )
			$_POST['settingsUpdated'] = false;

		if ( ! isset( $_POST['defaultSettings'] ) )
			$_POST['defaultSettings'] = false;

		if ( ! isset( $_POST['puiloModifyTitle'] ) )
			$_POST['puiloModifyTitle'] = false;

		if ( ! isset( $_POST['puiloModifyContent'] ) )
			$_POST['puiloModifyContent'] = false;
			
		if ( ! isset( $_POST['puiloModifyWord'] ) )
			$_POST['puiloModifyWord'] = 1;


		if ( !empty($_POST['settingsUpdated']) ) {
		
			$puiloModifyTitle   = isset( $_POST['puiloModifyTitle'] ) ? $_POST['puiloModifyTitle'] : 0;
			$puiloModifyContent = isset( $_POST['puiloModifyContent'] ) ? $_POST['puiloModifyContent'] : 1;
			$puiloModifyWord	= isset( $_POST['puiloModifyWord'] ) ? $_POST['puiloModifyWord'] : 1;			
			
			check_admin_referer( 'puilo_settings' );
			puilo_update_options($puiloModifyTitle, $puiloModifyContent, $puiloModifyWord);
			
			echo '<div class="updated"><p><strong>' . esc_html__( 'Your settings are saved', 'puilo' ) . '</strong></p></div>';

		}
		
		if ( !empty($_POST['defaultSettings']) ) {

			$puiloModifyTitle   = 0;
			$puiloModifyContent = 1;
			$puiloModifyWord    = 1;
			
			check_admin_referer( 'puilo_settings' );
			puilo_update_options($puiloModifyTitle, $puiloModifyContent, $puiloModifyWord);
			
			echo '<div class="updated"><p><strong>' . esc_html__( 'Your settings are dropped', 'puilo' ) . '</strong></p></div>';

		}
?>

	<div class="wrap">
		
		<h2 id="title"><?php _e( 'Puilo Settings', 'puilo' ) ?></h2>
			
		<form method="post" action="<?php echo menu_page_url( 'options-puilo', false ); ?>">
			
			<?php wp_nonce_field( 'puilo_settings' ); ?>
			
			<table>
				
				<tr>
				    <td>
					<input name="puiloModifyTitle" type="checkbox" value="1" <?php checked( $puiloModifyTitle ); ?>> <?php echo esc_html__('Replaces in post title', 'puilo'); ?>
					</td>
				</tr>
				
				<tr>
				    <td>
					<input name="puiloModifyContent" type="checkbox" value="1" <?php checked( $puiloModifyContent ); ?>> <?php echo esc_html__('Replaces in post content', 'puilo'); ?>
					</td>
				</tr>

				<tr>
				    <td>
					<?php _e('Replace on', 'puilo') ?>: 
					<select name="puiloModifyWord">
						<option class="level-0" value="1" <?php selected( $puiloModifyWord, 1 ); ?>>puilo/пуйло</option>
						<option class="level-0" value="0" <?php selected( $puiloModifyWord, 0 ); ?>>khuilo/х@йло</option>
					</select>
					</td>
				</tr>
				
			</table>
			
			<input type="submit" class="button button-primary" name="settingsUpdated" value="<?php _e('Save Changes', 'puilo') ?>" />
				
			<input type="submit" class="button button-primary" name="defaultSettings" value="<?php _e('Default Settings', 'puilo') ?>" />
			
		</form>
		
	</div>

<?php 
	}
?>