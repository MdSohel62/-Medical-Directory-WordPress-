<?php
$options = doclik_WSH()->option();
$allowed_html = wp_kses_allowed_html();

/**
 * Blog Content Template
 *
 * @package    WordPress
 * @subpackage DOCLIK
 * @author     Tona Theme
 * @version    1.0
 */

if ( class_exists( 'Doclik_Resizer' ) ) {
	$img_obj = new Doclik_Resizer();
} else {
	$img_obj = array();
}
$allowed_tags = wp_kses_allowed_html('post');
global $post;
?>
<div <?php post_class(); ?>>
<div class="news-block">
	<div class="inner-box">
	<?php if ( has_post_thumbnail() ) : ?>	
		<div class="image">                            
			<?php the_post_thumbnail(); ?>
		</div>
	 <?php endif ;  ?>	

		<div class="lower-content">
			<div class="post-meta-info">
				<?php if(!$options->get('blog_post_author' ) ): ?>
				<div class="author"><?php echo get_avatar(get_the_author_meta('ID'), 90); ?><?php the_author(); ?></div>
				<?php endif; ?>
				<?php if(!$options->get('blog_post_date' ) ): ?>
				<div class="category"><i class="icon_calendar"></i><?php echo get_the_date(); ?></div>
				<?php endif; ?>
				<?php if(!$options->get('blog_post_comments' ) ): ?>
				<div class="comment"><i class="icon_chat_alt"></i><?php comments_number(); ?></div>
				<?php endif; ?>
			</div>
		<?php if( ! empty( $post->post_title ) ) : ?>	
			<h4><a href="<?php echo esc_url( the_permalink( get_the_id() ) );?>"><?php the_title(); ?></a></h4>
		 <?php endif; ?>	
			<div class="text">
			<?php the_excerpt(); ?>
			</div>
			<?php if(!$options->get('blog_post_readmore' ) ): ?>	
			<?php if($options->get('blog_post_readmoretext' ) ): ?>
			<div class="link-btn"><a href="<?php echo esc_url(get_permalink(get_the_id()));?>" class="theme-btn style-two"><span><?php echo wp_kses( $options->get( 'blog_post_readmoretext'), $allowed_html ); ?> <i class="icon-arrow-right"></i></span></a></div>
			<?php else: ?>	
			<div class="link-btn"><a href="<?php echo esc_url(get_permalink(get_the_id()));?>" class="theme-btn style-two"><span><?php esc_html_e('Read More', 'doclik');?> <i class="icon-arrow-right"></i></span></a></div>
			<?php endif; ?>	
			<?php endif;?>
		</div>
	</div>
</div>   
</div>