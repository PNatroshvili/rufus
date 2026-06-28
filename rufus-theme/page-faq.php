<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();

$faqs = [
    'ge' => [
        ['q' => 'რატომ თავშესაფრები და არა ქუჩის ძაღლები?', 'a' => 'რადგან თავშესაფრები საშუალებას გვაძლევს გავწიოთ გადამოწმებული, გაზომვადი დახმარება. ქუჩაში დახმარება მნიშვნელოვანია, მაგრამ თავშესაფრის მხარდაჭერა უფრო ადვილი დოკუმენტაციისთვის და გამჭვირვალობისთვის.'],
        ['q' => 'თავშესაფრებს შეუძლიათ საკუთარი ხარჯებით — რატომ სჭირდებათ დახმარება?', 'a' => 'თავშესაფრების უმეტესობა მუდმივ ნაკლებობაში მუშაობს. საკვები ერთ-ერთი ყველაზე დიდი მიმდინარე ხარჯია.'],
        ['q' => 'რა არის „ნუტრიონი"?', 'a' => '1 ნუტრიონი = 150გ მშრალი საკვები. ეს დაახლოებითი დაგეგმვის ერთეულია. ჩვენი ანგარიშები ყოველთვის აჩვენებს რეალურ კილოგრამებს.'],
        ['q' => 'კომპანიას შეუძლია შეწირულობა?', 'a' => 'დიახ. ჩვენ შეგვიძლია მოვამზადოთ თანამშრომლობის წინადადება. მოგვწერეთ.'],
    ],
    'en' => [
        ['q' => 'Why shelters, not street dogs?',                         'a' => 'Because shelters let us deliver verified, measurable help. Street outreach matters, but shelter support is easier to document consistently for a transparency-first model.'],
        ['q' => 'But shelters can feed themselves... why do they need help?', 'a' => 'Most shelters operate under constant shortage. Food is one of the biggest ongoing costs. Even when a shelter has support, it is often inconsistent.'],
        ['q' => 'What is a Nutrition unit?',                              'a' => '1 Nutrition Unit = 150g of dry food delivered. It is an approximate planning unit. Our reports always show the real kilograms delivered.'],
        ['q' => 'Can I donate as a company?',                             'a' => 'Yes. We can prepare a clear cooperation proposal. Contact us and we will reply with the next steps.'],
    ],
    'sk' => [
        ['q' => 'Prečo útulky, nie túlavé psy?',                         'a' => 'Pretože útulky nám umožňujú poskytovať overiteľnú, merateľnú pomoc.'],
        ['q' => 'Čo je to nutričná jednotka?',                            'a' => '1 nutričná jednotka = 150 g suchého krmiva. Naše správy vždy zobrazujú skutočné kilogramy.'],
        ['q' => 'Môžem darovať ako firma?',                               'a' => 'Áno. Kontaktujte nás a pripravíme návrh spolupráce.'],
    ],
];
$faq_items = $faqs[$lang] ?? $faqs['ge'];
$titles    = ['ge' => 'ხშირად დასმული კითხვები', 'en' => 'Frequently Asked Questions', 'sk' => 'Často kladené otázky'];
$more_lbl  = ['ge' => 'დამატებითი კითხვები?',      'en' => 'Have more questions?',         'sk' => 'Máte ďalšie otázky?'];
$contact_lbl = ['ge' => 'კონტაქტი', 'en' => 'Contact Us', 'sk' => 'Kontaktujte nás'];
?>

<section class="page-header">
  <div class="container">
    <h1><?php echo esc_html($titles[$lang] ?? $titles['ge']); ?></h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card card-lg">
      <div class="faq-list">
        <?php foreach ($faq_items as $i => $item) : ?>
        <div class="faq-item" id="faq-<?php echo esc_attr($i); ?>">
          <button class="faq-question" onclick="toggleFaq(this)" type="button">
            <?php echo esc_html($item['q']); ?>
            <span class="faq-icon"></span>
          </button>
          <div class="faq-answer">
            <div class="faq-answer-inner">
              <p><?php echo esc_html($item['a']); ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container text-center">
    <p class="mb-3"><?php echo esc_html($more_lbl[$lang] ?? $more_lbl['ge']); ?></p>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-secondary">
      <?php echo esc_html($contact_lbl[$lang] ?? $contact_lbl['ge']); ?>
    </a>
  </div>
</section>

</main>

<script>
function toggleFaq(btn) {
  var item = btn.closest('.faq-item');
  var isOpen = item.classList.contains('active');
  document.querySelectorAll('.faq-item.active').forEach(function(el) {
    el.classList.remove('active');
    el.querySelector('.faq-answer').style.maxHeight = null;
  });
  if (!isOpen) {
    item.classList.add('active');
    var answer = item.querySelector('.faq-answer');
    answer.style.maxHeight = answer.scrollHeight + 'px';
  }
}
</script>

<?php get_footer(); ?>
