<?php
/**
* Single Post Content Template
*
* @package    WordPress
* @subpackage DOCLIK
* @author     Tona Theme
* @version    1.0
*/
?>
<?php global $wp_query;

$options = doclik_WSH()->option();
$allowed_html = wp_kses_allowed_html();

$page_id = ( $wp_query->is_posts_page ) ? $wp_query->queried_object->ID : get_the_ID();

$gallery = get_post_meta( $page_id, 'doclik_gallery_images', true );

$video = get_post_meta( $page_id, 'doclik_video_url', true );


$audio_type = get_post_meta( $page_id, 'doclik_audio_type', true );

?>

<div class="news-block">
	<div class="inner-box">
		<div class="image">                            
			<?php the_post_thumbnail(); ?>
			<?php if(!$options->get('single_post_date' ) ): ?>
			<div class="date"><strong><?php echo get_the_date('d'); ?></strong> <?php echo get_the_date('M'); ?></div>
			<?php endif; ?>
		</div>
		<div class="lower-content">
			<div class="post-meta-info">
				<?php if(!$options->get('single_post_author' ) ): ?>
				<div class="author"><?php echo get_avatar(get_the_author_meta('ID'), 90); ?><?php the_author(); ?></div>
				<?php endif; ?>
				<?php if(!$options->get('single_post_date' ) ): ?>
				<div class="category"><i class="icon_calendar"></i><?php echo get_the_date(); ?></div>
				<?php endif; ?>
				<?php if(!$options->get('single_post_comments' ) ): ?>
				<div class="comment"><i class="icon_chat_alt"></i><?php comments_number(); ?></div>
				<?php endif; ?>
			</div>
			<div class="text">
			<?php the_content(); ?>
			<div class="clearfix"></div>
			<?php wp_link_pages(array('before'=>'<div class="paginate_links">'.esc_html__('Pages: ', 'doclik'), 'after' => '</div>', 'link_before'=>'', 'link_after'=>'')); ?>
			</div>
		</div>
	</div>
</div>
<?php if(!$options->get('single_post_share' ) ): ?>
<?php doclik_template_load( 'templates/blog-single/social_share.php', compact( 'options', 'data' ) ); ?>
<?php endif; ?>
<?php comments_template(); ?> 