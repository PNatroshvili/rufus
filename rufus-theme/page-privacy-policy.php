<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();

$content = [
    'ge' => [
        'title' => 'კონფიდენციალურობის პოლიტიკა',
        'sections' => [
            ['title' => 'რა მონაცემებს ვაგროვებთ',
             'text'  => 'ჩვენ შეიძლება შევაგროვოთ: საკონტაქტო ინფორმაცია (ელფოსტა), თუ მხარდაჭერისთვის გვწერთ; დონაციის ტრანზაქციის მეტამონაცემები (თანხა, დრო, რეფერენსი, სტატუსი); ტექნიკური მონაცემები (IP მისამართი, ბრაუზერი, ქუქები) უსაფრთხოებისა და ანალიტიკისთვის.'],
            ['title' => 'გადახდები',
             'text'  => 'ბარათით გადახდებს ამუშავებს გადახდის სერვისის პროვაიდერი (ČSOB / GP WebPay). ჩვენ არ ვინახავთ ბარათის სრულ მონაცემებს. ბარათის მონაცემებს ამუშავებს თავად გადახდის პროვაიდერი საკუთარი უსაფრთხოების წესების მიხედვით.'],
            ['title' => 'რატომ ვამუშავებთ მონაცემებს',
             'text'  => 'მონაცემებს ვამუშავებთ: დონაციის დამუშავებისა და დადასტურებისთვის; მხარდაჭერის მოთხოვნებზე საპასუხოდ; კანონიერი ვალდებულებების შესასრულებლად (ბუღალტერია, თაღლითობის პრევენცია); ვებსაიტის უსაფრთხოებისთვის.'],
            ['title' => 'მონაცემთა შენახვა',
             'text'  => 'ტრანზაქციის ჩანაწერებს ვინახავთ სამართლებრივი და საბუღალტრო ვალდებულებების შესაბამისად. მხარდაჭერის მიმოწერას მხოლოდ საჭირო პერიოდისთვის ვინახავთ.'],
            ['title' => 'თქვენი უფლებები',
             'text'  => 'შეგიძლიათ მოითხოვოთ თქვენს პერსონალურ მონაცემებზე წვდომა, მათი შესწორება ან წაშლა. შეგიძლიათ გააპროტესტოთ გარკვეული სახის დამუშავება და მიმართოთ მონაცემთა დაცვის ორგანოს.'],
            ['title' => 'ქუქები',
             'text'  => 'ჩვენ ვიყენებთ აუცილებელ ქუქებს უსაფრთხოებისა და საიტის გამართული მუშაობისთვის. ანალიტიკური ქუქები, თუ გამოყენებული იქნება, ცალკე იქნება აღნიშნული.'],
        ],
    ],
    'en' => [
        'title' => 'Privacy Policy',
        'sections' => [
            ['title' => 'What data we collect',
             'text'  => 'We may collect: contact information (email) if you write to us for support; donation transaction metadata (amount, time, reference, status); technical data (IP address, browser, cookies) for security and basic analytics.'],
            ['title' => 'Payments',
             'text'  => 'Card payments are processed by a payment service provider (ČSOB / GP WebPay). We do not store full card details. Card data is handled by the payment provider under their own security and privacy rules.'],
            ['title' => 'Why we process data',
             'text'  => 'We process data to: process and confirm your donation; respond to support requests; fulfil legal obligations (accounting, fraud prevention); protect the website from misuse.'],
            ['title' => 'Data retention',
             'text'  => 'Transaction records are kept as long as legal and accounting obligations require. Support correspondence is kept only for as long as needed to resolve the specific issue.'],
            ['title' => 'Your rights',
             'text'  => 'You can request access to, correction of, or deletion of your personal data where applicable. You can object to certain processing and contact the relevant data protection authority.'],
            ['title' => 'Cookies',
             'text'  => 'We use essential cookies for security and proper site operation. Optional analytics cookies, if used, will be noted separately and processed with consent where required.'],
        ],
    ],
    'sk' => [
        'title' => 'Zásady ochrany osobných údajov',
        'sections' => [
            ['title' => 'Aké údaje zbierame',
             'text'  => 'Môžeme zbierať: kontaktné informácie (e-mail), ak nás kontaktujete; metadáta transakcií darov; technické údaje (IP adresa, prehliadač, cookies) na bezpečnosť a analytiku.'],
            ['title' => 'Platby',
             'text'  => 'Platby kartou spracúva poskytovateľ platobných služieb (ČSOB / GP WebPay). Úplné údaje o karte neukladáme.'],
            ['title' => 'Prečo spracúvame údaje',
             'text'  => 'Údaje spracúvame na: spracovanie a potvrdenie daru; odpovede na žiadosti o podporu; plnenie zákonných povinností; ochranu webovej stránky.'],
            ['title' => 'Uchovávanie údajov',
             'text'  => 'Záznamy transakcií uchovávame podľa zákonných a účtovných požiadaviek. Korešpondenciu podpory len po dobu potrebnú na riešenie daného problému.'],
            ['title' => 'Vaše práva',
             'text'  => 'Môžete požiadať o prístup, opravu alebo vymazanie svojich osobných údajov. Môžete namietať proti určitému spracovaniu a kontaktovať príslušný orgán na ochranu údajov.'],
            ['title' => 'Cookies',
             'text'  => 'Používame nevyhnutné cookies na bezpečnosť a správne fungovanie stránky. Analytické cookies, ak sa použijú, budú uvedené samostatne.'],
        ],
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
      <p style="margin-bottom:1.5rem;">Rufus The Churchill, o.z.</p>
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
