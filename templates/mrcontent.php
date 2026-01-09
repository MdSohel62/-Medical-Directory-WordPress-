<?php
global $wp_query;
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
$class = ( $data->get( 'layout' ) != 'full' ) ? 'col-xs-12 col-sm-12 col-md-12 col-lg-8' : 'col-xs-12 col-sm-12 col-md-12';
$mr_width = (is_active_sidebar( $sidebar )) ?  $class : 'col-12';
?>


    <!--Start blog area-->
    <div class="blog-page">
        <div class="auto-container">
            <div class="row">
              <?php doclik_template_load( 'templates/mrsidebar.php', compact( 'options', 'data' ) ); ?>   
                <div class=" content-side <?php echo esc_attr( $mr_width ); ?>">
                        <div class="blog-single-post">
                        <?php
                            while ( have_posts() ) :
                                the_post();
                                doclik_template_load( 'templates/blog/blog.php', compact( 'data' ) );
                            endwhile;
                            wp_reset_postdata();
                        ?>
                        </div>
                    <!--Pagination-->
                    <div class="post-pagination text-center mb-30">
                        <?php doclik_the_pagination(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End blog area--> 