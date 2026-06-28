<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();
$labels = [
    'ge' => ['title' => 'ძაღლების პროფილები', 'sub' => 'აირჩიე ძაღლი და დაეხმარე გამჭვირვალედ.', 'donate_btn' => 'დახმარება', 'target' => 'სამიზნე', 'raised' => 'შეგროვდა'],
    'en' => ['title' => 'Dog Profiles',         'sub' => 'Choose a dog and help transparently.',      'donate_btn' => 'Help Now',   'target' => 'Target',    'raised' => 'Raised'],
    'sk' => ['title' => 'Profily psov',          'sub' => 'Vyberte psa a pomôžte transparentne.',      'donate_btn' => 'Pomôžte',    'target' => 'Cieľ',      'raised' => 'Vyzbierané'],
];
$l = $labels[$lang] ?? $labels['ge'];
?>

<section class="page-header">
  <div class="container">
    <h1><?php echo esc_html($l['title']); ?></h1>
    <p><?php echo esc_html($l['sub']); ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php
    $dogs = new WP_Query([
        'post_type'      => 'dog',
        'posts_per_page' => -1,
        'meta_key'       => 'dog_sort_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
        'meta_query'     => [[
            'key'     => 'dog_active',
            'value'   => '1',
            'compare' => '=',
        ]],
    ]);

    if ($dogs->have_posts()) :
        echo '<div class="packs-grid" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.5rem;">';
        while ($dogs->have_posts()) : $dogs->the_post();
            $id       = get_the_ID();
            $name     = rufus_dog_field('name', $id) ?: get_the_title();
            $subtitle = rufus_dog_field('subtitle', $id);
            $status   = rufus_dog_field('status', $id);
            $progress = rufus_dog_progress($id);
            $portrait = get_field('dog_portrait', $id);
            $img_url  = $portrait ? $portrait['url'] : get_template_directory_uri() . '/assets/images/logo.png';
            ?>
            <div class="card" style="padding:0;overflow:hidden;border-radius:28px;">
              <a href="<?php the_permalink(); ?>" style="display:block;text-decoration:none;color:inherit;">
                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($name); ?>"
                     style="width:100%;height:220px;object-fit:cover;">
                <div style="padding:1.25rem 1.35rem 1.5rem;">
                  <?php if ($status) : ?>
                  <span style="font-size:.75rem;font-weight:800;color:var(--primary);background:rgba(232,131,74,.12);padding:.3rem .7rem;border-radius:999px;display:inline-block;margin-bottom:.6rem;">
                    <?php echo esc_html($status); ?>
                  </span>
                  <?php endif; ?>
                  <h3 style="color:var(--rufus-navy);margin-bottom:.3rem;"><?php echo esc_html($name); ?></h3>
                  <?php if ($subtitle) : ?>
                  <p style="font-size:.88rem;margin-bottom:1rem;color:var(--text-medium);"><?php echo esc_html($subtitle); ?></p>
                  <?php endif; ?>
                  <!-- Progress bar -->
                  <div style="margin-bottom:.5rem;display:flex;justify-content:space-between;font-size:.8rem;color:var(--text-medium);">
                    <span><?php echo esc_html($l['raised']); ?>: <strong><?php echo esc_html($progress['raised']); ?></strong></span>
                    <span><?php echo esc_html($l['target']); ?>: <strong><?php echo esc_html($progress['target']); ?></strong></span>
                  </div>
                  <div style="background:rgba(23,16,47,.08);border-radius:999px;height:8px;overflow:hidden;">
                    <div style="height:100%;width:<?php echo esc_attr($progress['percent']); ?>%;background:linear-gradient(90deg,var(--rufus-orange),var(--rufus-coral));border-radius:999px;transition:width .4s ease;"></div>
                  </div>
                  <p style="font-size:.78rem;color:var(--text-light);margin-top:.4rem;"><?php echo esc_html($progress['percent']); ?>%</p>
                </div>
              </a>
            </div>
            <?php
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
        echo '<p>No dogs found.</p>';
    endif;
    ?>
  </div>
</section>

</main>

<?php get_footer(); ?>
