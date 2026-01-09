<?php
$options = doclik_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );

//Logo Settings
$image_logo = $options->get( 'image_normal_logo' );
$logo_dimension = $options->get( 'normal_logo_dimension' );

$image_logo2 = $options->get( 'image_normal_logo2' );
$logo_dimension2 = $options->get( 'normal_logo_dimension2' );

$logo_type = '';
$logo_text = '';
$logo_typography = '';
/**
 * Footer Main File.
 *
 * @package DOCLIK
 * @author  Tona Theme
 * @version 1.0
 */
global $wp_query;
$page_id = ( $wp_query->is_posts_page ) ? $wp_query->queried_object->ID : get_the_ID();
?>


<?php if(!$options->get( 'to_top' ) ):?>
<!--Scroll to top-->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="icon-arrow-left"></span></div>
<?php endif; ?>


<div class="clearfix"></div>

	<?php doclik_template_load( 'templates/footer/footer.php', compact( 'page_id' ) );?>

</div>
<?php wp_footer(); ?>
</body>
</html>
