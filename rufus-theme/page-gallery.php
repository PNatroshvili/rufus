<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();
$labels = [
    'ge' => ['title' => 'გალერეა', 'sub' => 'ფოტოები და ვიდეო ჩვენი მიწოდებებიდან', 'all' => 'ყველა ფოტო', 'cta' => 'გამოკვებე ძაღლი', 'cta_text' => 'დაეხმარეთ ამ გალერეის გაფართოებაში'],
    'en' => ['title' => 'Gallery',  'sub' => 'Photos and confirmations from our deliveries', 'all' => 'All Photos', 'cta' => 'Feed a Dog', 'cta_text' => 'Help us add more photos to this gallery'],
    'sk' => ['title' => 'Galéria',  'sub' => 'Fotky a potvrdenia z našich dodávok',          'all' => 'Všetky',    'cta' => 'Nakŕmiť psa', 'cta_text' => 'Pomôžte nám pridať viac fotografií'],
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
    <div class="card card-lg">

      <?php
      $drops = new WP_Query([
          'post_type'      => 'drop',
          'posts_per_page' => -1,
          'orderby'        => 'date',
          'order'          => 'DESC',
      ]);

      $all_drops = [];
      if ($drops->have_posts()) {
          while ($drops->have_posts()) {
              $drops->the_post();
              $all_drops[] = [
                  'id'     => get_the_ID(),
                  'label'  => get_field('drop_label') ?: get_the_title(),
                  'photos' => get_field('drop_photos') ?: [],
              ];
          }
          wp_reset_postdata();
      }
      ?>

      <!-- Drop filter buttons -->
      <div class="drop-selector" style="display:flex;flex-wrap:wrap;gap:.75rem;margin-bottom:2rem;">
        <button class="drop-btn active" onclick="filterGallery('all', this)"><?php echo esc_html($l['all']); ?></button>
        <?php foreach ($all_drops as $drop) : ?>
        <button class="drop-btn" onclick="filterGallery('drop-<?php echo esc_attr($drop['id']); ?>', this)">
          <?php echo esc_html($drop['label']); ?>
        </button>
        <?php endforeach; ?>
      </div>

      <!-- Gallery grid -->
      <div class="gallery-grid-lg" style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;">
        <?php foreach ($all_drops as $drop) : ?>
          <?php foreach ($drop['photos'] as $photo) : ?>
          <div class="gallery-item-lg" data-drop="drop-<?php echo esc_attr($drop['id']); ?>"
               onclick="openLightbox(this)"
               style="aspect-ratio:1;border-radius:16px;overflow:hidden;cursor:pointer;">
            <img src="<?php echo esc_url($photo['sizes']['medium_large'] ?? $photo['url']); ?>"
                 alt="<?php echo esc_attr($photo['alt']); ?>"
                 style="width:100%;height:100%;object-fit:cover;">
          </div>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="text-center">
      <p class="mb-3"><?php echo esc_html($l['cta_text']); ?></p>
      <a href="<?php echo esc_url(home_url('/feed-a-dog/')); ?>" class="btn btn-primary"><?php echo esc_html($l['cta']); ?></a>
    </div>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.9);z-index:2000;align-items:center;justify-content:center;padding:1rem;">
  <button onclick="closeLightbox()" style="position:absolute;top:1rem;right:1rem;width:48px;height:48px;background:rgba(255,255,255,.2);border:none;border-radius:50%;color:white;font-size:1.5rem;cursor:pointer;">&times;</button>
  <img src="" alt="" id="lightbox-img" style="max-width:100%;max-height:90vh;object-fit:contain;border-radius:16px;">
</div>

</main>

<script>
function filterGallery(drop, btn) {
  document.querySelectorAll('.drop-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.gallery-item-lg').forEach(item => {
    item.style.display = (drop === 'all' || item.dataset.drop === drop) ? '' : 'none';
  });
}
function openLightbox(el) {
  var img = el.querySelector('img');
  document.getElementById('lightbox-img').src = img.src;
  var lb = document.getElementById('lightbox');
  lb.style.display = 'flex';
  document.body.style.overflow = 'hidden';
}
function closeLightbox() {
  document.getElementById('lightbox').style.display = 'none';
  document.body.style.overflow = '';
}
document.getElementById('lightbox').addEventListener('click', function(e) {
  if (e.target === this) closeLightbox();
});
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeLightbox(); });
</script>

<?php get_footer(); ?>
