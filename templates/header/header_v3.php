<?php
$options = doclik_WSH()->option(); 
$allowed_html = wp_kses_allowed_html( 'post' );

//Logo Settings
$image_logo = $options->get( 'image_normal_logo' );
$logo_dimension = $options->get( 'normal_logo_dimension' );

$image_logo2 = $options->get( 'image_normal_logo2' );
$logo_dimension2 = $options->get( 'normal_logo_dimension2' );

$image_logo3 = $options->get( 'image_normal_logo3' );
$logo_dimension3 = $options->get( 'normal_logo_dimension3' );

$logo_type = '';
$logo_text = '';
$logo_typography = '';
?>


    
    <!-- Main Header -->
    <header class="main-header header-style-three">

        <!-- Header Upper -->
        <div class="header-upper">
            <div class="auto-container">
                <div class="inner-container">
                    <!--Logo-->
                    <div class="logo-box">
                        <div class="logo"><?php echo doclik_logo( $logo_type, $image_logo2, $logo_dimension, $logo_text, $logo_typography ); ?></div>
                    </div>
                    <div class="right-column">
                        <!--Nav Box-->
                        <div class="nav-outer">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/icons/icon-bar.png');?>" alt="<?php esc_attr_e( 'menu', 'doclik' ); ?>"></div>
							
                            <!-- Main Menu -->
                            <nav class="main-menu navbar-expand-md navbar-light">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                    <ul class="navigation">
                                        <?php wp_nav_menu( array( 'theme_location' => 'main_menu', 'container_id' => 'navbar-collapse-1',
											'container_class'=>'navbar-collapse collapse navbar-right',
											'menu_class'=>'nav navbar-nav',
											'fallback_cb'=>false, 
											'items_wrap' => '%3$s', 
											'container'=>false,
											'depth'=>'3',
											'walker'=> new Bootstrap_walker()  
										) ); ?>
                                    </ul>
                                </div>
                            </nav>
                        </div>
						<?php if( $options->get( 'login_show_v3' ) ):?>
						<?php if( $options->get( 'login_v3' ) ):?>
                        <div class="navbar-right-info">
                            <div class="search-toggler"><i class="icon-search"></i></div>
                            <div class="link-btn"><a href="<?php echo wp_kses( $options->get( 'login_link_v3'), $allowed_html ); ?>" class="theme-btn"><span><i>+</i> <?php echo wp_kses( $options->get( 'login_v3'), $allowed_html ); ?></span></a></div>
                        </div>
						<?php endif; ?>
						<?php endif; ?>
                    </div>                        
                </div>
            </div>
        </div>
        <!--End Header Upper-->

        <!-- Sticky Header  -->
        <div class="sticky-header">
            <div class="header-upper">
                <div class="auto-container">
                    <div class="inner-container">
                        <!--Logo-->
                        <div class="logo-box">
                            <div class="logo"><?php echo doclik_logo( $logo_type, $image_logo2, $logo_dimension, $logo_text, $logo_typography ); ?></div>
                        </div>
                        <div class="right-column">
                            <!--Nav Box-->
                            <div class="nav-outer">
                                <!--Mobile Navigation Toggler-->
                                <div class="mobile-nav-toggler"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/icons/icon-bar-2.png');?>" alt="<?php esc_attr_e( 'menu', 'doclik' ); ?>"></div>
    
                                <!-- Main Menu -->
                                <nav class="main-menu navbar-expand-md navbar-light">
                                    
                                </nav>
                            </div>
							<?php if( $options->get( 'login_show_v3' ) ):?>
							<?php if( $options->get( 'login_v3' ) ):?>
                            <div class="navbar-right-info">
                                <div class="search-toggler"><i class="icon-search"></i></div>
                                <div class="link-btn"><a href="<?php echo wp_kses( $options->get( 'login_link_v3'), $allowed_html ); ?>" class="theme-btn"><span><i>+</i> <?php echo wp_kses( $options->get( 'login_v3'), $allowed_html ); ?></span></a></div>
                            </div>
							<?php endif; ?>
							<?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- End Sticky Menu -->

        <!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="icon icon_close_alt2"></span></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><?php echo doclik_logo( $logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography ); ?></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
				<?php if( $options->get( 'header_social_show_v3' ) ):?>
				<!--Social Links-->
				<div class="social-links">
					<?php
					$icons = $options->get( 'header_social_v3' );
									if ( ! empty( $icons ) ) :
					?>
					<ul class="clearfix">
						<?php
						foreach ( $icons as $h_icon ) :
						$header_social_icons = json_decode( urldecode( doclik_set( $h_icon, 'data' ) ) );
						if ( doclik_set( $header_social_icons, 'enable' ) == '' ) {
							continue;
						}
						$icon_class = explode( '-', doclik_set( $header_social_icons, 'icon' ) );
						?>
						<li><a href="<?php echo esc_url(doclik_set( $header_social_icons, 'url' )); ?>"><span class="fab <?php echo esc_attr( doclik_set( $header_social_icons, 'icon' ) ); ?>"></span></a></li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
                </div>
				<?php endif; ?>
            </nav>
        </div><!-- End Mobile Menu -->

        <div class="nav-overlay">
            <div class="cursor"></div>
            <div class="cursor-follower"></div>
        </div>
    </header>
    <!-- End Main Header -->