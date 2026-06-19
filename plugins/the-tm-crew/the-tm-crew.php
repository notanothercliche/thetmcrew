<?php
/**
 * Plugin Name: The TM Crew
 * Description: Manage Adoptable Dogs manually. Applications & Messages are handled by the companion TM Crew Applications plugin.
 * Version: 2.0
 * Author: Not Another Cliche
 * Author URI: https://www.notanothercliche.com/
 */

if (!defined('ABSPATH')) exit;

/* ---------------------------------
 * 1. Admin Menu
 * --------------------------------- */
add_action('admin_menu', function() {
    // Main Menu
    add_menu_page(
        'The TM Crew', 
        'The TM Crew', 
        'manage_options', 
        'the-tm-crew', 
        'the_tm_crew_dashboard', 
        'dashicons-heart', 
        5
    );

    // Dogs Submenus
    add_submenu_page(
        'the-tm-crew', 
        'All Dogs', 
        'All Dogs', 
        'edit_posts', 
        'edit.php?post_type=meet-the-seniors'
    );
    add_submenu_page(
        'the-tm-crew', 
        'Add Dog', 
        'Add Dog', 
        'edit_posts', 
        'post-new.php?post_type=meet-the-seniors'
    );
    
});

function the_tm_crew_dashboard() {
    echo '<div class="wrap"><h1>🐾 The TM Crew</h1><p>Manage your Adoptable Dogs and Applications here.</p></div>';
}

/* ---------------------------------
 * 2. Register Post Type: Dogs
 * --------------------------------- */
add_action('init', function() {
    register_post_type('meet-the-seniors', [
        'label' => 'Meet the Seniors',
        'labels' => [
            'name'          => 'Meet the Seniors',
            'singular_name' => 'Senior',
            'add_new_item'  => 'Add New Dog',
            'edit_item'     => 'Edit Dog',
            'new_item'      => 'New Dog',
            'view_item'     => 'View Dog',
        ],
        'public'       => true,
        'show_in_menu' => false, // Hidden from top level, accessed via 'The TM Crew'
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => ['title', 'editor', 'thumbnail', 'custom-fields'],
        // SEO Friendly URL: /adopt/available-dogs/dog-name
        'rewrite'      => ['slug' => 'adopt/available-dogs', 'with_front' => false],
    ]);
});

// Remove default editor (we use custom meta boxes)
add_action('init', function () { remove_post_type_support('meet-the-seniors', 'editor'); }, 20);
add_filter('use_block_editor_for_post_type', function ($use_block_editor, $post_type) {
    return ($post_type === 'meet-the-seniors') ? false : $use_block_editor;
}, 10, 2);

/* ---------------------------------
 * 3. Uninstall / Reset Logic
 * --------------------------------- */
register_uninstall_hook(__FILE__, 'the_tm_crew_uninstall_logic');

function the_tm_crew_uninstall_logic() {
    // Force delete all Dogs when plugin is deleted
    $dogs = get_posts([ 
        'post_type'   => 'meet-the-seniors', 
        'numberposts' => -1, 
        'post_status' => 'any' 
    ]);
    foreach ($dogs as $dog) {
        wp_delete_post($dog->ID, true);
    }
}

/* ---------------------------------
 * 4. Dog Status Taxonomy
 * --------------------------------- */
add_action('init', function() {
    register_taxonomy('dog_status', ['meet-the-seniors'], [
        'labels' => [
            'name'          => 'Dog Status',
            'singular_name' => 'Dog Status',
            'menu_name'     => 'Status',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'dog-status','with_front'=>false],
    ]);
});

// Seed default terms
register_activation_hook(__FILE__, function() {
    if (!term_exists('Dog Status', 'dog_status')) {
        $defaults = [
            'settling-in'     => 'Settling In',
            'healing-hopeful' => 'Healing & Hopeful',
            'adoptable'       => 'Adoptable',
            'adopted'         => 'Adopted',
        ];
        foreach ($defaults as $slug => $name) {
            if (!term_exists($name, 'dog_status')) {
                wp_insert_term($name, 'dog_status', ['slug' => $slug]);
            }
        }
    }
});


