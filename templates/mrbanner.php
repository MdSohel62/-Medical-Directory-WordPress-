    <?php if ($data->get( 'enable_banner' ) ) : ?>
	<!-- Page Title -->
	<section class="page-title" style="background-image: url(<?php echo esc_url( $data->get( 'banner' ) ); ?>);">
		<div class="auto-container">
			<div class="content-box">
				<div class="content-wrapper">
					<div class="title">
						<h1><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( wp_title( '' ) ); ?></h1>
					</div>
					<ul class="bread-crumb">
						<?php echo doclik_the_breadcrumb(); ?>
					</ul>
				</div>                    
			</div>
		</div>
	</section>
	<?php endif; ?>