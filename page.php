<?php
/**
 * Default Template Main File.
*/
get_header();
$data  = \DOCLIK\Includes\Classes\Common::instance()->data( 'single' )->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
$class = ( $data->get( 'layout' ) != 'full' ) ? 'col-xs-12 col-sm-12 col-md-12 col-lg-8' : 'col-xs-12 col-sm-12 col-md-12';
$mr_width = (is_active_sidebar( $sidebar )) ?  $class : 'col-12';
?>


<div class="mr_banner_page">
<?php doclik_template_load( 'templates/mrbanner.php', compact( 'options', 'data' ) ); ?>	
</div>	


<section class="blog-single-area blog-page">
    <div class="container">
        <div class="row clearfix">
		 <div class="content-side <?php echo esc_attr( $mr_width ); ?>">
                <div class="wp-style">       
					<?php while ( have_posts() ): the_post(); ?>
					       <div class="text">
                        <?php the_content(); ?>
							     </div>
                    <?php endwhile; ?>
                  
                    <div class="clearfix"></div>
                    <?php
                    $defaults = array(
                        'before' => '<div class="paginate_links">' . esc_html__( 'Pages:', 'doclik' ),
                        'after'  => '</div>',
    
                    );
                    wp_link_pages( $defaults );
                    ?>
                    <?php comments_template() ?>
                </div>
            </div>	
		</div>
	</div>
</section>

<?php get_footer(); ?>
