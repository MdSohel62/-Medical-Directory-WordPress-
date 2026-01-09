<?php 

$options = doclik_WSH()->option();
$allowed_html = wp_kses_allowed_html(); ?>

<div class="post-share-info">
<?php if(has_tag()) { ?>	
	<div class="left-column">
		<div class="tag">
			<span><i class="fas fa-tags"></i><?php esc_html_e( 'Tags:', 'doclik' ); ?></span>
			<?php the_tags(' ', '<span class="commax">,</span>  ', ''); ?>
		</div>
	</div>
 <?php }  ?>	

</div>