<?php
/**
 * Filters for replacing dictator’s surname in title, content and excerpt.
 *
 * @package PUILO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filter post titles.
 *
 * @param string $title Original post title.
 * @return string Modified title.
 */
function puilo_mod_title( $title ) {
	if ( get_option( 'puilo_modify_title' ) ) {
		$title = puilo_mod_process( $title );
	}
	return $title;
}

/**
 * Filter post content and excerpt.
 *
 * @param string $content Original content or excerpt.
 * @return string Modified content.
 */
function puilo_mod_content( $content ) {
	if ( get_option( 'puilo_modify_content' ) ) {
		$content = puilo_mod_process( $content );
	}
	return $content;
}

/**
 * Process text (title/content).
 *
 * @param string $text Input text.
 * @return string Processed text.
 */
function puilo_mod_process( $text ) {

	$puilo_modify = (int) get_option( 'puilo_modify_word' );

	$puilo_word_cyr = ( 1 === $puilo_modify ) ? 'пу' : 'х@';
	$text           = puilo_mod_data( $text, $puilo_word_cyr );

	$puilo_list_en       = array( 'Putin', 'putin' );
	$puilo_word_en_lower = ( 1 === $puilo_modify ) ? 'puilo' : 'khuilo';
	$puilo_word_en_upper = ucfirst( $puilo_word_en_lower );
	$text                = str_replace(
		$puilo_list_en,
		array( $puilo_word_en_upper, $puilo_word_en_lower ),
		$text
	);

	return $text;
}

/**
 * Replace cyrillic forms
 *
 * @param string $data Text.
 * @param string $fp   Prefix (e.g. 'пу' or 'х@').
 * @return string
 */
function puilo_mod_data( $data, $fp ) {

	$puilo_array = array(
		'путин'   => $fp . 'йло',
		'путін'   => $fp . 'йло',
		'Путин'   => $fp . 'йло',
		'Путін'   => $fp . 'йло',
		'путина'  => $fp . 'йла',
		'путіна'  => $fp . 'йла',
		'Путина'  => $fp . 'йла',
		'Путіна'  => $fp . 'йла',
		'путину'  => $fp . 'йлу',
		'путіну'  => $fp . 'йлу',
		'Путину'  => $fp . 'йлу',
		'Путіну'  => $fp . 'йлу',
		'путиным' => $fp . 'йлом',
		'путіним' => $fp . 'йлом',
		'Путиным' => $fp . 'йлом',
		'Путіним' => $fp . 'йлом',
		'путине'  => $fp . 'йле',
		'путіні'  => $fp . 'йлі',
		'Путине'  => $fp . 'йле',
		'Путіні'  => $fp . 'йлі',
	);

	$data = strtr( $data, $puilo_array );

	return $data;
}


add_filter( 'the_title', 'puilo_mod_title' );
add_filter( 'the_excerpt', 'puilo_mod_content' );
add_filter( 'the_content', 'puilo_mod_content' );
