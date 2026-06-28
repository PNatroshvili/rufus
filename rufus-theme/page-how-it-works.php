<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();

$content = [
    'ge' => [
        'title' => 'როგორ მუშაობს',
        'steps' => [
            [
                'title' => 'ნაბიჯი 1: თქვენ აკეთებთ დონაცია',
                'text'  => 'ირჩევთ ნუტრიონის პაკეტს, ხოლო თქვენი დონაცია ავტომატურად მიემართება პარტნიორი თავშესაფრების მხარდასაჭერად მომდევნო DROP-ის ფარგლებში. ანგარიშგებისთვის დახმარებას ვთვლით საკვების მიახლოებით რაოდენობაში, რეალური ფასებისა და მიწოდებული კილოგრამების საფუძველზე. საორიენტაციოდ ვიყენებთ წესს: 1 ნუტრიონი = დაახლოებით 150 გრამ მიწოდებულ მშრალ საკვებს.',
            ],
            [
                'title' => 'ნაბიჯი 2: ჩვენ ვაწვდით დახმარებას',
                'text'  => 'ვყიდულობთ მშრალ საკვებს ან წინასწარ შეთანხმებულ სხვა აუცილებელ ნივთებს და ვაწვდით მათ პარტნიორ თავშესაფრებს.',
            ],
            [
                'title' => 'ნაბიჯი 3: ვაქვეყნებთ მტკიცებულებას',
                'text'  => 'ყოველი მიწოდების შემდეგ ვაქვეყნებთ მტკიცებულებას: ფოტოებს, ჩაბარების დადასტურებას და მოკლე საჯარო ანგარიშს, სადაც ჩანს მიწოდებული კილოგრამების საერთო რაოდენობა და ამ კილოგრამებიდან გამოთვლილი მიახლოებითი ნუტრიონები.',
            ],
            [
                'title' => 'მიუსაფარი ცხოველები — რთული ფაზა',
                'text'  => 'ბევრი ადამიანი კითხულობს იმ ძაღლებზეც, რომლებიც ჯერ კიდევ ქუჩაში ცხოვრობენ. ჩვენ თავშესაფრებით ვიწყებთ, რადგან ეს დახმარების მიწოდების ყველაზე სანდო და მარტივად დასადასტურებელი გზაა. მხოლოდ თავშესაფრების გაძლიერების გზით არის შესაძლებელი მიუსაფარი ცხოველების სისტემაში დამატება.',
            ],
            [
                'title' => 'სიზუსტე',
                'text'  => 'საკვების საჭიროება თითოეული ძაღლისთვის განსხვავდება. გვერდზე ნაჩვენები ნუტრიონის რაოდენობა მიახლოებითი საორიენტაციო მონაცემია. ყველაზე ობიექტური მაჩვენებელია რეალურად ნაყიდი და მიწოდებული კილოგრამები, რომლებსაც ჩვენს ანგარიშებში ვაქვეყნებთ.',
            ],
        ],
        'cta' => 'გამოკვებე ცხოველი',
    ],
    'en' => [
        'title' => 'How It Works',
        'steps' => [
            [
                'title' => 'Step 1: You donate',
                'text'  => 'You choose a nutrition pack and your donation is directed toward the next DROP delivery for our partner shelters. We track support in approximate food quantities based on real prices and kilograms delivered. Our planning rule: 1 Nutrition Unit ≈ 150g of dry food delivered.',
            ],
            [
                'title' => 'Step 2: We deliver support',
                'text'  => 'We purchase dry food or prior-agreed essential supplies and deliver them directly to partner shelters.',
            ],
            [
                'title' => 'Step 3: We publish proof',
                'text'  => 'After every delivery we publish photos, a delivery confirmation, and a short public report showing the total kilograms delivered and the approximate nutrition units calculated from those kilograms.',
            ],
            [
                'title' => 'Street dogs — the hard part',
                'text'  => 'Many people ask about dogs still living on the street. We start with shelters because it is the most reliable and verifiable way to deliver help. Only by strengthening shelters can we build the capacity to systematically support street animals too.',
            ],
            [
                'title' => 'A note on accuracy',
                'text'  => 'Food needs vary by dog size, health, and activity level. Nutrition unit counts shown on profiles are approximate planning figures. The most objective measure is the real kilograms purchased and delivered, which we always show in our reports.',
            ],
        ],
        'cta' => 'Help a Dog Today',
    ],
    'sk' => [
        'title' => 'Ako to funguje',
        'steps' => [
            [
                'title' => 'Krok 1: Darujete',
                'text'  => 'Vyberiete balík výživy a váš dar smeruje k ďalšej dodávke DROP pre partnerské útulky. Pravidlo: 1 nutričná jednotka ≈ 150 g doručeného suchého krmiva.',
            ],
            [
                'title' => 'Krok 2: Dodávame pomoc',
                'text'  => 'Kupujeme suché krmivo alebo vopred dohodnuté základné potreby a dodávame ich priamo do partnerských útulkov.',
            ],
            [
                'title' => 'Krok 3: Zverejňujeme dôkazy',
                'text'  => 'Po každej dodávke zverejňujeme fotografie, potvrdenie o dodaní a krátku verejnú správu so skutočnými kilogramami a vypočítanými nutričnými jednotkami.',
            ],
            [
                'title' => 'Túlavé psy — náročná fáza',
                'text'  => 'Začíname s útulkami, pretože je to najspoľahlivejší a najľahšie overiteľný spôsob pomoci. Len posilňovaním útulkov môžeme systematicky pomáhať aj túlavým zvieratám.',
            ],
            [
                'title' => 'Poznámka k presnosti',
                'text'  => 'Potreba krmiva sa líši podľa veľkosti, zdravia a aktivity psa. Počty nutričných jednotiek sú orientačné. Najobjektívnejší ukazovateľ sú skutočné kilogramy, ktoré vždy uvádzame v správach.',
            ],
        ],
        'cta' => 'Pomôžte psovi dnes',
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
      <?php foreach ($c['steps'] as $step) : ?>
      <div class="content-section">
        <h3><?php echo esc_html($step['title']); ?></h3>
        <p><?php echo esc_html($step['text']); ?></p>
      </div>
      <?php endforeach; ?>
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
