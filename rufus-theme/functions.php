<?php
defined('ABSPATH') || exit;

// ─── Enqueue assets ───────────────────────────────────────────────────────────
function rufus_enqueue_assets() {
    wp_enqueue_style('rufus-main', get_template_directory_uri() . '/assets/css/styles.css', [], '1.0.0');
    wp_enqueue_style('rufus-fonts', 'https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Quicksand:wght@500;600;700&display=swap', [], null);
    wp_enqueue_script('rufus-menu', get_template_directory_uri() . '/assets/js/menu.js', [], '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'rufus_enqueue_assets');

// ─── Theme supports ───────────────────────────────────────────────────────────
function rufus_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_image_size('dog-portrait', 600, 600, true);
    add_image_size('dog-gallery', 800, 600, true);

    register_nav_menus([
        'primary' => __('Primary Menu', 'rufus'),
    ]);
}
add_action('after_setup_theme', 'rufus_setup');

// ─── Custom Post Type: Dog ────────────────────────────────────────────────────
function rufus_register_cpts() {
    register_post_type('dog', [
        'labels' => [
            'name'               => __('Dogs', 'rufus'),
            'singular_name'      => __('Dog', 'rufus'),
            'add_new'            => __('Add New Dog', 'rufus'),
            'add_new_item'       => __('Add New Dog', 'rufus'),
            'edit_item'          => __('Edit Dog', 'rufus'),
            'new_item'           => __('New Dog', 'rufus'),
            'view_item'          => __('View Dog', 'rufus'),
            'search_items'       => __('Search Dogs', 'rufus'),
            'not_found'          => __('No dogs found', 'rufus'),
            'menu_name'          => __('Dogs', 'rufus'),
        ],
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => ['slug' => 'profiles'],
        'show_in_rest'  => true,
        'supports'      => ['title', 'thumbnail', 'excerpt'],
        'menu_icon'     => 'dashicons-pets',
        'menu_position' => 5,
    ]);

    register_post_type('drop', [
        'labels' => [
            'name'          => __('DROPs', 'rufus'),
            'singular_name' => __('DROP', 'rufus'),
            'add_new'       => __('Add New DROP', 'rufus'),
            'add_new_item'  => __('Add New DROP', 'rufus'),
            'edit_item'     => __('Edit DROP', 'rufus'),
            'menu_name'     => __('DROPs', 'rufus'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => ['slug' => 'drops'],
        'show_in_rest'  => true,
        'supports'      => ['title', 'thumbnail'],
        'menu_icon'     => 'dashicons-car',
        'menu_position' => 6,
    ]);
}
add_action('init', 'rufus_register_cpts');

// ─── ACF Field Groups ─────────────────────────────────────────────────────────
function rufus_register_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) return;

    // ── Dog fields ────────────────────────────────────────────────────────────
    acf_add_local_field_group([
        'key'      => 'group_dog_settings',
        'title'    => 'Dog Settings',
        'fields'   => [
            [
                'key'           => 'field_dog_active',
                'label'         => 'Active (show on site)',
                'name'          => 'dog_active',
                'type'          => 'true_false',
                'default_value' => 1,
                'ui'            => 1,
            ],
            [
                'key'   => 'field_dog_sort_order',
                'label' => 'Sort Order',
                'name'  => 'dog_sort_order',
                'type'  => 'number',
                'default_value' => 1,
                'instructions' => 'Lower number = shown first',
            ],
            [
                'key'           => 'field_dog_portrait',
                'label'         => 'Portrait Photo',
                'name'          => 'dog_portrait',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'dog-portrait',
            ],
            [
                'key'           => 'field_dog_gallery',
                'label'         => 'Gallery Photos',
                'name'          => 'dog_gallery',
                'type'          => 'gallery',
                'return_format' => 'array',
                'preview_size'  => 'dog-gallery',
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'dog']]],
        'position' => 'normal',
    ]);

    acf_add_local_field_group([
        'key'    => 'group_dog_donation',
        'title'  => 'Donation Progress',
        'fields' => [
            [
                'key'          => 'field_dog_target',
                'label'        => 'Nutrition Target',
                'name'         => 'dog_target',
                'type'         => 'number',
                'default_value'=> 85,
                'min'          => 1,
                'instructions' => 'Total nutrition units needed per month',
            ],
            [
                'key'          => 'field_dog_raised',
                'label'        => 'Nutrition Raised',
                'name'         => 'dog_raised',
                'type'         => 'number',
                'default_value'=> 0,
                'min'          => 0,
                'instructions' => 'Update this manually after each DROP or payment batch',
            ],
            [
                'key'         => 'field_dog_sumup_6',
                'label'       => 'SumUp Link — 6 Nutrition',
                'name'        => 'dog_sumup_6',
                'type'        => 'url',
            ],
            [
                'key'         => 'field_dog_sumup_14',
                'label'       => 'SumUp Link — 14 Nutrition',
                'name'        => 'dog_sumup_14',
                'type'        => 'url',
            ],
            [
                'key'         => 'field_dog_sumup_60',
                'label'       => 'SumUp Link — 60 Nutrition',
                'name'        => 'dog_sumup_60',
                'type'        => 'url',
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'dog']]],
        'position' => 'normal',
    ]);

    acf_add_local_field_group([
        'key'    => 'group_dog_ge',
        'title'  => 'Georgian Content (მთავარი)',
        'fields' => [
            ['key' => 'field_dog_name_ge',         'label' => 'Name (GE)',         'name' => 'dog_name_ge',         'type' => 'text'],
            ['key' => 'field_dog_subtitle_ge',      'label' => 'Subtitle (GE)',     'name' => 'dog_subtitle_ge',     'type' => 'text'],
            ['key' => 'field_dog_status_ge',        'label' => 'Status (GE)',       'name' => 'dog_status_ge',       'type' => 'text'],
            [
                'key'        => 'field_dog_facts_ge',
                'label'      => 'Facts (GE)',
                'name'       => 'dog_facts_ge',
                'type'       => 'repeater',
                'button_label' => 'Add Fact',
                'sub_fields' => [
                    ['key' => 'field_dog_fact_ge_text', 'label' => 'Fact', 'name' => 'fact', 'type' => 'text'],
                ],
            ],
            ['key' => 'field_dog_story_title_ge', 'label' => 'Story Title (GE)', 'name' => 'dog_story_title_ge', 'type' => 'text'],
            [
                'key'        => 'field_dog_story_ge',
                'label'      => 'Story Paragraphs (GE)',
                'name'       => 'dog_story_ge',
                'type'       => 'repeater',
                'button_label' => 'Add Paragraph',
                'sub_fields' => [
                    ['key' => 'field_dog_story_ge_p', 'label' => 'Paragraph', 'name' => 'paragraph', 'type' => 'textarea', 'rows' => 4],
                ],
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'dog']]],
        'position' => 'normal',
    ]);

    acf_add_local_field_group([
        'key'    => 'group_dog_en',
        'title'  => 'English Content',
        'fields' => [
            ['key' => 'field_dog_name_en',        'label' => 'Name (EN)',         'name' => 'dog_name_en',        'type' => 'text'],
            ['key' => 'field_dog_subtitle_en',     'label' => 'Subtitle (EN)',     'name' => 'dog_subtitle_en',    'type' => 'text'],
            ['key' => 'field_dog_status_en',       'label' => 'Status (EN)',       'name' => 'dog_status_en',      'type' => 'text'],
            [
                'key'        => 'field_dog_facts_en',
                'label'      => 'Facts (EN)',
                'name'       => 'dog_facts_en',
                'type'       => 'repeater',
                'button_label' => 'Add Fact',
                'sub_fields' => [
                    ['key' => 'field_dog_fact_en_text', 'label' => 'Fact', 'name' => 'fact', 'type' => 'text'],
                ],
            ],
            ['key' => 'field_dog_story_title_en', 'label' => 'Story Title (EN)', 'name' => 'dog_story_title_en', 'type' => 'text'],
            [
                'key'        => 'field_dog_story_en',
                'label'      => 'Story Paragraphs (EN)',
                'name'       => 'dog_story_en',
                'type'       => 'repeater',
                'button_label' => 'Add Paragraph',
                'sub_fields' => [
                    ['key' => 'field_dog_story_en_p', 'label' => 'Paragraph', 'name' => 'paragraph', 'type' => 'textarea', 'rows' => 4],
                ],
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'dog']]],
        'position' => 'normal',
    ]);

    acf_add_local_field_group([
        'key'    => 'group_dog_sk',
        'title'  => 'Slovak Content',
        'fields' => [
            ['key' => 'field_dog_name_sk',        'label' => 'Name (SK)',         'name' => 'dog_name_sk',        'type' => 'text'],
            ['key' => 'field_dog_subtitle_sk',     'label' => 'Subtitle (SK)',     'name' => 'dog_subtitle_sk',    'type' => 'text'],
            ['key' => 'field_dog_status_sk',       'label' => 'Status (SK)',       'name' => 'dog_status_sk',      'type' => 'text'],
            [
                'key'        => 'field_dog_facts_sk',
                'label'      => 'Facts (SK)',
                'name'       => 'dog_facts_sk',
                'type'       => 'repeater',
                'button_label' => 'Add Fact',
                'sub_fields' => [
                    ['key' => 'field_dog_fact_sk_text', 'label' => 'Fact', 'name' => 'fact', 'type' => 'text'],
                ],
            ],
            ['key' => 'field_dog_story_title_sk', 'label' => 'Story Title (SK)', 'name' => 'dog_story_title_sk', 'type' => 'text'],
            [
                'key'        => 'field_dog_story_sk',
                'label'      => 'Story Paragraphs (SK)',
                'name'       => 'dog_story_sk',
                'type'       => 'repeater',
                'button_label' => 'Add Paragraph',
                'sub_fields' => [
                    ['key' => 'field_dog_story_sk_p', 'label' => 'Paragraph', 'name' => 'paragraph', 'type' => 'textarea', 'rows' => 4],
                ],
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'dog']]],
        'position' => 'normal',
    ]);

    // ── DROP fields ───────────────────────────────────────────────────────────
    acf_add_local_field_group([
        'key'    => 'group_drop',
        'title'  => 'DROP Details',
        'fields' => [
            [
                'key'          => 'field_drop_label',
                'label'        => 'Label',
                'name'         => 'drop_label',
                'type'         => 'text',
                'placeholder'  => 'Drop 02',
                'instructions' => 'Used as gallery filter label',
            ],
            [
                'key'           => 'field_drop_date',
                'label'         => 'Delivery Date',
                'name'          => 'drop_date',
                'type'          => 'date_picker',
                'display_format'=> 'd/m/Y',
                'return_format' => 'Y-m-d',
            ],
            [
                'key'   => 'field_drop_shelter',
                'label' => 'Shelter Name',
                'name'  => 'drop_shelter',
                'type'  => 'text',
            ],
            [
                'key'          => 'field_drop_kg',
                'label'        => 'KG Delivered',
                'name'         => 'drop_kg',
                'type'         => 'number',
                'step'         => '0.1',
                'instructions' => 'Real kilograms delivered — shown in public report',
            ],
            [
                'key'          => 'field_drop_nutrition',
                'label'        => 'Nutrition Count',
                'name'         => 'drop_nutrition',
                'type'         => 'number',
                'instructions' => 'Auto: kg ÷ 0.15. Or enter manually.',
            ],
            [
                'key'   => 'field_drop_report',
                'label' => 'Report Text',
                'name'  => 'drop_report',
                'type'  => 'wysiwyg',
                'tabs'  => 'all',
            ],
            [
                'key'           => 'field_drop_photos',
                'label'         => 'Delivery Photos',
                'name'          => 'drop_photos',
                'type'          => 'gallery',
                'return_format' => 'array',
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'drop']]],
        'position' => 'normal',
    ]);
}
add_action('acf/init', 'rufus_register_acf_fields');

