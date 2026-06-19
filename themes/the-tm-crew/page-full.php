<?php
/**
 * Template Name: Page (Full width)
 * Description: Page template full width.
 *
 */

get_header();

the_post();
?>
<div id="titlebar">
    <div class="container">
        <h1 id="titlebar-title" itemprop="headline"><?php the_title(); ?></h1>
    </div><!-- .container -->
</div><!-- titlebar -->
<div id="page-wrapper">
    <div class="container">
        <div id="post-<?php the_ID(); ?>" <?php post_class( 'content' ); ?>>
        	<?php
        		the_content();
        
        		wp_link_pages(
        			array(
        				'before'   => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'the-tm-crew' ) . '">',
        				'after'    => '</nav>',
        				'pagelink' => esc_html__( 'Page %', 'the-tm-crew' ),
        			)
        		);
        		edit_post_link(
        			esc_attr__( 'Edit', 'the-tm-crew' ),
        			'<span class="edit-link">',
        			'</span>'
        		);
        	?>
        </div><!-- /#post-<?php the_ID(); ?> -->    
    </div><!-- .container -->
</div><!-- pagewrapper -->    
<?php get_footer();