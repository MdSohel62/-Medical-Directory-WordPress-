<?php
/**
 * Archive Main File.
 * @package Catagory
 */

get_header();
global $wp_query;
$data  = \DOCLIK\Includes\Classes\Common::instance()->data( 'category' )->get();
if ( class_exists( '\Elementor\Plugin' ) AND $data->get( 'tpl-type' ) == 'e' AND $data->get( 'tpl-elementor' ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'tpl-elementor' ) );
} else {
	?>


<div class="mr_banner_category">
<?php doclik_template_load( 'templates/mrbanner.php', compact( 'options', 'data' ) ); ?>	
</div>	

<div class="mr_page_category mr_page_index">	
<?php doclik_template_load( 'templates/mrcontent.php', compact( 'options', 'data' ) ); ?>	
</div>		

<?php
}
get_footer();