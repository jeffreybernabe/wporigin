<?php
/**
 * The theme header.
 *
 * This is the template that displays all of the <head> section and everything up until <div class="corp-container">.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package siteorigin-corp
 * @license GPL 2.0
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
	<meta name="msvalidate.01" content="6B98573E6A3ECB25DF4BFE24622EAD6C" />

</head>

<body <?php body_class(); ?>>
	
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M9Q8K6J"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

	
<?php if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
do_action( 'siteorigin_corp_body_top' );
?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'siteorigin-corp' ); ?></a>

	<?php if ( class_exists( 'Woocommerce' ) && is_store_notice_showing() ) : ?>
		<div id="topbar">
			<?php siteorigin_corp_woocommerce_demo_store(); ?>
		</div><!-- #topbar -->
	<?php endif; ?>
	<?php do_action( 'siteorigin_corp_header_before' ); ?>
	
	<!-- HEADER TOP HERE -->
	<header id="masthead1" class="">
		<div class="corp-container1">
			<div>
			</div>
				<div id="nav-phone-cta-right1">
					<span id="thetext1"><?php the_field('phonenumbertext'); ?></span>
					<span id="thenumber1"><a href="tel:<?php the_field('telephonelink'); ?>"><?php the_field('telephonelink'); ?></a> </span>
				</div>
				
				<div id="nav-phone-cta-right1">
					<span id="thetext1"><?php the_field('text_above_the_phone_number'); ?></span>
					<span id="thenumber1"><a href="tel:<?php the_field('phone_number'); ?>"><?php the_field('phone_number'); ?></a> </span>
				</div>
		</div>
	</header>
	
	<header id="masthead" class="site-header<?php if ( siteorigin_setting( 'header_layout' ) == 'centered' ) echo ' centered';  if ( siteorigin_setting( 'header_sticky' ) ) echo ' sticky'; if ( siteorigin_setting( 'navigation_mobile_menu' ) ) echo ' mobile-menu'; ?>" <?php if ( siteorigin_setting( 'header_scales' ) ) echo 'data-scale-logo="true"' ?> >

		<div class="corp-container">

			<div class="site-header-inner">

				<div class="site-branding">
					<?php siteorigin_corp_display_logo(); ?>
					<?php if ( siteorigin_setting( 'header_site_description' ) ) : ?>
						<p class="site-description"><?php bloginfo( 'description' ); ?></p>
					<?php endif ?>
				</div><!-- .site-branding -->

				<nav id="site-navigation" class="main-navigation <?php if ( siteorigin_setting( 'navigation_menu_link_hover_underline' ) ) echo 'link-underline' ?>">

					<?php $mega_menu_active = function_exists( 'ubermenu' ) || function_exists( 'max_mega_menu_is_enabled' ) && max_mega_menu_is_enabled( 'menu-1' ); ?>

					<?php if ( siteorigin_setting( 'navigation_header_menu' ) ) wp_nav_menu( array( 'theme_location' => 'menu-1', 'menu_id' => 'primary-menu' ) ); ?>

					<?php if ( function_exists( 'is_woocommerce' ) && siteorigin_setting( 'woocommerce_mini_cart' ) && ! $mega_menu_active ) siteorigin_corp_woocommerce_mini_cart(); ?>

					<?php if ( siteorigin_setting( 'navigation_menu_search' ) && ! $mega_menu_active ) : ?>
						<!-- Search button logo  -->
						<a class="maxbutton" href="#rowform"<span class='mb-text'>GET LEGAL HELP NOW</span></a>
						<!-- <button class="helpbutton" href-"#ContactForm">How can we help?</button>-->
						<!-- <a class="helpbutton" href-"#ContactForm">How can we help?</a>-->
						<div id="mobilenav">
							<span id="thetext2"><?php the_field('initial_consultation_fee'); ?></span>
						<button href="" class="__btn-mobile">	
							<span id="thenumber2"><a href="tel:<?php the_field('phone_number_mobile'); ?>"><?php the_field('phone_number_mobile'); ?></a> </span>
						</button>
						</div>
						<!-- Search button logo End  -->
					<?php endif; ?>
					
					<!-- CTA PHONE  -->
					<!-- CTA PHONE END -->
					<?php if ( siteorigin_setting( 'navigation_header_menu' ) && siteorigin_setting( 'navigation_mobile_menu' ) && ! $mega_menu_active ) : ?>
						<a href="#menu" id="mobile-menu-button">
							<?php siteorigin_corp_display_icon( 'menu' ); ?>
							<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'siteorigin-corp' ); ?></span>
						</a>
					<?php endif; ?>

				</nav><!-- #site-navigation -->

				<?php if ( siteorigin_setting( 'navigation_menu_search' ) ) : ?>
					<div id="fullscreen-search">
						<div class="corp-container">
							<span><?php esc_html_e( 'Type and press enter to search', 'siteorigin-corp' ); ?></span>
							<form id="fullscreen-search-form" method="get" action="<?php echo esc_url( site_url() ) ?>">
								<input type="search" name="s" placeholder="" aria-label="<?php esc_attr_e( 'Search for', 'siteorigin-corp' ); ?>" value="<?php echo get_search_query() ?>" />
								<!-- Search  button -->

								<!-- Search  button -->
							</form>
						</div>
						<!-- Search close button -->
						<button id="search-close-button" class="search-close-button" aria-label="<?php esc_attr_e( 'Close search', 'siteorigin-corp' ); ?>">
							<span class="close"><?php siteorigin_corp_display_icon( 'close' ); ?></span>
						</button>
						<!-- Search close end -->
					</div><!-- #header-search -->
				<?php endif; ?>

			</div><!-- .site-header-inner -->

		</div><!-- .corp-container -->

	</header><!-- #masthead -->

	<?php do_action( 'siteorigin_corp_content_before' ); ?>

	<div id="content" class="site-content">

		<div class="corp-container">

			<?php do_action( 'siteorigin_corp_content_top' ); ?>
