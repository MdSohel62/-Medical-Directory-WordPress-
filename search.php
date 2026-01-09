<?php
/**
 * Default Template Main File.
 * @package OPTCARE
 */

get_header();
$data  = \DOCLIK\Includes\Classes\Common::instance()->data( 'search' )->get();

?>

<?php if ( class_exists( '\Elementor\Plugin' )):?>
	<?php do_action( 'doclik_banner', $data );?>
<?php endif;?>


<?php if( have_posts() ) : ?>
<div class="mr_page_search mr_page_index">	
<?php doclik_template_load( 'templates/mrcontent.php', compact( 'options', 'data' ) ); ?>	
</div>
<?php else : ?>  
<?php get_template_part('templates/search'); ?>	
<?php endif; ?>	
<?php get_footer(); ?>
