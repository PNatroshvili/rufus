<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();

$content = [
    'ge' => [
        'title'       => 'გამოკვებე ცხოველი',
        'subtitle'    => 'ყველა ცხოველს აქვს თავისი ისტორია, საჭიროება და ბიუჯეტი. გახსენი პროფილი, ნახე ფოტოები, პროგრესი და აირჩიე ნუტრიონის პაკეტი.',
        'view_btn'    => 'პროფილის ნახვა',
        'info_title'  => 'რა არის ნუტრიონის პაკეტი',
        'info'        => [
            ['q' => 'ნუტრიონის ერთეული', 'a' => '1 ნუტრიონი ≈ 150 გ მიწოდებული მშრალი საკვები.'],
            ['q' => 'როგორ ვითვლით შედეგს', 'a' => 'ჩვენ ყოველთვის ვაქვეყნებთ რეალურად მიწოდებულ კილოგრამებს. ნუტრიონების რაოდენობა მიახლოებითი საორიენტაციო მაჩვენებელია.'],
            ['q' => 'რას აფინანსებს თქვენი დონაცია', 'a' => 'მშრალი საკვების შეძენა-მიწოდება, წინასწარ შეთანხმებული საჭიროებები და მტკიცებულებების გამოქვეყნებასთან დაკავშირებული ხარჯები.'],
            ['q' => 'გადახდა და ვალუტა', 'a' => 'ბარათით გადახდები მუშავდება ევროში (EUR). თქვენი ბანკი გამოიყენებს საკუთარ გაცვლით კურსს.'],
            ['q' => 'დონაციის პირობები', 'a' => 'დონაციები ნებაყოფლობითია და, როგორც წესი, არ ბრუნდება. შეცდომის შემთხვევაში 24 საათში დაგვიკავშირდით: info@rufusthechurchill.org'],
        ],
    ],
    'en' => [
        'title'       => 'Help a Dog',
        'subtitle'    => 'Every dog has their own story, needs, and budget. Open a profile, see photos and progress, then choose a nutrition pack.',
        'view_btn'    => 'View Profile',
        'info_title'  => 'What is a Nutrition Pack?',
        'info'        => [
            ['q' => 'Nutrition unit', 'a' => '1 Nutrition Unit ≈ 150g of dry food delivered.'],
            ['q' => 'How we measure results', 'a' => 'We always publish real kilograms delivered. Nutrition unit counts are approximate planning figures.'],
            ['q' => 'What your donation funds', 'a' => 'Dry food purchases and delivery, prior-agreed essentials, and basic costs of publishing proof.'],
            ['q' => 'Payment and currency', 'a' => 'Card payments are processed in EUR. Your bank may apply its own exchange rate.'],
            ['q' => 'Donation terms', 'a' => 'Donations are voluntary and generally non-refundable. For obvious errors contact us within 24 hours: info@rufusthechurchill.org'],
        ],
    ],
    'sk' => [
        'title'       => 'Pomôžte psovi',
        'subtitle'    => 'Každý pes má svoj príbeh, potreby a rozpočet. Otvorte profil, pozrite si fotky a pokrok, potom vyberte balík výživy.',
        'view_btn'    => 'Zobraziť profil',
        'info_title'  => 'Čo je balík výživy?',
        'info'        => [
            ['q' => 'Nutričná jednotka', 'a' => '1 nutričná jednotka ≈ 150 g doručeného suchého krmiva.'],
            ['q' => 'Ako meriame výsledky', 'a' => 'Vždy zverejňujeme skutočné kilogramy. Počty nutričných jednotiek sú orientačné.'],
            ['q' => 'Na čo ide váš dar', 'a' => 'Nákup a dodávka suchého krmiva, dohodnuté potreby a základné náklady na zverejňovanie dôkazov.'],
            ['q' => 'Platba a mena', 'a' => 'Platby kartou sa spracúvajú v EUR. Vaša banka môže uplatniť vlastný kurz.'],
            ['q' => 'Podmienky darovania', 'a' => 'Dary sú dobrovoľné a vo všeobecnosti nevratné. Pri chybe kontaktujte nás do 24 hodín: info@rufusthechurchill.org'],
        ],
    ],
];
$c = $content[$lang] ?? $content['ge'];

$dogs_query = new WP_Query([
    'post_type'      => 'dog',
    'posts_per_page' => -1,
    'meta_key'       => 'dog_sort_order',
    'orderby'        => 'meta_value_num',
    'order'          => 'ASC',
    'meta_query'     => [['key' => 'dog_active', 'value' => '1']],
]);
?>

<section class="page-header">
  <div class="container">
    <h1><?php echo esc_html($c['title']); ?></h1>
    <p><?php echo esc_html($c['subtitle']); ?></p>
  </div>
</section>

<?php if ($dogs_query->have_posts()) : ?>
<section class="section">
  <div class="container">
    <div class="card card-lg">
      <div class="dogs-grid">
        <?php while ($dogs_query->have_posts()) : $dogs_query->the_post();
          $id   = get_the_ID();
          $prog = rufus_dog_progress($id);
          $name = rufus_dog_field('name', $id);
          $sub  = rufus_dog_field('subtitle', $id);
          $status_map = ['ge' => 'ძაღლთა სოფელში', 'en' => 'In shelter', 'sk' => 'V útulku'];
          $status = $status_map[$lang] ?? $status_map['ge'];
          $portrait = get_field('dog_portrait_photo', $id);
          $portrait_url = $portrait ? esc_url($portrait['url']) : esc_url(get_template_directory_uri() . '/assets/images/logo.png');
          $currency_map = ['ge' => 'ლარი', 'en' => 'EUR', 'sk' => 'EUR'];
          $cur = $currency_map[$lang] ?? 'ლარი';
        ?>
        <a href="<?php the_permalink(); ?>" class="dog-card-link">
          <article class="dog-card">
            <div class="dog-card-photo">
              <img src="<?php echo $portrait_url; ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
              <span class="dog-card-badge"><?php echo esc_html($status); ?></span>
            </div>
            <div class="dog-card-body">
              <h3><?php echo esc_html($name); ?></h3>
              <?php if ($sub) : ?><p class="dog-card-subtitle"><?php echo esc_html($sub); ?></p><?php endif; ?>
              <div class="dog-card-progress-row">
                <span><?php echo esc_html($prog['raised'] . ' / ' . $prog['target'] . ' ' . $cur); ?></span>
                <strong><?php echo esc_html($prog['percent']); ?>%</strong>
              </div>
              <div class="dog-card-progress" aria-label="<?php echo esc_attr($name); ?> progress">
                <span style="width:<?php echo esc_attr($prog['percent']); ?>%"></span>
              </div>
              <span class="dog-card-cta"><?php echo esc_html($c['view_btn']); ?></span>
            </div>
          </article>
        </a>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="card card-lg">
      <h3 class="text-center mb-4"><?php echo esc_html($c['info_title']); ?></h3>
      <?php foreach ($c['info'] as $item) : ?>
      <div class="donation-info" style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid var(--card-border);">
        <h4 style="color:var(--primary);margin-bottom:.4rem;font-size:1rem;"><?php echo esc_html($item['q']); ?></h4>
        <p style="font-size:.9rem;margin:0;"><?php echo esc_html($item['a']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

</main>
<?php get_footer(); ?>
