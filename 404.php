<?php
/**
 * @package    WordPress
 */

$text = sprintf(__('It seems we can\'t find what you\'re looking for. Perhaps searching can help ', 'doclik'), esc_url(home_url('/')));
$allowed_html = wp_kses_allowed_html( 'post' );
?>
<?php get_header();
$data = \DOCLIK\Includes\Classes\Common::instance()->data( '404' )->get();
do_action( 'doclik_banner', $data );
$options = doclik_WSH()->option();

if ( class_exists( '\Elementor\Plugin' ) AND $data->get( 'tpl-type' ) == 'e' AND $data->get( 'tpl-elementor' ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'tpl-elementor' ) );
} else {
	?>

		<section class="error-section">
			<div class="container">
				<div class="row">
					<div class="col-xl-12">
						<div class="error-content text-center">			
						<?php if($options->get('404_title' ) ): ?>	  
							<h1><?php echo wp_kses( $options->get( '404_title'), $allowed_html ); ?></h1>
						<?php else: ?>	
							<h1><?php esc_html_e( '404', 'doclik' ); ?></h1>
						<?php endif; ?>	
						<?php if($options->get('404_page_title' ) ): ?>	  
							<h2><?php echo wp_kses( $options->get( '404_page_title'), $allowed_html ); ?></h2>
						<?php else: ?>	
							 <h2><?php esc_html_e( 'Oops! That page can’t be found', 'doclik' ); ?></h2>
						<?php endif; ?>	
	
						<?php if($options->get('404_page_text' ) ): ?>	 
						<div class="text"><?php echo wp_kses( $options->get( '404_page_text'), $allowed_html ); ?></div>
						<?php else: ?>	
						<div class="text"><?php esc_html_e( 'Sorry, but the page you are looking for does not existing ', 'doclik' ); ?></div>
						<?php endif; ?>	   
						<?php if($options->get('back_home_btn' ) ): ?>		
							<?php if($options->get('back_home_btn_label' ) ): ?>
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="theme-btn btn-style-one"><span> <?php echo wp_kses( $options->get( 'back_home_btn_label'), $allowed_html ); ?></span></a>
								<?php else: ?>	
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="theme-btn btn-style-one"><span> <?php esc_html_e('Back To Home', 'doclik');?></span></a>
							<?php endif; ?>		
						<?php endif; ?>		
						</div>    
					</div>
				</div>       
			</div>
		</section>   
<?php
}
get_footer(); ?>