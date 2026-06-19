<?php
/**
 * Template Name: Blog Index
 * Description: The template for displaying the Blog index /blog.
 *
 * @package The_TM_Crew
 */

get_header();

// Fallback to current page ID if page_for_posts isn't set in Settings > Reading
$page_id = get_option( 'page_for_posts' ) ? get_option( 'page_for_posts' ) : get_the_ID();
?>

<div id="titlebar">
    <div class="container">
        <h1 id="titlebar-title" itemprop="headline">Adventures of the TM Crew</h1>
    </div></div>

<div id="page-wrapper">
    <div class="container">
        
        <?php if ( $page_id ) : ?>
            <div class="blog-page-content">
                <?php
                    // Display the content assigned to the blog page in the block editor
                    echo apply_filters( 'the_content', get_post_field( 'post_content', $page_id ) );

                    edit_post_link( __( 'Edit', 'the-tm-crew' ), '<span class="edit-link">', '</span>', $page_id );
                ?>
            </div>
        <?php endif; ?>

        <main id="main" class="site-main" role="main">
            <?php
            if ( have_posts() ) :

                /* * Expects a file named 'loop.php' or 'template-parts/loop.php'.
                 * Adjust to 'template-parts/content', 'archive' if your theme structure differs.
                 */
                get_template_part( 'loop' );

                // Include standard archive pagination below the post loop
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( '&laquo; Prev', 'the-tm-crew' ),
                    'next_text' => __( 'Next &raquo;', 'the-tm-crew' ),
                ) );

            else :
                
                echo '<p>' . esc_html__( 'No senior pups stories found yet!', 'the-tm-crew' ) . '</p>';

            endif;
            ?>
        </main>

    </div></div><?php
get_footer();