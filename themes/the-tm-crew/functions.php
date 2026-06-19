<?php


if ( ! function_exists( 'the_tm_crew_setup_theme' ) ) {

	function the_tm_crew_setup_theme() {

		/**
		 * Set the content width based on the theme's design and stylesheet.
		 *
		 * @since v1.0
		 */
		global $content_width;
		if ( ! isset( $content_width ) ) {
			$content_width = 800;
		}

		// Theme Support.
		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
				'navigation-widgets',
			)
		);

		// Add support for Block Styles.
		add_theme_support( 'wp-block-styles' );
		// Add support for full and wide alignment.
		add_theme_support( 'align-wide' );
		// Add support for Editor Styles.
		add_theme_support( 'editor-styles' );
		// Editor stylesheet (classic editor support).
		add_editor_style( 'style-editor.css' );

		// Default attachment display settings.
		update_option( 'image_default_align', 'none' );
		update_option( 'image_default_link_type', 'none' );
		update_option( 'image_default_size', 'large' );

		// Custom CSS styles of WorPress gallery.
		add_filter( 'use_default_gallery_style', '__return_false' );
	}
	add_action( 'after_setup_theme', 'the_tm_crew_setup_theme' );
}

/**
 * Disable Block Directory
 * https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/filters/editor-filters.md#block-directory
 */
remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
remove_action( 'enqueue_block_editor_assets', 'gutenberg_enqueue_block_editor_assets_block_directory' );


function tm_crew_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	// Deconflict common handles (plugins/old themes).
	wp_dequeue_style( 'bootstrap' );
	wp_dequeue_style( 'bootstrap-css' );
	wp_dequeue_script( 'bootstrap' );
	wp_dequeue_script( 'bootstrap-js' );

	wp_dequeue_style( 'font-awesome' );
	wp_deregister_style( 'font-awesome' );

	// Normalize.css
	wp_enqueue_style(
		'tm-normalize',
		'https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css',
		[],
		'7.0.0'
	);

	// Bootstrap 5.3.8 CSS + JS bundle (includes Popper)
	wp_enqueue_style(
		'tm-bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
		[],
		'5.3.8',
		'all'
	);

	wp_enqueue_script(
		'tm-bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
		[],
		'5.3.8',
		true
	);

	// Google Fonts (front-end)
	wp_enqueue_style(
		'tm-google-fonts',
		'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap',
		[],
		null
	);

	// Font Awesome 6.6.0 (front-end)
	wp_enqueue_style(
		'tm-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css',
		[],
		'6.6.0'
	);

	// Theme stylesheet (cache-bust via filemtime, like Chunkz/Tubz)
	$style_path = get_theme_file_path( 'style.css' );
	wp_enqueue_style(
		'tm-style',
		get_theme_file_uri( 'style.css' ),
		[ 'tm-bootstrap' ],
		file_exists( $style_path ) ? filemtime( $style_path ) : $theme_version,
		'all'
	);

	// WP threaded comments support
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'tm_crew_enqueue_assets', 5 );

if ( function_exists( 'register_nav_menus' ) ) {
	/**
	 * Nav menus.
	 *
	 * @since v1.0
	 *
	 * @return void
	 */
	register_nav_menus(
		array(
			'main-menu'   => 'Main Navigation Menu',
			'footer-menu' => 'Footer Menu',
			'primary' => 'Primary',
		)
	);
}

// Custom Nav Walker: wp_bootstrap_navwalker().
$custom_walker = __DIR__ . '/inc/wp-bootstrap-navwalker.php';
if ( is_readable( $custom_walker ) ) {
	require_once $custom_walker;
}

/**
 * Mobile menu behavior.
 */
function tm_crew_mobile_menu_script() {
	wp_register_script( 'tm-mobile-menu', '', array(), null, true );
	wp_enqueue_script( 'tm-mobile-menu' );

	wp_add_inline_script(
		'tm-mobile-menu',
		"(function(){\n" .
		"  var body = document.body;\n" .
		"  var toggle = document.querySelector('.tm-mobile-menu-toggle');\n" .
		"  var panel = document.getElementById('tm-mobile-menu-panel');\n" .
		"  var overlay = document.getElementById('tm-mobile-menu-overlay');\n" .
		"  var closeButton = document.querySelector('.tm-mobile-menu-close');\n" .
		"  if (!toggle || !panel || !overlay) { return; }\n" .
		"  function openMenu(){\n" .
		"    body.classList.add('tm-mobile-menu-open');\n" .
		"    toggle.classList.add('is-active');\n" .
		"    toggle.setAttribute('aria-expanded', 'true');\n" .
		"    toggle.setAttribute('aria-label', 'Close menu');\n" .
		"    panel.setAttribute('aria-hidden', 'false');\n" .
		"    overlay.hidden = false;\n" .
		"    if (closeButton) { closeButton.focus({preventScroll:true}); }\n" .
		"  }\n" .
		"  function closeMenu(){\n" .
		"    body.classList.remove('tm-mobile-menu-open');\n" .
		"    toggle.classList.remove('is-active');\n" .
		"    toggle.setAttribute('aria-expanded', 'false');\n" .
		"    toggle.setAttribute('aria-label', 'Open menu');\n" .
		"    panel.setAttribute('aria-hidden', 'true');\n" .
		"    overlay.hidden = true;\n" .
		"  }\n" .
		"  toggle.addEventListener('click', function(event){\n" .
		"    event.preventDefault();\n" .
		"    if (body.classList.contains('tm-mobile-menu-open')) { closeMenu(); } else { openMenu(); }\n" .
		"  });\n" .
		"  overlay.addEventListener('click', closeMenu);\n" .
		"  if (closeButton) { closeButton.addEventListener('click', closeMenu); }\n" .
		"  document.addEventListener('keydown', function(event){ if (event.key === 'Escape') { closeMenu(); } });\n" .
		"  panel.addEventListener('click', function(event){ if (event.target.closest('a')) { closeMenu(); } });\n" .
		"})();"
	);
}
add_action( 'wp_enqueue_scripts', 'tm_crew_mobile_menu_script', 20 );
