<?php
/**
 * Theme config file.
 *
 * @package DOCLIK
 * @author  ThemeKalia
 * @version 1.0
 * changed
 */

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Restricted' );
}

$config = array();

$config['default']['doclik_main_header'][] 	= array( 'doclik_preloader', 98 );
$config['default']['doclik_main_header'][] 	= array( 'doclik_main_header_area', 99 );

$config['default']['doclik_main_footer'][] 	= array( 'doclik_preloader', 98 );
$config['default']['doclik_main_footer'][] 	= array( 'doclik_main_footer_area', 99 );

$config['default']['doclik_sidebar'][] 	    = array( 'doclik_sidebar', 99 );

$config['default']['doclik_banner'][] 	    = array( 'doclik_banner', 99 );


return $config;
