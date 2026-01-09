<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

global $wp_query;
$data  = \DOCLIK\Includes\Classes\Common::instance()->data( 'archive' )->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
$layout = ( $layout ) ? $layout : 'right';
$sidebar = ( $sidebar ) ? $sidebar : 'default-sidebar';
if (is_active_sidebar( $sidebar )) {$layout = 'right';} else{$layout = 'full';}

if( !$layout || $layout == 'full' ) $classes[] = 'col-md-4 product-block'; else $classes[] = 'col-md-4 product-block'; ?>

<div <?php post_class( $classes ); ?> >
	<div class="shop-one__single">
			<?php
            /**
             * Hook: woocommerce_before_shop_loop_item.
             *
             * @hooked woocommerce_template_loop_product_link_open - 10
             */
            do_action( 'woocommerce_before_shop_loop_item' );
        
            /**
             * Hook: woocommerce_before_shop_loop_item_title.
             *
             * @hooked woocommerce_show_product_loop_sale_flash - 10
             * @hooked woocommerce_template_loop_product_thumbnail - 10
             */
			 
			 $post_thumbnail_id = get_post_thumbnail_id($post->ID);
         	 $post_thumbnail_url = wp_get_attachment_url( $post_thumbnail_id );
			 ?>
			 
			 	<div class="shop-one__image">
					<?php woocommerce_template_loop_product_thumbnail(); ?>
					<div class="shop-one__btn__wrap">
						<a href="<?php echo esc_url( $post_thumbnail_url ); ?>" class="shop-one__btn-love"><i class="doclik-icon-love"></i></a>
						<a href="#" class="topbar-one__search search-popup__toggler shop-one__btn-view"><i class="doclik-icon-search-left"></i></a>
					</div><!-- /.shop-one__btn-wrap -->
				</div><!-- /.shop-one__image -->
				<div class="shop-one__content">
					<h3 class="shop-one__title"><a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>"><?php the_title(); ?></a></h3>
					<!-- /.shop-one__title -->
					<p><?php woocommerce_template_loop_price(); ?></p>
				</div><!-- /.shop-one__content -->
			 
            <?php
            /**
             * Hook: woocommerce_after_shop_loop_item.
             *
             * @hooked woocommerce_template_loop_product_link_close - 5
             * @hooked woocommerce_template_loop_add_to_cart - 10
             */
            do_action( 'woocommerce_after_shop_loop_item' );
            ?>
	</div>
</div>