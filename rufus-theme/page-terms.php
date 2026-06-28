<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();

$content = [
    'ge' => [
        'title'    => 'დონაციის წესები და პირობები',
        'updated'  => 'ბოლო განახლება: 25 / 01 / 2026',
        'sections' => [
            ['title' => 'ვინ ვართ',
             'text'  => 'RUFUS არის გამჭვირვალე ინიციატივა, რომელიც აფინანსებს და აწვდის დახმარებას ძაღლების საკვების სახით. იურიდიული პირი: Rufus The Churchill, o. z. | IČO: 57438498 | VVS/1-900/90-73632 | Krásna 433/15, 900 41 Rovinka, Slovakia | კონტაქტი: info@rufusthechurchill.org'],
            ['title' => 'რა არის დონაცია',
             'text'  => 'ამ საიტზე განხორციელებული ყველა გადახდა არის ნებაყოფლობითი დონაცია ჩვენი საქმიანობის მხარდასაჭერად. დონაცია არ არის საქონლის ან მომსახურების ყიდვა. დონაციებს ვიყენებთ ძაღლების საკვებისა და წინასწარ შეთანხმებული აუცილებელი ნივთების შეძენა-მიწოდებისთვის.'],
            ['title' => 'გამჭვირვალობა და ანგარიშგება',
             'text'  => 'ჩვენი მიზანია თითოეული მიწოდების შემდეგ გამოვაქვეყნოთ ფოტოები, ჩაბარების დადასტურება და მოკლე საჯარო ანგარიში. მიწოდებულ დახმარებას კილოგრამებში ვაჩვენებთ, როგორც ყველაზე ობიექტურ მაჩვენებელს.'],
            ['title' => 'ნუტრიონის განმარტება',
             'text'  => 'ანგარიშგებისთვის ვიყენებთ ტერმინს „ნუტრიონი". 1 ნუტრიონი = დაახლოებით 150 გრამი მიწოდებული მშრალი საკვები. საკვების საჭიროება შეიძლება განსხვავდებოდეს ძაღლის ზომის, ჯანმრთელობისა და აქტივობის მიხედვით.'],
            ['title' => 'გადახდების დამუშავება',
             'text'  => 'ბარათით გადახდებს ამუშავებს ČSOB ან GP WebPay. წარმატებული ან წარუმატებელი დამუშავების შემდეგ გამოჩნდება გვერდი გადახდის შედეგით.'],
            ['title' => 'დონაციის დაბრუნება და შეცდომის ვადა',
             'text'  => 'დონაციები, როგორც წესი, არაბრუნებადია. თუ დაუშვით აშკარა შეცდომა — მაგალითად, ორჯერ გადაიხადეთ ან არასწორი თანხა მიუთითეთ — დაგვიკავშირდით 24 საათის განმავლობაში: info@rufusthechurchill.org'],
            ['title' => 'გადახდის გასაჩივრება',
             'text'  => 'თუ ფიქრობთ, რომ გადახდა არაავტორიზებული იყო, დაუყოვნებლივ დაუკავშირდით თქვენს ბანკს. ასევე შეგიძლიათ მოგვწეროთ გადამოწმებაში დახმარებისთვის.'],
            ['title' => 'პერსონალური მონაცემების დაცვა',
             'text'  => 'ჩვენი მიზანია შევაგროვოთ მხოლოდ ის მინიმალური მონაცემები, რაც გადახდის დამუშავებისა და კომუნიკაციისთვისაა საჭირო. დაწვრილებით იხილეთ კონფიდენციალურობის პოლიტიკა.'],
            ['title' => 'ამ პირობების ცვლილებები',
             'text'  => 'ეს პირობები შეიძლება განახლდეს სამართლებრივი ცვლილებების ასახვის მიზნით. ახალი ვერსია ამავე გვერდზე გამოქვეყნდება.'],
            ['title' => 'გამოსაყენებელი სამართალი და კონტაქტი',
             'text'  => 'ეს პირობები რეგულირდება სლოვაკეთის რესპუბლიკის კანონმდებლობით. კონტაქტი: info@rufusthechurchill.org'],
        ],
    ],
    'en' => [
        'title'    => 'Donation Terms & Conditions',
        'updated'  => 'Last updated: 25 / 01 / 2026',
        'sections' => [
            ['title' => 'Who we are',
             'text'  => 'RUFUS is a transparent initiative that funds and delivers food support for shelter dogs and publishes proof. Legal entity: Rufus The Churchill, o. z. | IČO: 57438498 | VVS/1-900/90-73632 | Krásna 433/15, 900 41 Rovinka, Slovakia | Contact: info@rufusthechurchill.org'],
            ['title' => 'What is a donation',
             'text'  => 'All payments on this site are voluntary donations to support our activities. A donation is not a purchase of goods or services. Donations are used to purchase and deliver dry food, prior-agreed essential supplies, and the basic costs of delivering support and publishing proof.'],
            ['title' => 'Transparency and reporting',
             'text'  => 'Our goal is to publish photos, a delivery confirmation, and a short public report after each delivery. Support is shown in kilograms as the most objective measure. References to "nutrition units" are an approximate calculation derived from kilograms delivered and current food prices.'],
            ['title' => 'Nutrition unit definition',
             'text'  => 'We use the term "Nutrition Unit" for reporting. 1 Nutrition Unit ≈ 150g of dry food delivered. Food needs may vary by dog size, health condition, and activity level.'],
            ['title' => 'Payment processing',
             'text'  => 'Card payments are processed by ČSOB or GP WebPay. After processing a page will display the payment result.'],
            ['title' => 'Refunds and error window',
             'text'  => 'Donations are generally non-refundable. If you made an obvious error — e.g. paid twice or entered the wrong amount — contact us within 24 hours at info@rufusthechurchill.org and we will review each case individually.'],
            ['title' => 'Payment disputes',
             'text'  => 'If you believe a payment was unauthorised, contact your bank immediately. You may also write to us to help with verification.'],
            ['title' => 'Personal data protection',
             'text'  => 'We aim to collect only the minimum data needed for payment processing, communication, and secure site operation. See our Privacy Policy for full details.'],
            ['title' => 'Changes to these terms',
             'text'  => 'These terms may be updated to reflect legal, regulatory, or compliance changes. The new version will be published on this page.'],
            ['title' => 'Governing law and contact',
             'text'  => 'These terms are governed by the law of the Slovak Republic. Contact: info@rufusthechurchill.org'],
        ],
    ],
    'sk' => [
        'title'    => 'Podmienky darovania',
        'updated'  => 'Posledná aktualizácia: 25 / 01 / 2026',
        'sections' => [
            ['title' => 'Kto sme',
             'text'  => 'RUFUS je transparentná iniciatíva financujúca a doručujúca pomoc vo forme krmiva pre psov v útulkoch. Právna osoba: Rufus The Churchill, o. z. | IČO: 57438498 | Krásna 433/15, 900 41 Rovinka, Slovakia | Kontakt: info@rufusthechurchill.org'],
            ['title' => 'Čo je dar',
             'text'  => 'Všetky platby na tejto stránke sú dobrovoľné dary na podporu našich aktivít. Dar nie je nákupom tovaru ani služieb.'],
            ['title' => 'Transparentnosť a reporting',
             'text'  => 'Po každej dodávke zverejňujeme fotografie, potvrdenie o dodaní a krátku verejnú správu. Pomoc uvádzame v kilogramoch ako najobjektívnejší ukazovateľ.'],
            ['title' => 'Definícia nutričnej jednotky',
             'text'  => 'Používame pojem „nutričná jednotka". 1 nutričná jednotka ≈ 150 g doručeného suchého krmiva.'],
            ['title' => 'Spracovanie platieb',
             'text'  => 'Platby kartou spracúva ČSOB alebo GP WebPay. Po spracovaní sa zobrazí stránka s výsledkom platby.'],
            ['title' => 'Vrátenie a chybové okno',
             'text'  => 'Dary sú vo všeobecnosti nevratné. Ak ste urobili zjavnú chybu, kontaktujte nás do 24 hodín na info@rufusthechurchill.org'],
            ['title' => 'Ochrana osobných údajov',
             'text'  => 'Zbierame len minimum údajov potrebných na spracovanie platieb a komunikáciu. Podrobnosti nájdete v Zásadách ochrany osobných údajov.'],
            ['title' => 'Zmeny podmienok',
             'text'  => 'Tieto podmienky môžu byť aktualizované. Nová verzia bude zverejnená na tejto stránke.'],
            ['title' => 'Rozhodné právo a kontakt',
             'text'  => 'Tieto podmienky sa riadia právom Slovenskej republiky. Kontakt: info@rufusthechurchill.org'],
        ],
    ],
];
$c = $content[$lang] ?? $content['ge'];
?>

<section class="page-header">
  <div class="container">
    <h1><?php echo esc_html($c['title']); ?></h1>
    <p><?php echo esc_html($c['updated']); ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card card-lg">
      <?php foreach ($c['sections'] as $sec) : ?>
      <div class="content-section">
        <h3><?php echo esc_html($sec['title']); ?></h3>
        <p><?php echo esc_html($sec['text']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

</main>
<?php get_footer(); ?>
