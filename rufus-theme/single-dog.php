<?php get_header(); the_post(); ?>

<?php
$lang     = rufus_lang();
$id       = get_the_ID();
$name     = rufus_dog_field('name', $id) ?: get_the_title();
$subtitle = rufus_dog_field('subtitle', $id);
$status   = rufus_dog_field('status', $id);
$progress = rufus_dog_progress($id);
$portrait = get_field('dog_portrait', $id);
$gallery  = get_field('dog_gallery', $id);
$facts    = get_field("dog_facts_{$lang}", $id) ?: get_field('dog_facts_ge', $id) ?: [];
$story_t  = rufus_dog_field('story_title', $id);
$story_p  = get_field("dog_story_{$lang}", $id)  ?: get_field('dog_story_ge', $id) ?: [];
$link6    = get_field('dog_sumup_6', $id);
$link14   = get_field('dog_sumup_14', $id);
$link60   = get_field('dog_sumup_60', $id);

$btn_labels = ['ge' => 'დახმარება', 'en' => 'Help Now', 'sk' => 'Pomôžte'];
$btn_lbl    = $btn_labels[$lang] ?? $btn_labels['ge'];

$back_labels = ['ge' => '← ყველა ძაღლი', 'en' => '← All Dogs', 'sk' => '← Všetky psy'];
$back_lbl    = $back_labels[$lang] ?? $back_labels['ge'];

$facts_label  = ['ge' => 'ფაქტები', 'en' => 'Quick facts', 'sk' => 'Fakty'];
$story_label  = ['ge' => 'ისტორია',  'en' => 'Story',       'sk' => 'Príbeh'];
?>

<main>

<section class="page-header">
  <div class="container">
    <a href="<?php echo esc_url(get_post_type_archive_link('dog')); ?>" class="btn btn-secondary btn-sm" style="margin-bottom:1rem;">
      <?php echo esc_html($back_lbl); ?>
    </a>
    <h1><?php echo esc_html($name); ?></h1>
    <?php if ($subtitle) : ?><p><?php echo esc_html($subtitle); ?></p><?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr;gap:2rem;">

      <?php if (get_the_post_thumbnail_url() || ($portrait && $portrait['url'])) : ?>
      <div>
        <img src="<?php echo esc_url($portrait ? $portrait['url'] : get_the_post_thumbnail_url()); ?>"
             alt="<?php echo esc_attr($name); ?>"
             style="width:100%;max-width:480px;border-radius:28px;object-fit:cover;box-shadow:var(--shadow-medium);margin:0 auto;display:block;">
      </div>
      <?php endif; ?>

      <div class="card card-lg">
        <?php if ($status) : ?>
        <span style="font-size:.8rem;font-weight:800;color:var(--primary);background:rgba(232,131,74,.12);padding:.35rem .8rem;border-radius:999px;display:inline-block;margin-bottom:1rem;">
          <?php echo esc_html($status); ?>
        </span>
        <?php endif; ?>

        <!-- Progress -->
        <h3 style="margin-bottom:.75rem;"><?php echo esc_html($progress['raised']); ?> / <?php echo esc_html($progress['target']); ?> Nutrition</h3>
        <div style="background:rgba(23,16,47,.08);border-radius:999px;height:12px;overflow:hidden;margin-bottom:.5rem;">
          <div style="height:100%;width:<?php echo esc_attr($progress['percent']); ?>%;background:linear-gradient(90deg,var(--rufus-orange),var(--rufus-coral));border-radius:999px;"></div>
        </div>
        <p style="font-size:.85rem;color:var(--text-light);margin-bottom:1.5rem;"><?php echo esc_html($progress['percent']); ?>% funded</p>

        <!-- Donation buttons -->
        <div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-bottom:1.5rem;">
          <?php if ($link6) : ?>
          <a href="<?php echo esc_url($link6); ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener">6 🦴 <?php echo esc_html($btn_lbl); ?></a>
          <?php endif; ?>
          <?php if ($link14) : ?>
          <a href="<?php echo esc_url($link14); ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener">14 🦴 <?php echo esc_html($btn_lbl); ?></a>
          <?php endif; ?>
          <?php if ($link60) : ?>
          <a href="<?php echo esc_url($link60); ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener">60 🦴 <?php echo esc_html($btn_lbl); ?></a>
          <?php endif; ?>
        </div>

        <!-- Facts -->
        <?php if ($facts) : ?>
        <div class="content-section">
          <h3><?php echo esc_html($facts_label[$lang] ?? $facts_label['ge']); ?></h3>
          <ul style="list-style:disc;padding-left:1.5rem;">
            <?php foreach ($facts as $row) : ?>
            <li style="margin-bottom:.4rem;color:var(--text-medium);"><?php echo esc_html($row['fact']); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <!-- Story -->
        <?php if ($story_p) : ?>
        <div class="content-section">
          <h3><?php echo esc_html($story_t ?: ($story_label[$lang] ?? 'Story')); ?></h3>
          <?php foreach ($story_p as $row) : ?>
          <p><?php echo esc_html($row['paragraph']); ?></p>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

    </div>

    <!-- Photo gallery -->
    <?php if ($gallery) : ?>
    <div class="card card-lg" style="margin-top:2rem;">
      <div class="gallery-grid">
        <?php foreach ($gallery as $img) : ?>
        <div class="gallery-item">
          <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt'] ?: $name); ?>">
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</section>

</main>

<?php get_footer(); ?>
