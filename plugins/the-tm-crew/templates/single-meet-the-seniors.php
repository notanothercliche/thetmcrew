<?php
get_header();
?>
<?php // Close the single wrapper opened by the theme header so the dog page is not nested inside an extra container. ?>
</div><!-- .col-sm-12 opened in header.php -->
</div><!-- .row opened in header.php -->
</div><!-- .container opened in header.php -->
<?php
while (have_posts()): the_post();
$post_id = get_the_ID();
$cName = get_the_title();

/* ---------------------------------
 * Load Dog Meta into Individual Variables
 * --------------------------------- */
$clean_display     = function($value) {
    if (function_exists('crew_get_clean_display_value')) {
        return crew_get_clean_display_value($value);
    }

    $value = trim((string) $value);
    return stripos($value, 'select') === 0 ? '' : $value;
};

$age_display       = $clean_display(function_exists('crew_get_dog_age_display') ? crew_get_dog_age_display($post_id) : get_post_meta($post_id, 'age', true));
$gender            = $clean_display(get_post_meta($post_id, 'gender', true));
$size              = $clean_display(get_post_meta($post_id, 'size', true));
$coat_length       = $clean_display(get_post_meta($post_id, 'coat_length', true));
$location          = $clean_display(get_post_meta($post_id, 'location', true));
$color             = $clean_display(get_post_meta($post_id, 'color', true));
$description       = trim((string) get_post_meta($post_id, 'description', true));
$description_plain = trim(wp_strip_all_tags(strip_shortcodes($description)));
if (stripos($description_plain, 'select') === 0 || strtolower($description_plain) === 'unknown') {
    $description = '';
}
$breed_display     = $clean_display(function_exists('crew_get_dog_breed_display') ? crew_get_dog_breed_display($post_id) : '');
$breed_for_title   = $breed_display ?: 'dog';
$energy_display    = $clean_display(function_exists('crew_get_dog_energy_display') ? crew_get_dog_energy_display($post_id) : '');

$fit_value = function($field) use ($post_id, $clean_display) {
    if (function_exists('crew_get_fit_value')) {
        return crew_get_fit_value($post_id, $field);
    }

    return $clean_display(get_post_meta($post_id, $field, true));
};

$show_fit_value = function($value) use ($clean_display) {
    $value = $clean_display($value);
    return $value && $value !== 'Unknown';
};

$tags = function_exists('crew_get_public_personality_tags') ? crew_get_public_personality_tags($post_id) : get_post_meta($post_id, 'tags', true);
$tags = is_array($tags) ? $tags : [];

$basic_details = array_filter([
    'Weight'      => $size ? $size . ' pounds' : '',
    'Coat Length' => $coat_length,
    'Color'       => $color,
    'Location'    => $location,
    'Energy Level'=> $energy_display,
]);

$compatibility_details = [
    'Good With Dogs' => $fit_value('good_with_dogs'),
    'Good With Cats' => $fit_value('good_with_cats'),
    'Good With Kids' => $fit_value('good_with_kids'),
];

$care_details = [
    'House Trained'   => $fit_value('house_trained'),
    'Crate Trained'   => $fit_value('crate_trained'),
    'Good on Leash'   => $fit_value('good_on_leash'),
    'Spayed/Neutered' => $fit_value('spayed_neutered'),
    'Shots Current'   => $fit_value('shots_current'),
    'Special Needs'   => $fit_value('special_needs'),
];

/* ---------------------------------
 * Gallery Images for Carousel
 * --------------------------------- */
$gallery_ids = get_post_meta($post_id, 'gallery', true);
$gallery_ids = $gallery_ids ? array_filter(explode(',', $gallery_ids)) : [];

$cPhotos = [];
if ($gallery_ids) {
    foreach ($gallery_ids as $id) {
        $url = wp_get_attachment_url((int) $id);
        if ($url) {
            $cPhotos[] = $url;
        }
    }
} elseif (has_post_thumbnail()) {
    $cPhotos[] = get_the_post_thumbnail_url($post_id, 'large');
}

$quick_facts = array_filter([$age_display, $gender, $breed_display]);
?>

<script>
document.title = 'Meet <?php echo esc_js($cName); ?>! Adopt this <?php echo esc_js($breed_for_title); ?> from the TM Crew Senior Dog Sanctuary';
</script>

<style>
@media (min-width: 768px) {
    .dog-mobile-title,
    .dog-mobile-description,
    .dog-mobile-actions,
    .dog-mobile-bottom-actions {
        display: none !important;
    }
}
@media (max-width: 767.98px) {
    .dog-desktop-content {
        display: none !important;
    }
    .single-dog-page .dog-side-content {
        width: 100%;
        max-width: 100%;
    }
    .single-dog-page #myCarousel {
        margin-bottom: 1.25rem !important;
    }
    .single-dog-page .dog-mobile-title {
        margin: 0 0 0.75rem;
        text-align: center;
    }
    .single-dog-page .dog-mobile-actions {
        margin: 0 0 1rem;
        text-align: center;
    }
    .single-dog-page .dog-mobile-actions .btn {
        width: auto;
        display: inline-block;
    }
    .single-dog-page .dog-mobile-bottom-actions {
        margin: 2rem 0 0;
        text-align: center;
    }
    .single-dog-page .dog-mobile-bottom-actions .btn {
        width: auto;
        display: inline-block;
    }
    .single-dog-page .dog-tags {
        margin-top: 0.75rem;
    }
    .single-dog-page .dog-details {
        margin-bottom: 1.25rem;
    }
    .single-dog-page .dog-mobile-description {
        margin-top: 1.5rem;
    }
}
</style>

