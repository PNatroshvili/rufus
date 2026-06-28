<?php get_header(); ?>

<main>

<?php
$lang = rufus_lang();

$hero = [
    'ge' => ['title' => 'დაეხმარე მიუსაფარ ძაღლებს <span>გამჭვირვალედ</span>', 'sub' => 'ფოტოები + დადასტურებები + საჯარო ანგარიშები. დონაციისას ვაწვდით დახმარებას და ვაქვეყნებთ მტკიცებულებას.', 'btn1' => 'გამოკვებე ძაღლი', 'btn2' => 'როგორ მუშაობს'],
    'en' => ['title' => 'Help Stray Dogs <span>Transparently</span>',              'sub' => 'Photos + confirmations + public reports. When you donate, we deliver support and publish proof.',                   'btn1' => 'Feed A Dog',          'btn2' => 'See How It Works'],
    'sk' => ['title' => 'Pomôžte túlavým psom <span>transparentne</span>',         'sub' => 'Fotky + potvrdenia + verejné správy. Keď darujete, dodáme pomoc a zverejníme dôkaz.',                            'btn1' => 'Nakŕmiť psa',         'btn2' => 'Ako to funguje'],
];
$h = $hero[$lang] ?? $hero['ge'];

$steps = [
    'ge' => [
        ['title' => 'თქვენ აკეთებთ დონაციას',   'text' => 'ირჩევთ ნუტრიონის პაკეტს, რომელიც დაემატება შემდეგ მიწოდებაში.'],
        ['title' => 'ჩვენ ვაწვდით დახმარებას',   'text' => 'ვყიდულობთ მშრალ საკვებს და ვაწვდით პარტნიორ თავშესაფრებს.'],
        ['title' => 'ვაქვეყნებთ მტკიცებულებას', 'text' => 'ყოველი DROP-ის შემდეგ ვაქვეყნებთ ანგარიშებს. გამჭვირვალობა ჩვენი მუშაობის წესია.'],
    ],
    'en' => [
        ['title' => 'You Donate',         'text' => 'Pick a nutrition pack and donate by card. Your support goes toward the next delivery.'],
        ['title' => 'We Provide Support', 'text' => 'We purchase dry food and deliver it to partner shelters, documented for transparency.'],
        ['title' => 'We Publish Proof',   'text' => 'Photos, delivery confirmation, and a short public report with real kilograms delivered.'],
    ],
    'sk' => [
        ['title' => 'Darujete',               'text' => 'Vyberte balík výživy a darujte kartou. Vaša podpora ide na ďalšiu dodávku.'],
        ['title' => 'Dodávame podporu',        'text' => 'Nakupujeme suché krmivo a dodávame ho do partnerských útulkov.'],
        ['title' => 'Zverejňujeme dôkazy',     'text' => 'Fotky, potvrdenie dodávky a krátka verejná správa s reálnymi kilogramami.'],
    ],
];
$s = $steps[$lang] ?? $steps['ge'];

$gallery_labels = ['ge' => ['title' => 'ფოტოები და ვიდეო მასალა', 'sub' => 'რეალური შედეგი რუფუსის ყოველი მიწოდების შემდეგ.', 'btn' => 'გალერეა'], 'en' => ['title' => 'Photos and Confirmations', 'sub' => 'Real impact from every Rufus delivery.', 'btn' => 'View Full Gallery'], 'sk' => ['title' => 'Fotky a potvrdenia', 'sub' => 'Skutočný dopad každej dodávky Rufusa.', 'btn' => 'Zobraziť galériu']];
$gl = $gallery_labels[$lang] ?? $gallery_labels['ge'];