/* ---------------------------------
 * 5. Dog Helpers
 * --------------------------------- */
function crew_get_age_range_options() {
    return [
        ''             => 'Select Age Range',
        'puppy'        => 'Puppy: Under 1 Year',
        'young'        => 'Young: 1 to 3 Years',
        'adult'        => 'Adult: 4 to 7 Years',
        'senior'       => 'Senior: 8 to 10 Years',
        'super_senior' => 'Super Senior: 11+ Years',
        'unknown'      => 'Age Unknown',
    ];
}

function crew_get_clean_display_value($value) {
    $value = trim((string) $value);

    if ($value === '') {
        return '';
    }

    if (stripos($value, 'select') === 0) {
        return '';
    }

    if (in_array(strtolower($value), ['unknown', '- select status -'], true)) {
        return '';
    }

    return $value;
}

function crew_get_age_range_label($value) {
    if ($value === '' || $value === null) {
        return '';
    }

    $options = crew_get_age_range_options();
    return crew_get_clean_display_value($options[$value] ?? '');
}

function crew_get_dog_age_display($post_id) {
    $age_range = get_post_meta($post_id, 'age_range', true);
    $range_label = crew_get_age_range_label($age_range);

    if ($range_label) {
        return $range_label;
    }

    $legacy_age = crew_get_clean_display_value(get_post_meta($post_id, 'age', true));

    if ($legacy_age === '') {
        return '';
    }

    if (is_numeric($legacy_age)) {
        $age_number = (float) $legacy_age;
        $clean_age = floor($age_number) === $age_number ? (string) (int) $age_number : rtrim(rtrim((string) $age_number, '0'), '.');
        return $clean_age === '1' ? '1 Year Old' : $clean_age . ' Years Old';
    }

    return $legacy_age;
}

function crew_get_dog_breed_display($post_id) {
    $breeds = get_post_meta($post_id, 'breeds', true);
    $breeds = is_array($breeds) ? $breeds : [];
    $other_breed = trim((string) get_post_meta($post_id, 'other_breed', true));

    if (in_array('Other', $breeds, true) && $other_breed) {
        $breeds = array_map(function($breed) use ($other_breed) {
            return $breed === 'Other' ? $other_breed : $breed;
        }, $breeds);
    }

    $breeds = array_filter(array_map('trim', $breeds));
    return implode(', ', $breeds);
}

function crew_get_breed_options() {
    return [
        'Unknown',
        'Mixed Breed',
        'American Bulldog',
        'American Bully',
        'American Pit Bull Terrier',
        'Pit Bull Terrier',
        'American Staffordshire Terrier',
        'Australian Cattle Dog',
        'Australian Shepherd',
        'Beagle',
        'Belgian Malinois',
        'Bichon Frise',
        'Border Collie',
        'Boston Terrier',
        'Boxer',
        'Bulldog',
        'Bull Terrier',
        'Bullmastiff',
        'Cane Corso',
        'Catahoula Leopard Dog',
        'Chihuahua',
        'Chihuahua Mix',
        'Cockapoo',
        'Cocker Spaniel',
        'Corgi',
        'Dachshund',
        'Doberman Pinscher',
        'Doodle Mix',
        'English Bulldog',
        'French Bulldog',
        'German Shepherd Dog',
        'German Shorthaired Pointer',
        'Golden Retriever',
        'Goldendoodle',
        'Great Dane',
        'Great Pyrenees',
        'Havanese',
        'Jack Russell Terrier',
        'Jindo',
        'Labrador Retriever',
        'Labradoodle',
        'Lhasa Apso',
        'Maltese',
        'Mastiff',
        'Miniature Pinscher',
        'Miniature Schnauzer',
        'Pomeranian',
        'Poodle',
        'Poodle Mix',
        'Pug',
        'Rat Terrier',
        'Retriever Mix',
        'Rottweiler',
        'Schnauzer',
        'Shar-Pei',
        'Shepherd Mix',
        'Shih Tzu',
        'Siberian Husky',
        'Staffordshire Bull Terrier',
        'Terrier Mix',
        'Yorkshire Terrier',
    ];
}