// ─── Helper: get current language ─────────────────────────────────────────────
function rufus_lang(): string {
    if (function_exists('pll_current_language')) {
        return pll_current_language() ?: 'ge';
    }
    return 'ge';
}

// ─── Helper: get dog field by current language ────────────────────────────────
function rufus_dog_field(string $field, int $post_id = 0): string {
    $lang = rufus_lang();
    $val  = get_field("dog_{$field}_{$lang}", $post_id ?: get_the_ID());
    if (empty($val) && $lang !== 'ge') {
        $val = get_field("dog_{$field}_ge", $post_id ?: get_the_ID());
    }
    return (string) ($val ?? '');
}

// ─── Helper: donation progress percent ────────────────────────────────────────
function rufus_dog_progress(int $post_id = 0): array {
    $id     = $post_id ?: get_the_ID();
    $target = (int) get_field('dog_target', $id) ?: 85;
    $raised = (int) get_field('dog_raised', $id);
    $pct    = $target > 0 ? min(100, round(($raised / $target) * 100)) : 0;
    return ['target' => $target, 'raised' => $raised, 'percent' => $pct];
}

// ─── Helper: language switcher URLs ───────────────────────────────────────────
function rufus_lang_url(string $lang): string {
    if (function_exists('pll_get_post') && function_exists('pll_get_term')) {
        $id = pll_get_post(get_the_ID(), $lang);
        if ($id) return get_permalink($id);
    }
    return home_url('/');
}