$promise = [
    'ge' => ['title' => 'ჩვენი გამჭვირვალობის პირობა', 'strong' => 'თქვენ შემოწირავთ → ჩვენ ვაწვდით → ვაქვეყნებთ მტკიცებულებას. ყოველთვის.', 'text' => 'ყოველი მიწოდების შემდეგ ვაქვეყნებთ ფოტოებს, მიწოდების დასტურს და მოკლე ანგარიშს ჩვენი საქმიანობის შესახებ.'],
    'en' => ['title' => 'Our Transparency Promise',     'strong' => 'You donate → we provide support → we publish proof. Every time.',                          'text' => 'After each delivery, we publish photos, delivery confirmation, and a short report with total kg delivered.'],
    'sk' => ['title' => 'Náš sľub transparentnosti',   'strong' => 'Darujete → dodávame podporu → zverejňujeme dôkazy. Vždy.',                                 'text' => 'Po každej dodávke zverejníme fotky, potvrdenie a krátku správu s celkovým počtom dodaných kg.'],
];
$pr = $promise[$lang] ?? $promise['ge'];
?>

<!-- Hero -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <h1 class="text-balance"><?php echo wp_kses($h['title'], ['span' => []]); ?></h1>
      <p class="hero-subtitle text-balance"><?php echo esc_html($h['sub']); ?></p>
      <div class="hero-cta">
        <a class="btn btn-primary btn-lg" href="<?php echo esc_url(home_url('/feed-a-dog/')); ?>"><?php echo esc_html($h['btn1']); ?></a>
        <a class="btn btn-secondary"      href="<?php echo esc_url(home_url('/how-it-works/')); ?>"><?php echo esc_html($h['btn2']); ?></a>
      </div>
    </div>
  </div>
</section>

<!-- How It Works Preview -->
<section class="section">
  <div class="container">
    <div class="card card-lg">
      <div class="steps">
        <?php foreach ($s as $i => $step) : ?>
        <div class="step">
          <div class="step-icon-wrapper">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . ($i + 1) . '.png'); ?>"
                 alt="<?php echo esc_attr($step['title']); ?>" style="width:100px;height:auto;">
          </div>
          <h3><?php echo esc_html($step['title']); ?></h3>
          <p><?php echo esc_html($step['text']); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-3">
        <a class="btn btn-secondary btn-sm" href="<?php echo esc_url(home_url('/how-it-works/')); ?>">
          <?php echo esc_html($h['btn2']); ?>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Gallery Preview -->
<?php
$drops = new WP_Query(['post_type' => 'drop', 'posts_per_page' => 1, 'orderby' => 'date', 'order' => 'DESC']);
$preview_photos = [];
if ($drops->have_posts()) {
    $drops->the_post();
    $photos = get_field('drop_photos');
    if ($photos) $preview_photos = array_slice($photos, 0, 4);
}
wp_reset_postdata();
?>
<section class="section">
  <div class="container">
    <div class="card card-lg">
      <div class="section-header">
        <h2><?php echo esc_html($gl['title']); ?></h2>
        <p><?php echo esc_html($gl['sub']); ?></p>
      </div>
      <div class="gallery-grid">
        <?php foreach ($preview_photos as $photo) : ?>
        <div class="gallery-item">
          <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($photo['alt']); ?>">
        </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-3">
        <a class="btn btn-secondary btn-sm" href="<?php echo esc_url(home_url('/gallery/')); ?>"><?php echo esc_html($gl['btn']); ?></a>
      </div>
    </div>
  </div>
</section>

<!-- Transparency Promise -->
<section class="section">
  <div class="container">
    <div class="card" style="background:linear-gradient(135deg,rgba(232,131,74,.1) 0%,rgba(255,209,102,.1) 100%);">
      <div class="text-center">
        <h2><?php echo esc_html($pr['title']); ?></h2>
        <p class="mb-3" style="max-width:600px;margin-left:auto;margin-right:auto;">
          <strong class="text-primary"><?php echo esc_html($pr['strong']); ?></strong>
        </p>
        <p style="max-width:700px;margin-left:auto;margin-right:auto;"><?php echo esc_html($pr['text']); ?></p>
      </div>
    </div>
  </div>
</section>

</main>

<?php get_footer(); ?>
