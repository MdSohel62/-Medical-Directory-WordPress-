<?php
/**
 * Search Form template
 *
 * @package DOCLIK
 * @author Tona Theme
 * @version 1.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Restricted' );
}
?>

<div class="widget widget_search">
	<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="post" class="search-form">
		<div class="form-group">
			<input type="search" name="search-field" placeholder="<?php echo esc_attr__( 'Type a Keyword', 'doclik' ); ?>" required="">
			<button type="search"><i class="fas fa-search"></i></button>
		</div>
	</form>
</div>
