<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
  <div class="container">
    <nav class="nav">

      <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>"
             alt="<?php bloginfo('name'); ?>"
             style="width:96px;height:auto;">
      </a>

      <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false" type="button">
        <span></span><span></span><span></span>
      </button>

      <div class="nav-links">
        <?php
        $lang   = rufus_lang();
        $home   = home_url('/');

        $nav = [
            'ge' => [
                ['url' => $home,                          'label' => 'მთავარი',       'slug' => ''],
                ['url' => $home . 'how-it-works/',        'label' => 'როგორ მუშაობს', 'slug' => 'how-it-works'],
                ['url' => $home . 'about/',               'label' => 'ჩვენ შესახებ',  'slug' => 'about'],
                ['url' => $home . 'faq/',                 'label' => 'FAQ',           'slug' => 'faq'],
                ['url' => $home . 'gallery/',             'label' => 'გალერეა',       'slug' => 'gallery'],
                ['url' => $home . 'contact/',             'label' => 'კონტაქტი',      'slug' => 'contact'],
            ],
            'en' => [
                ['url' => $home,                          'label' => 'Home',          'slug' => ''],
                ['url' => $home . 'how-it-works/',        'label' => 'How It Works',  'slug' => 'how-it-works'],
                ['url' => $home . 'about/',               'label' => 'About Rufus',   'slug' => 'about'],
                ['url' => $home . 'faq/',                 'label' => 'FAQ',           'slug' => 'faq'],
                ['url' => $home . 'gallery/',             'label' => 'Gallery',       'slug' => 'gallery'],
                ['url' => $home . 'contact/',             'label' => 'Contact',       'slug' => 'contact'],
            ],
            'sk' => [
                ['url' => $home,                          'label' => 'Domov',         'slug' => ''],
                ['url' => $home . 'how-it-works/',        'label' => 'Ako to funguje','slug' => 'how-it-works'],
                ['url' => $home . 'about/',               'label' => 'O Rufusovi',    'slug' => 'about'],
                ['url' => $home . 'faq/',                 'label' => 'FAQ',           'slug' => 'faq'],
                ['url' => $home . 'gallery/',             'label' => 'Galéria',       'slug' => 'gallery'],
                ['url' => $home . 'contact/',             'label' => 'Kontakt',       'slug' => 'contact'],
            ],
        ];

        $current_slug = get_post_field('post_name', get_queried_object_id());
        $items        = $nav[$lang] ?? $nav['ge'];

        foreach ($items as $item) {
            $active = ($current_slug === $item['slug'] || (is_front_page() && $item['slug'] === ''));
            printf(
                '<a href="%s" class="%s">%s</a>',
                esc_url($item['url']),
                $active ? 'active' : '',
                esc_html($item['label'])
            );
        }
        ?>
      </div>

      <?php
      $donate_labels = ['ge' => 'გამოკვებე ცხოველი', 'en' => 'Feed a Dog', 'sk' => 'Nakŕm psa'];
      $donate_label  = $donate_labels[$lang] ?? $donate_labels['ge'];
      ?>
      <div class="language-switcher-clean" aria-label="Language switcher">
        <a href="<?php echo esc_url(rufus_lang_url('sk')); ?>" <?php echo rufus_lang() === 'sk' ? 'class="active-lang"' : ''; ?> title="Slovak">SK</a>
        <a href="<?php echo esc_url(rufus_lang_url('en')); ?>" <?php echo rufus_lang() === 'en' ? 'class="active-lang"' : ''; ?> title="English">EN</a>
        <a href="<?php echo esc_url(rufus_lang_url('ge')); ?>" <?php echo rufus_lang() === 'ge' ? 'class="active-lang"' : ''; ?> title="Georgian">GE</a>
      </div>

      <a href="<?php echo esc_url(home_url('/feed-a-dog/')); ?>" class="btn btn-primary btn-sm nav-cta">
        <?php echo esc_html($donate_label); ?>
      </a>

    </nav>
  </div>
</header>