function crew_get_personality_tag_options() {
    return [
        'Affectionate',
        'Calm',
        'Couch Potato',
        'Curious',
        'Easygoing',
        'Friendly',
        'Gentle',
        'Independent',
        'Loyal',
        'Playful',
        'Quiet',
        'Silly',
        'Smart',
        'Snuggly',
        'Velcro Dog',
    ];
}

function crew_dog_array_has_label($needle, $values) {
    foreach ((array) $values as $value) {
        if (strcasecmp((string) $needle, (string) $value) === 0) {
            return true;
        }
    }

    return false;
}

function crew_get_public_personality_tags($post_id) {
    $stored = get_post_meta($post_id, 'tags', true);
    $stored = is_array($stored) ? $stored : [];

    $allowed = crew_get_personality_tag_options();
    $moved_to_fit = [
        'Good with Kids',
        'Good With Kids',
        'Good on Leash',
        'Good On Leash',
        'Crate Trained',
        'Low Energy',
        'Athletic',
        'Senior',
    ];

    $clean = [];

    foreach ($stored as $tag) {
        $tag = trim((string) $tag);

        if ($tag === '') {
            continue;
        }

        if (strcasecmp($tag, 'Loves to Play') === 0) {
            $tag = 'Playful';
        }

        if (crew_dog_array_has_label($tag, $moved_to_fit)) {
            continue;
        }

        $matched = '';
        foreach ($allowed as $allowed_tag) {
            if (strcasecmp($tag, $allowed_tag) === 0) {
                $matched = $allowed_tag;
                break;
            }
        }

        $clean[] = $matched ?: $tag;
    }

    return array_values(array_unique($clean));
}

function crew_get_fit_fields() {
    return [
        'Compatibility' => [
            'good_with_dogs' => 'Good With Dogs',
            'good_with_cats' => 'Good With Cats',
            'good_with_kids' => 'Good With Kids',
        ],
        'Training & Home Skills' => [
            'house_trained' => 'House Trained',
            'crate_trained' => 'Crate Trained',
            'good_on_leash' => 'Good on Leash',
        ],
        'Medical & Care' => [
            'spayed_neutered' => 'Spayed/Neutered',
            'shots_current' => 'Shots Current',
            'special_needs' => 'Special Needs',
        ],
    ];
}

function crew_get_fit_field_keys() {
    $keys = [];

    foreach (crew_get_fit_fields() as $fields) {
        $keys = array_merge($keys, array_keys($fields));
    }

    return $keys;
}

function crew_get_fit_options() {
    return [
        'Unknown' => 'Unknown',
        'Yes'     => 'Yes',
        'No'      => 'No',
    ];
}

function crew_get_fit_value($post_id, $field) {
    $value = get_post_meta($post_id, $field, true);

    if ($value !== '') {
        return $value;
    }

    $legacy_tags = get_post_meta($post_id, 'tags', true);
    $legacy_tags = is_array($legacy_tags) ? $legacy_tags : [];

    $fallback_tags = [
        'good_with_kids' => 'Good with Kids',
        'good_on_leash' => 'Good on Leash',
        'crate_trained' => 'Crate Trained',
    ];

    if (isset($fallback_tags[$field]) && crew_dog_array_has_label($fallback_tags[$field], $legacy_tags)) {
        return 'Yes';
    }

    return 'Unknown';
}

function crew_get_energy_level_options() {
    return [
        'unknown'  => 'Unknown',
        'low'      => 'Low Energy',
        'moderate' => 'Moderate Energy',
        'high'     => 'High Energy',
    ];
}

function crew_get_dog_energy_value($post_id) {
    $value = sanitize_key((string) get_post_meta($post_id, 'energy_level', true));
    $options = crew_get_energy_level_options();

    if ($value && isset($options[$value])) {
        return $value;
    }

    $legacy_tags = get_post_meta($post_id, 'tags', true);
    $legacy_tags = is_array($legacy_tags) ? $legacy_tags : [];

    if (crew_dog_array_has_label('Low Energy', $legacy_tags)) {
        return 'low';
    }

    if (crew_dog_array_has_label('Athletic', $legacy_tags)) {
        return 'high';
    }

    return 'unknown';
}

