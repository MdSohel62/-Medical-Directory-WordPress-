<?php
/**
 * The header for our theme
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @package DOCLIK
 * @since   1.0
 * @version 1.0
 */
$options = doclik_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );
$icon_href = $options->get( 'image_favicon' ); 
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js no-svg">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ): ?>
		<?php if( $icon_href ):?>
		<link rel="shortcut icon" href="<?php echo esc_url($icon_href['url']); ?>" type="image/x-icon">
		<link rel="icon" href="<?php echo esc_url($icon_href['url']); ?>" type="image/x-icon">
		
		<?php endif; ?>
	<?php endif; ?>
	<!-- responsive meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- For IE -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
		

<body <?php body_class(); ?>> 

<?php
if ( ! function_exists( 'wp_body_open' ) ) {
		function wp_body_open() {
			do_action( 'wp_body_open' );
		}
}?>


<!--Search Popup-->
<div id="search-popup" class="search-popup">
	<div class="close-search"><span class="icon_close_alt2"></span></div>
	<div class="popup-inner">
		<div class="overlay-layer"></div>
		<div class="search-form">
			<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<div class="form-group">
					<fieldset>
						<input type="search" class="form-control" name="s" value="" placeholder="<?php echo wp_kses( $options->get( 'search_text_v1'), $allowed_html ); ?>" required >
						<input type="submit" value="Search Now!" class="theme-btn">
					</fieldset>
				</div>
			</form>
		</div>
	</div>
</div>
		
<div class="page-wrapper <?php if($options->get( 'theme_rtl' ) ): echo esc_attr_e( 'rtl', 'doclik' ); endif;?>">		
<?php if(!$options->get( 'theme_preloader' ) ):?>	
<!-- preloader -->
<div class="loader-wrap">
    <div class="preloader">
        <div class="preloader-close">x</div>
        <div class="handle-preloader">
            <div class="animation-preloader">
                <div class="spinner"></div>
                <?php echo wp_kses( $options->get( 'preloader_text', ' ' ), $allowed_html ); ?>
            </div>  
        </div>
    </div>
</div>
<!-- preloader end -->
<?php endif; ?>  
<?php do_action( 'doclik_main_header' ); ?>	
		

	