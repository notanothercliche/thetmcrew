<?php
get_header();
?>
<?php // Close the archive wrapper opened by the theme header so this grid is not nested inside an extra container. ?>
</div><!-- .col-sm-12 opened in header.php -->
</div><!-- .row opened in header.php -->
</div><!-- .container opened in header.php -->
<div id="page-wrapper" class="crew-dogs-archive">
    <div class="container crew-dogs-container">
        <?php
        $render_dog_section = function($title, $terms, $empty_message = '') {
            $query = new WP_Query([
                'post_type'           => 'meet-the-seniors',
                'post_status'         => 'publish',
                'posts_per_page'      => -1,
                'orderby'             => 'title',
                'order'               => 'ASC',
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true,
                'tax_query'           => [
                    [
                        'taxonomy' => 'dog_status',
                        'field'    => 'slug',
                        'terms'    => $terms,
                        'operator' => 'IN',
                    ],
                ],
            ]);

            if (!$query->have_posts()) {
                if ($empty_message) {
                    echo '<h1 class="text-center" style="margin-bottom:1.5rem">' . esc_html($title) . '</h1>';
                    echo '<p class="text-center">' . esc_html($empty_message) . '</p>';
                }
                wp_reset_postdata();
                return;
            }
            ?>
            <h1 class="text-center" style="margin:1.5rem 0"><?php echo esc_html($title); ?></h1>
            <div class="crew-dog-grid" style="margin-bottom:3rem">
                <?php while ($query->have_posts()): $query->the_post();
                    $post_id = get_the_ID();
                    $age_text = function_exists('crew_get_dog_age_display') ? crew_get_dog_age_display($post_id) : get_post_meta($post_id, 'age', true);
                    $age_text = function_exists('crew_get_clean_display_value') ? crew_get_clean_display_value($age_text) : trim((string) $age_text);
                    $gender = get_post_meta($post_id, 'gender', true);
                    $breed_text = function_exists('crew_get_dog_breed_display') ? crew_get_dog_breed_display($post_id) : '';
                    $bits = array_filter([$age_text, $gender]);

                    $first_img_html = function_exists('crew_get_dog_primary_image_html')
                        ? crew_get_dog_primary_image_html($post_id, 'medium_large', ['class' => 'img-fluid w-100 h-100', 'style' => 'object-fit:cover;border-radius:6px 6px 0 0;'])
                        : '';
                    ?>
                    <div class="crew-dog-grid-item">
                        <div class="card h-100 shadow-sm border-0" style="padding-top:0">
                            <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                                <div class="ratio ratio-4x3">
                                    <?php echo $first_img_html ?: '<div class="bg-light w-100 h-100"></div>'; ?>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-1"><?php the_title(); ?></h5>
                                    <p class="card-text text-muted mb-4">
                                        <?php
                                        if ($bits) {
                                            echo esc_html(implode(' • ', $bits));
                                        }
                                        if ($breed_text) {
                                            echo '<br>' . esc_html($breed_text);
                                        }
                                        ?>
                                    </p>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php
            wp_reset_postdata();
        };

        $render_dog_section('Adoptable Dogs', ['adoptable'], 'No adoptable dogs found.');
        $render_dog_section('Available Soon', ['settling-in', 'healing-hopeful']);
        ?>
    </div>
</div>
<?php get_footer(); ?>