<div id="page-wrapper" class="single-dog-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-7 col-sm-12 mb-4 dog-desktop-content">
                <h1 style="margin-top:0">Meet <?php echo esc_html($cName); ?></h1>

                <?php if ($description): ?>
                    <div class="dog-description fs-6 lh-base mb-4">
                        <?php echo wp_kses_post(wpautop($description)); ?>
                    </div>
                <?php endif; ?>

                <?php if (has_term('adoptable', 'dog_status', $post_id)): ?>
                    <a class="btn btn-primary pull-button-right" style="width:unset" href="https://www.thetmcrew.org/adopt/adoption-application/">
                        Adopt <?php echo esc_html($cName); ?>
                    </a>
                <?php endif; ?>

                <?php if (!empty($tags)): ?>
                    <div class="dog-tags mb-4">
                        <strong>Personality:</strong> <?php echo esc_html(implode(', ', $tags)); ?>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="col-lg-4 col-md-5 col-sm-12 dog-side-content">
                <?php if (!empty($cPhotos)): ?>
                    <div id="myCarousel" class="carousel slide mb-3" data-bs-ride="carousel" data-bs-touch="true">
                        <div class="carousel-inner rounded">
                            <?php foreach ($cPhotos as $i => $photo_url): ?>
                                <div class="carousel-item <?php echo ($i === 0) ? 'active' : ''; ?>">
                                    <img class="d-block"
                                         src="<?php echo esc_url($photo_url); ?>"
                                         alt="<?php echo esc_attr($cName); ?> photo <?php echo esc_attr($i + 1); ?>"
                                         data-bs-toggle="modal" data-bs-target="#myModal" data-bs-slide-to="<?php echo esc_attr($i); ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>

                        <div class="carousel-indicators">
                            <?php foreach ($cPhotos as $i => $photo_url): ?>
                                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="<?php echo esc_attr($i); ?>"
                                        class="<?php echo ($i === 0) ? 'active' : ''; ?>" aria-current="<?php echo ($i === 0) ? 'true' : 'false'; ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <h1 class="dog-mobile-title">Meet <?php echo esc_html($cName); ?></h1>

                <?php if (has_term('adoptable', 'dog_status', $post_id) || !empty($tags)): ?>
                    <div class="dog-mobile-actions">
                        <?php if (has_term('adoptable', 'dog_status', $post_id)): ?>
                            <a class="btn btn-primary" href="https://www.thetmcrew.org/adopt/adoption-application/">
                                Adopt <?php echo esc_html($cName); ?>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($tags)): ?>
                            <div class="dog-tags">
                                <strong>Personality:</strong> <?php echo esc_html(implode(', ', $tags)); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($quick_facts): ?>
                    <div style="text-align:center;margin-bottom:1rem"><?php echo esc_html(implode(' • ', $quick_facts)); ?></div>
                <?php endif; ?>

                <div class="dog-details bg-light p-3 rounded">
                    <?php if ($basic_details): ?>
                        <h3 style="margin-top:0">Quick Details</h3>
                        <?php foreach ($basic_details as $label => $value): ?>
                            <div><i class="fa fa-angle-right"></i> <strong><?php echo esc_html($label); ?>:&nbsp;</strong><?php echo esc_html($value); ?></div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (array_filter($compatibility_details, $show_fit_value)): ?>
                        <h3>Compatibility</h3>
                        <?php foreach ($compatibility_details as $label => $value): ?>
                            <?php if ($show_fit_value($value)): ?>
                                <div><i class="fa fa-angle-right"></i> <strong><?php echo esc_html($label); ?>:&nbsp;</strong><?php echo esc_html($value); ?></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (array_filter($care_details, $show_fit_value)): ?>
                        <h3>Care & Training</h3>
                        <?php foreach ($care_details as $label => $value): ?>
                            <?php if ($show_fit_value($value)): ?>
                                <div><i class="fa fa-angle-right"></i> <strong><?php echo esc_html($label); ?>:&nbsp;</strong><?php echo esc_html($value); ?></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if ($description): ?>
                    <div class="dog-mobile-description dog-description fs-6 lh-base">
                        <?php echo wp_kses_post(wpautop($description)); ?>
                    </div>
                <?php endif; ?>

                <?php if (has_term('adoptable', 'dog_status', $post_id)): ?>
                    <div class="dog-mobile-bottom-actions">
                        <a class="btn btn-primary" href="https://www.thetmcrew.org/adopt/adoption-application/">
                            Adopt <?php echo esc_html($cName); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</div>

<?php if (!empty($cPhotos)): ?>
<div class="modal fade" id="myModal" style="--bs-modal-width:100%;max-height:100vh;z-index:10000;">
    <div class="modal-dialog modal-fullscreen-sm-down" style="margin-top:0">
        <div class="modal-content" style="background:transparent;border:none">
            <div class="modal-body p-0">
                <button class="close" type="button" data-bs-dismiss="modal" style="border:none;background:none;position:absolute;z-index:1000;right:10px;top:10px;">
                    <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 5L19 19M5 19L19 5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div id="myGallery" class="carousel slide" data-bs-ride="carousel" data-bs-touch="true" data-interval="false">
                    <div class="carousel-inner">
                        <?php foreach ($cPhotos as $i => $photo_url): ?>
                            <div class="carousel-item <?php echo ($i === 0) ? 'active' : ''; ?>">
                                <img style="max-height:calc(100vh - 3.5rem);width:auto !important;max-width:100%;" src="<?php echo esc_url($photo_url); ?>" alt="<?php echo esc_attr($cName); ?> photo <?php echo esc_attr($i + 1); ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a class="carousel-control-prev" type="button" data-bs-target="#myGallery" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" type="button" data-bs-target="#myGallery" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php endwhile; get_footer(); ?>
