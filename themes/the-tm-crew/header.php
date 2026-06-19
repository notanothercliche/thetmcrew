<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-0JTFE4TK7S"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-0JTFE4TK7S');
</script>    
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<?php wp_head(); ?>
</head>

<?php
	$navbar_scheme   = get_theme_mod( 'navbar_scheme', 'navbar-light bg-light' );
	$navbar_position = get_theme_mod( 'navbar_position', 'static' );

	$search_enabled  = get_theme_mod( 'search_enabled', '1' );
?>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<a href="#main" class="visually-hidden-focusable"><?php esc_html_e( 'Skip to main content', 'the-tm-crew' ); ?></a>

<div id="wi-wrapper">
	<header id="wi-header" class="wi-header header-1" itemscope itemtype="https://schema.org/WPHeader">
		<div id="logo-area">
			<div class="container">
				<div id="wi-logo">
					<h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2025/11/logo_horizontal-1.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"></a></h1>
				</div><!-- #wi-logo -->

				<button class="hamburger hamburger--slider tm-mobile-menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'the-tm-crew' ); ?>" aria-controls="tm-mobile-menu-panel" aria-expanded="false">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
				</button>
			</div><!-- .container -->
		</div><!-- #logo-area -->

		<nav id="wi-mainnav" class="wi-mainnav mainnav-border-fullwidth custom-background" role="navigation" itemscope itemtype="https://schema.org/SiteNavigationElement" style="border-top: 1px solid #eaeaea; border-bottom: 1px solid #eaeaea ">
			<div class="container">
				<div class="menu sf-js-enabled sf-arrows" style="touch-action: pan-y;">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'main-menu',
							'depth'          => 2,
							'container'      => false,
							'menu_class'     => 'navbar-nav ms-auto',
							'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
							'walker'         => new WP_Bootstrap_Navwalker(),
						)
					);
					?>
				</div><!-- .menu -->
			</div><!-- .container -->
		</nav><!-- #wi-mainnav -->

		<div id="tm-mobile-menu-overlay" class="tm-mobile-menu-overlay" hidden></div>
		<aside id="tm-mobile-menu-panel" class="tm-mobile-menu-panel" aria-hidden="true" aria-label="<?php esc_attr_e( 'Mobile menu', 'the-tm-crew' ); ?>">
			<div class="tm-mobile-menu-header">
				<span class="tm-mobile-menu-title"><?php esc_html_e( 'Menu', 'the-tm-crew' ); ?></span>
				<button class="tm-mobile-menu-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'the-tm-crew' ); ?>">&times;</button>
			</div>
			<nav class="tm-mobile-menu-nav" role="navigation" aria-label="<?php esc_attr_e( 'Mobile navigation', 'the-tm-crew' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'main-menu',
						'depth'          => 2,
						'container'      => false,
						'menu_class'     => 'tm-mobile-menu-list',
						'menu_id'        => 'tm-mobile-menu',
						'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
						'walker'         => new WP_Bootstrap_Navwalker(),
					)
				);
				?>
			</nav>
		</aside>

		<div id="mainnav-height"></div>
	</header>

	<main id="main" <?php if ( isset( $navbar_position ) && 'fixed_top' === $navbar_position ) : echo ' style="padding-top: 100px;"'; elseif ( isset( $navbar_position ) && 'fixed_bottom' === $navbar_position ) : echo ' style="padding-bottom: 100px;"'; endif; ?>>
		<?php
			if ( is_single() || is_archive() ) :
		?>
			<div class="container">
				<div class="row">
					<div class="col-sm-12">
		<?php 	endif; 		?>