function crew_get_dog_energy_display($post_id) {
    $value = crew_get_dog_energy_value($post_id);
    $options = crew_get_energy_level_options();

    return ($value && $value !== 'unknown') ? ($options[$value] ?? '') : '';
}

/* ---------------------------------
 * 6. Dogs Meta Box (Manual Entry)
 * --------------------------------- */
add_action('add_meta_boxes', function() {
    add_meta_box('dog_details', 'Dog Details', 'crew_render_dog_metabox', 'meet-the-seniors', 'normal', 'high');
});

function crew_render_dog_metabox($post) {
    wp_nonce_field('crew_save_dog', 'crew_dog_nonce');
    $get = fn($key) => get_post_meta($post->ID, $key, true) ?: '';

    $age_opts     = crew_get_age_range_options();
    $coat_opts    = ['Hairless', 'Short', 'Medium', 'Long', 'Wire', 'Curly'];
    $breed_opts   = crew_get_breed_options();
    $tags_opts    = crew_get_personality_tag_options();
    $fit_groups   = crew_get_fit_fields();
    $fit_opts     = crew_get_fit_options();
    $energy_opts  = crew_get_energy_level_options();

    $saved_breeds = (array) get_post_meta($post->ID, 'breeds', true);
    $saved_tags   = crew_get_public_personality_tags($post->ID);
    $energy_value = crew_get_dog_energy_value($post->ID);
?>
<div class="container crew-dog-admin">
    <div class="row">
        <div class="col-sm-12">
            <?php wp_editor($get('description'), 'description', ['textarea_name' => 'description', 'textarea_rows' => 8, 'media_buttons' => false]); ?>

        </div>

        <div class="col-sm-12">
            <hr>
            <h3>Basic Info</h3>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-4">
            <p><label><strong>Color</strong></label><input type="text" name="color" value="<?php echo esc_attr($get('color')); ?>" class="form-control"></p>
            <p><label><strong>Location</strong></label><input type="text" name="location" value="<?php echo esc_attr($get('location')); ?>" class="form-control"></p>

            <p><label><strong>Age Range</strong></label>
                <select name="age_range" class="form-select">
                    <?php foreach ($age_opts as $value => $label): ?>
                        <option value="<?php echo esc_attr($value); ?>" <?php selected($get('age_range'), $value); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </p>

            <p><label><strong>Weight (lbs)</strong></label><input type="number" name="size" class="form-control" min="0" step="1" value="<?php echo esc_attr($get('size')); ?>"></p>

            <p><label><strong>Gender</strong></label><br>
                <?php foreach (['Male', 'Female'] as $opt): ?>
                    <label class="me-3"><input type="radio" name="gender" value="<?php echo esc_attr($opt); ?>" <?php checked($get('gender'), $opt); ?>> <?php echo esc_html($opt); ?></label>
                <?php endforeach; ?>
            </p>

            <p><label><strong>Coat Length</strong></label>
                <select name="coat_length" class="form-select">
                    <option value="">Select Coat Length</option>
                    <?php foreach ($coat_opts as $opt): ?>
                        <option value="<?php echo esc_attr($opt); ?>" <?php selected($get('coat_length'), $opt); ?>><?php echo esc_html($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </p>

            <?php
            $current_slugs = wp_get_post_terms($post->ID, 'dog_status', ['fields' => 'slugs']);
            $current = (!empty($current_slugs)) ? $current_slugs[0] : '';
            $statuses = ['settling-in' => 'Settling In', 'healing-hopeful' => 'Healing & Hopeful', 'adoptable' => 'Adoptable', 'adopted' => 'Adopted'];
            ?>
            <p><label><strong>Status</strong></label>
                <select name="dog_status" class="form-select">
                    <option value="">- Select Status -</option>
                    <?php foreach ($statuses as $slug => $label): ?>
                        <option value="<?php echo esc_attr($slug); ?>" <?php selected($current, $slug); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </p>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-8">
            <p><label><strong>Breed(s)</strong></label><br>
                <span class="description">Select all that apply. Use Other for a specific mix or less common breed.</span>
            </p>
            <div style="columns:3 180px; column-gap:24px; max-height:360px; overflow:auto; padding:8px 10px; border:1px solid #ccd0d4; background:#fff;">
                <?php foreach ($breed_opts as $opt): ?>
                    <label class="d-block" style="break-inside:avoid; display:block; margin:0 0 4px;"><input type="checkbox" name="breeds[]" value="<?php echo esc_attr($opt); ?>" <?php checked(in_array($opt, $saved_breeds, true)); ?>> <?php echo esc_html($opt); ?></label>
                <?php endforeach; ?>
            </div>
            <p style="margin-top:8px;">
                <label><input type="checkbox" name="breeds[]" value="Other" <?php checked(in_array('Other', $saved_breeds, true)); ?>> Other:</label>
                <input type="text" name="other_breed" value="<?php echo esc_attr($get('other_breed')); ?>" class="form-control d-inline-block" style="width:220px; max-width:100%;">
            </p>
        </div>

        <div class="col-sm-12">
            <hr>
            <h3>Adoption Fit</h3>
            <p class="description">Use this section for objective compatibility, training, and medical details. Keep personality traits in the next section.</p>
        </div>

        <?php foreach ($fit_groups as $group_label => $fields): ?>
            <div class="col-sm-12 col-md-6 col-lg-4">
                <p><strong><?php echo esc_html($group_label); ?></strong></p>
                <?php foreach ($fields as $field => $label): ?>
                    <?php $field_value = crew_get_fit_value($post->ID, $field); ?>
                    <p><label><strong><?php echo esc_html($label); ?>:</strong></label><br>
                        <?php foreach ($fit_opts as $value => $option_label): ?>
                            <label class="me-3"><input type="radio" name="<?php echo esc_attr($field); ?>" value="<?php echo esc_attr($value); ?>" <?php checked($field_value, $value); ?>> <?php echo esc_html($option_label); ?></label>
                        <?php endforeach; ?>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <div class="col-sm-12">
            <hr>
            <h3>Personality & Lifestyle</h3>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-4">
            <p><label><strong>Energy Level</strong></label>
                <select name="energy_level" class="form-select">
                    <?php foreach ($energy_opts as $value => $label): ?>
                        <option value="<?php echo esc_attr($value); ?>" <?php selected($energy_value, $value); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </p>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-8">
            <p><strong>Personality Tags</strong><br>
                <?php foreach ($tags_opts as $opt): ?>
                    <label class="me-3"><input type="checkbox" name="tags[]" value="<?php echo esc_attr($opt); ?>" <?php checked(in_array($opt, $saved_tags, true)); ?>> <?php echo esc_html($opt); ?></label><br>
                <?php endforeach; ?>
            </p>
        </div>

        <div class="col-sm-12">
            <hr>
            <h3>Photos</h3>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-4">
            <input type="hidden" name="gallery" id="dog_gallery_input" value="<?php echo esc_attr($get('gallery')); ?>">
            <button type="button" class="button" id="dog_gallery_button">Select Images</button>
            <div id="dog_gallery_preview" class="d-flex flex-wrap gap-2 mt-2">
                <?php
                if ($get('gallery')) {
                    foreach (array_filter(explode(',', $get('gallery'))) as $id) {
                        echo wp_get_attachment_image((int) $id, 'thumbnail', false, ['style' => 'max-width:100px;height:auto;margin:5px;border:1px solid #ccc;border-radius:4px;']);
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php
}

add_action('save_post', function($post_id) {
    if (!isset($_POST['crew_dog_nonce']) || !wp_verify_nonce($_POST['crew_dog_nonce'], 'crew_save_dog')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (get_post_type($post_id) !== 'meet-the-seniors') return;

    // Rich text field.
    if (isset($_POST['description'])) {
        update_post_meta($post_id, 'description', wp_kses_post(wp_unslash($_POST['description'])));
    }

    // Age range replaces exact-year entry. Legacy exact ages are left in place as a fallback.
    if (isset($_POST['age_range'])) {
        $age_range = sanitize_key(wp_unslash($_POST['age_range']));
        $allowed_age_ranges = array_keys(crew_get_age_range_options());
        update_post_meta($post_id, 'age_range', in_array($age_range, $allowed_age_ranges, true) ? $age_range : '');
    }

    // Basic text fields.
    $text_fields = ['gender', 'size', 'coat_length', 'location', 'color', 'other_breed'];
    foreach ($text_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field(wp_unslash($_POST[$field])));
        }
    }

    // Adoption fit fields.
    $allowed_fit_values = array_keys(crew_get_fit_options());
    foreach (crew_get_fit_field_keys() as $field) {
        $value = isset($_POST[$field]) ? sanitize_text_field(wp_unslash($_POST[$field])) : 'Unknown';
        update_post_meta($post_id, $field, in_array($value, $allowed_fit_values, true) ? $value : 'Unknown');
    }

    // Energy level.
    if (isset($_POST['energy_level'])) {
        $energy_level = sanitize_key(wp_unslash($_POST['energy_level']));
        $allowed_energy_levels = array_keys(crew_get_energy_level_options());
        update_post_meta($post_id, 'energy_level', in_array($energy_level, $allowed_energy_levels, true) ? $energy_level : 'unknown');
    }
    // Gallery field as comma-separated attachment IDs.
    if (isset($_POST['gallery'])) {
        $gallery_ids = array_filter(array_map('absint', explode(',', sanitize_text_field(wp_unslash($_POST['gallery'])))));
        update_post_meta($post_id, 'gallery', implode(',', $gallery_ids));
    }

    // Breed array.
    $breeds = isset($_POST['breeds']) ? (array) wp_unslash($_POST['breeds']) : [];
    $breeds = array_map('sanitize_text_field', $breeds);
    update_post_meta($post_id, 'breeds', array_values(array_unique($breeds)));

    // Personality tags only. Compatibility, training, age, and energy are handled by their own fields.
    $submitted_tags = isset($_POST['tags']) ? (array) wp_unslash($_POST['tags']) : [];
    $allowed_tags = crew_get_personality_tag_options();
    $clean_tags = [];

    foreach ($submitted_tags as $tag) {
        $tag = sanitize_text_field($tag);
        if (in_array($tag, $allowed_tags, true)) {
            $clean_tags[] = $tag;
        }
    }

    update_post_meta($post_id, 'tags', array_values(array_unique($clean_tags)));

    // Status taxonomy.
    if (isset($_POST['dog_status'])) {
        $slug = sanitize_title(wp_unslash($_POST['dog_status']));
        $allowed = ['settling-in', 'healing-hopeful', 'adoptable', 'adopted'];
        $terms = ($slug && in_array($slug, $allowed, true)) ? [$slug] : [];
        wp_set_object_terms($post_id, $terms, 'dog_status', false);
    }
});

/* ---------------------------------
 * 7. Shortcodes
 * --------------------------------- */
function crew_get_featured_dog_summary($post_id, $word_limit = 28) {
    $summary = trim((string) get_post_meta($post_id, 'description', true));

    if (!$summary) {
        $summary = get_the_excerpt($post_id);
    }

    if (!$summary) {
        $post = get_post($post_id);
        $summary = $post ? $post->post_content : '';
    }

    $summary = trim(wp_strip_all_tags(strip_shortcodes($summary)));
    $summary = function_exists('crew_get_clean_display_value') ? crew_get_clean_display_value($summary) : $summary;

    return $summary ? wp_trim_words($summary, absint($word_limit), '...') : '';
}

function crew_get_dog_primary_image_html($post_id, $size = 'large', $attrs = []) {
    $gallery = get_post_meta($post_id, 'gallery', true);
    $ids = is_array($gallery) ? $gallery : array_filter(array_map('absint', explode(',', (string) $gallery)));

    if (!empty($ids)) {
        foreach ($ids as $id) {
            $image = wp_get_attachment_image((int) $id, $size, false, $attrs);
            if ($image) {
                return $image;
            }
        }
    }

    if (has_post_thumbnail($post_id)) {
        return get_the_post_thumbnail($post_id, $size, $attrs);
    }

    return '';
}

function crew_render_featured_dog_card($post_id, $args = []) {
    $args = wp_parse_args($args, [
        'kicker'      => 'Featured Dog',
        'button_text' => 'Meet This Dog',
        'word_limit'  => 28,
    ]);

    $clean = function_exists('crew_get_clean_display_value') ? 'crew_get_clean_display_value' : null;
    $age = function_exists('crew_get_dog_age_display') ? crew_get_dog_age_display($post_id) : get_post_meta($post_id, 'age', true);
    $breed = function_exists('crew_get_dog_breed_display') ? crew_get_dog_breed_display($post_id) : '';
    $energy = function_exists('crew_get_dog_energy_display') ? crew_get_dog_energy_display($post_id) : '';
    $age = $clean ? $clean($age) : trim((string) $age);
    $breed = $clean ? $clean($breed) : trim((string) $breed);
    $energy = $clean ? $clean($energy) : trim((string) $energy);
    $summary = crew_get_featured_dog_summary($post_id, $args['word_limit']);
    $tags = function_exists('crew_get_public_personality_tags') ? crew_get_public_personality_tags($post_id) : get_post_meta($post_id, 'tags', true);
    $tags = is_array($tags) ? array_slice(array_filter($tags), 0, 3) : [];
    $meta = array_filter([$age, $breed, $energy]);
    $permalink = get_permalink($post_id);
    $dog_title = get_the_title($post_id);
    $dog_heading = preg_match('/^meet\s+/i', $dog_title) ? $dog_title : sprintf('Meet %s!', rtrim($dog_title, '!'));

    ob_start();
    ?>
    <article class="crew-featured-dog-card">
        <a class="crew-featured-dog-image" href="<?php echo esc_url($permalink); ?>" aria-label="<?php echo esc_attr(sprintf('Meet %s', get_the_title($post_id))); ?>">
            <?php
            echo crew_get_dog_primary_image_html($post_id, 'large', ['loading' => 'lazy']);
            ?>
        </a>
        <div class="crew-featured-dog-body">
            <p class="crew-featured-dog-kicker"><?php echo esc_html($args['kicker']); ?></p>
            <h2 class="crew-featured-dog-name"><a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($dog_heading); ?></a></h2>
            <?php if ($meta): ?>
                <p class="crew-featured-dog-meta"><?php echo esc_html(implode(' • ', $meta)); ?></p>
            <?php endif; ?>
            <?php if ($summary): ?>
                <p class="crew-featured-dog-summary"><?php echo esc_html($summary); ?></p>
            <?php endif; ?>
            <?php if ($tags): ?>
                <ul class="crew-featured-dog-tags">
                    <?php foreach ($tags as $tag): ?>
                        <li><?php echo esc_html($tag); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a class="crew-featured-dog-button" href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($args['button_text']); ?></a>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

add_shortcode('crew_featured_dog', function($atts) {
    $atts = shortcode_atts([
        'terms'       => 'adoptable,settling-in,healing-hopeful',
        'kicker'      => 'Featured Dog',
        'button_text' => 'Meet This Dog',
        'word_limit'  => 28,
    ], $atts, 'crew_featured_dog');

    $terms = array_filter(array_map('sanitize_title', array_map('trim', explode(',', $atts['terms']))));

    $query_args = [
        'post_type'      => 'meet-the-seniors',
        'posts_per_page' => 1,
        'orderby'        => 'rand',
        'post_status'    => 'publish',
    ];

    if ($terms) {
        $query_args['tax_query'] = [[
            'taxonomy' => 'dog_status',
            'field'    => 'slug',
            'terms'    => $terms,
        ]];
    }

    $q = new WP_Query($query_args);

    if (!$q->have_posts()) {
        return '<div class="crew-featured-dog-card crew-featured-dog-empty"><div class="crew-featured-dog-body"><p>No featured dog is available right now.</p></div></div>';
    }

    $q->the_post();
    $html = crew_render_featured_dog_card(get_the_ID(), [
        'kicker'      => $atts['kicker'],
        'button_text' => $atts['button_text'],
        'word_limit'  => $atts['word_limit'],
    ]);
    wp_reset_postdata();

    return $html;
});

add_shortcode('random_transition_dog', function($atts) {
    $atts = shortcode_atts(['terms' => 'settling-in,healing-hopeful'], $atts, 'random_transition_dog');
    return do_shortcode('[crew_featured_dog terms="' . esc_attr($atts['terms']) . '" kicker="Featured Dog" button_text="Meet This Dog"]');
});

/* ---------------------------------
 * 8. Admin Assets
 * --------------------------------- */
add_action('admin_enqueue_scripts', function($hook) {
    global $post;
    if(($hook=='post-new.php'||$hook=='post.php') && $post && $post->post_type=='meet-the-seniors'){
        wp_enqueue_media();
        wp_enqueue_script('crew-dog-admin',plugin_dir_url(__FILE__).'admin/dog-admin.js',['jquery'],null,true);
        wp_enqueue_style('bootstrap-grid','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-grid.min.css');
    }
});

add_action('admin_head', function () {
    $svg = "data:image/svg+xml;base64,PHN2ZyBoZWlnaHQ9IjUxMiIgdmlld0JveD0iMCAwIDY0IDY0IiB3aWR0aD0iNTEyIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxnIGZpbGw9IiNmMGYwZjEiPjxwYXRoIGQ9Im00MC4xIDMzLjUxYTExLjc4IDExLjc4IDAgMCAwIC0xNi4yIDBsLTkuNzcgOS4yNGMtNS42IDUuMDktMS41NiAxNC44MiA2IDE0LjQ0IDQuMS0uMTEgNy40My0yLjIxIDExLjg2LTIuMTMgNC41OS0uMDggOCAxLjc3IDEyLjEyIDIuMTMgNy40My4xNyAxMS4yNy05LjQ1IDUuNzUtMTQuNDR6Ii8+PHBhdGggZD0ibTU2LjkyIDE5LjkzYy0zLjgyLS43NS02Ljc0IDMuNS03LjUgNy4xNi0yLjI4IDExLjMzIDguNyAxMy40OSAxMS4yNyAyLjUgMS4wNS00LjcxLS42MS04Ljk2LTMuNzctOS42NnoiLz48cGF0aCBkPSJtNDAuNzMgMjYuMDVjMy44IDAgNi44OS00LjMyIDYuODktOS42Mi0uMzgtMTIuNzYtMTMuNC0xMi43Ni0xMy43NyAwIDAgNS4zIDMuMDkgOS42MiA2Ljg4IDkuNjJ6Ii8+PHBhdGggZD0ibTE0LjU4IDI3LjA5Yy0uNzUtMy42Ni0zLjY4LTcuOTEtNy41LTcuMTYtNy4wOCAxLjc5LTQuMDggMTYuODggMi44NCAxNi45MiAzLjkyLS4xMyA1LjczLTQuNjggNC42Ni05Ljc2eiIvPjxwYXRoIGQ9Im0yMy4yNyAyNi4wNWMzLjc5IDAgNi44OC00LjMyIDYuODgtOS42Mi0uMzctMTIuNzYtMTMuMzktMTIuNzYtMTMuNzcgMCAwIDUuMyAzLjA5IDkuNjIgNi44OSA5LjYyeiIvPjwvZz48L3N2Zz4=";
    echo "<style>
    #adminmenu #toplevel_page_the-tm-crew .wp-menu-image:before { content: '' !important; }
    #adminmenu #toplevel_page_the-tm-crew .wp-menu-image {
        background-image: url('{$svg}') !important;
        background-size: 20px 20px !important;
        background-repeat: no-repeat !important;
        background-position: center center !important;
        opacity: 1 !important;
    }
    </style>";
});

/* ---------------------------------
 * 9. Template Loader
 * --------------------------------- */
add_filter('template_include', function($template) {
    if(is_singular('meet-the-seniors')){ 
        $custom = plugin_dir_path(__FILE__)."templates/single-meet-the-seniors.php";
        if(file_exists($custom)) return $custom; 
    }
    if(is_post_type_archive('meet-the-seniors')){ 
        $custom = plugin_dir_path(__FILE__)."templates/archive-meet-the-seniors.php";
        if(file_exists($custom)) return $custom; 
    }
    return $template;
});
