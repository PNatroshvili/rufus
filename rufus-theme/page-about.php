<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();

$content = [
    'ge' => [
        'title' => 'ჩვენ შესახებ',
        'lead'  => 'RUFUS — გამჭვირვალობაზე ორიენტირებული დონაციის პროექტი, რომელიც პარტნიორ თავშესაფრებში ძაღლებს პრაქტიკული, გაზომვადი დახმარებით უჭერს მხარს.',
        'sections' => [
            ['title' => 'სახელის წარმოშობა',         'text'  => '"Rufus The Churchill" შთაგონებული იყო უინსტონ ჩერჩილის საყვარელი ძაღლით. რუფუსი განასახიერებს ერთგულებას, მეგობრობას.'],
            ['title' => 'ჩვენი მისია',                'text'  => 'პარტნიორ თავშესაფრებში ძაღლების რეგულარული საკვებით და წინასწარ შეთანხმებული აუცილებელი მოთხოვნებით უზრუნველყოფა, გამჭვირვალე საჯარო ანგარიშგებით.'],
            ['title' => 'როგორ ვზომავთ გავლენას',    'text'  => '1 ნუტრიონი = 150 გ მშრალი საკვები. ეს დაახლოებითი დაგეგმვის ერთეულია. ჩვენი ანგარიშები ყოველთვის აჩვენებს რეალურ კილოგრამებს.'],
            ['title' => 'გამჭვირვალობის პირობა',     'text'  => 'თქვენ შემოწირავთ → ჩვენ ვაწვდით → ვაქვეყნებთ მტკიცებულებას. ყოველ მიწოდების შემდეგ ვაქვეყნებთ ფოტოებს, მიწოდების დასტურს და მოკლე ანგარიშს.'],
            ['title' => 'ორგანიზაცია და კონტაქტი',  'text'  => 'RUFUS არის სლოვაკური სამოქალაქო არამომგებიანი ორგანიზაცია (OZ), რომელიც მუშაობს გამჭვირვალე, მტკიცებულებებზე დაფუძნებული მხარდაჭერის მოდელით.'],
        ],
        'usage_title' => 'რისთვის გამოიყენება დონაციები',
        'usage_items' => ['ძაღლებისთვის მშრალი საკვები', 'პარტნიორ თავშესაფრებისთვის წინასწარ შეთანხმებული მარაგები', 'მიწოდებასთან დაკავშირებული ლოგისტიკა', 'გადახდის დამუშავება', 'გამჭვირვალობისა და ანგარიშგებისათვის საჭირო ძირითადი ხარჯები'],
        'note'        => 'დონაციები ნებაყოფლობითია და არ ექვემდებარება დაბრუნებას.',
        'cta'         => 'დაეხმარე მიუსაფარ ძაღლს დღეს',
    ],
    'en' => [
        'title' => 'About Rufus',
        'lead'  => 'RUFUS is a transparency-first donation project that supports shelter dogs through practical, measurable help. When you donate, we deliver support and publish proof.',
        'sections' => [
            ['title' => 'Where the name comes from',          'text' => '"Rufus The Churchill" was inspired by Winston Churchill\'s beloved dog. Rufus represents loyalty and companionship.'],
            ['title' => 'Our mission',                         'text' => 'To support dogs in partner shelters through regular food support and prior-agreed essentials, backed by clear public reporting.'],
            ['title' => 'How we measure impact',               'text' => '1 Nutrition Unit = 150g of dry food delivered. This is an approximate planning unit. Our reports always show real kilograms.'],
            ['title' => 'Our transparency promise',            'text' => 'You donate — we deliver support — we publish proof. Every time. After each delivery we publish photos, delivery confirmation, and a short report.'],
            ['title' => 'Organization & contact',              'text' => 'RUFUS is a Slovak civic non-profit organization (OZ) working with a transparency-first, proof-based support model for partner shelters.'],
        ],
        'usage_title' => 'What donations are used for',
        'usage_items' => ['Dry food for shelter dogs', 'Prior-agreed essential supplies for partner shelters', 'Delivery and logistics directly related to support', 'Payment processing and transfer costs', 'Basic transparency/reporting costs needed to publish proof'],
        'note'        => 'Donations are voluntary and non-refundable.',
        'cta'         => 'Help a Stray Dog Today',
    ],
    'sk' => [
        'title' => 'O projekte Rufus',
        'lead'  => 'RUFUS je transparentný donačný projekt, ktorý podporuje psov v útulkoch prostredníctvom praktickej, merateľnej pomoci.',
        'sections' => [
            ['title' => 'Odkiaľ pochádza meno',               'text' => 'Rufus The Churchill bol inšpirovaný obľúbeným psom Winstona Churchilla.'],
            ['title' => 'Naše poslanie',                       'text' => 'Podporovať psov v partnerských útulkoch prostredníctvom pravidelného krmiva a dohodnutých základných potrieb.'],
            ['title' => 'Sľub transparentnosti',               'text' => 'Darujete → dodávame → zverejňujeme dôkazy. Vždy.'],
        ],
        'usage_title' => 'Na čo sa používajú dary',
        'usage_items' => ['Suché krmivo pre psov v útulkoch', 'Dohodnuté základné potreby', 'Logistika dodávok', 'Náklady na spracovanie platieb'],
        'note'        => 'Dary sú dobrovoľné a nevratné.',
        'cta'         => 'Pomôžte túlavému psovi dnes',
    ],
];
$c = $content[$lang] ?? $content['ge'];
?>

<section class="page-header">
  <div class="container"><h1><?php echo esc_html($c['title']); ?></h1></div>
</section>

<section class="section">
  <div class="container">
    <div class="card card-lg">
      <p style="font-size:1.1rem;margin-bottom:2rem;"><?php echo esc_html($c['lead']); ?></p>

      <?php foreach ($c['sections'] as $sec) : ?>
      <div class="content-section">
        <h3><?php echo esc_html($sec['title']); ?></h3>
        <p><?php echo esc_html($sec['text']); ?></p>
      </div>
      <?php endforeach; ?>

      <div class="content-section" style="background:rgba(232,131,74,.1);padding:1.5rem;border-radius:var(--radius-md);">
        <h3><?php echo esc_html($c['usage_title']); ?></h3>
        <ul style="list-style:disc;padding-left:1.5rem;">
          <?php foreach ($c['usage_items'] as $item) : ?>
          <li style="margin-bottom:.5rem;color:var(--text-medium);"><?php echo esc_html($item); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="text-center mt-4" style="padding:1.5rem;background:rgba(255,209,102,.2);border-radius:var(--radius-md);">
        <p class="mb-0" style="font-style:italic;"><strong><?php echo esc_html($c['note']); ?></strong></p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container text-center">
    <a href="<?php echo esc_url(home_url('/feed-a-dog/')); ?>" class="btn btn-primary btn-lg">
      <?php echo esc_html($c['cta']); ?>
    </a>
  </div>
</section>

</main>
<?php get_footer(); ?>
