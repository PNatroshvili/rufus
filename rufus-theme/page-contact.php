<?php get_header(); ?>

<main>
<?php
$lang = rufus_lang();

$titles   = ['ge' => 'კონტაქტი',  'en' => 'Contact',      'sk' => 'Kontakt'];
$org_lbl  = ['ge' => 'ორგანიზაცია', 'en' => 'Organization', 'sk' => 'Organizácia'];
$email_lbl = ['ge' => 'ელფოსტა',  'en' => 'Email',         'sk' => 'E-mail'];
$phone_lbl = ['ge' => 'ტელეფონი', 'en' => 'Phone',         'sk' => 'Telefón'];
$note     = [
    'ge' => 'ჩვენ ვცდილობთ ყველა შეტყობინებაზე 48 საათში ვუპასუხოთ.',
    'en' => 'We aim to reply to all messages within 48 hours.',
    'sk' => 'Snažíme sa odpovedať na všetky správy do 48 hodín.',
];
?>

<section class="page-header">
  <div class="container"><h1><?php echo esc_html($titles[$lang] ?? $titles['ge']); ?></h1></div>
</section>

<section class="section">
  <div class="container">
    <div class="card card-lg">

      <h2 class="mb-4">Rufus The Churchill, o. z.</h2>

      <div class="contact-info">

        <div class="contact-item">
          <div class="contact-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
            </svg>
          </div>
          <div class="contact-details">
            <h4><?php echo esc_html($org_lbl[$lang] ?? $org_lbl['ge']); ?></h4>
            <p>IČO: 57438498</p>
            <p>VVS/1-900/90-73632 — Krásna 433/15, 900 41 Rovinka, Slovakia</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
            </svg>
          </div>
          <div class="contact-details">
            <h4><?php echo esc_html($email_lbl[$lang] ?? $email_lbl['ge']); ?></h4>
            <p><a href="mailto:info@rufusthechurchill.org">info@rufusthechurchill.org</a></p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
          </div>
          <div class="contact-details">
            <h4><?php echo esc_html($phone_lbl[$lang] ?? $phone_lbl['ge']); ?></h4>
            <p><a href="tel:+421948908626">+421 948 908 626</a></p>
          </div>
        </div>

      </div>

      <div class="mt-4" style="padding:1.5rem;background:rgba(232,131,74,.1);border-radius:var(--radius-md);">
        <p class="mb-0" style="font-size:.9rem;"><?php echo esc_html($note[$lang] ?? $note['ge']); ?></p>
      </div>

    </div>
  </div>
</section>

</main>
<?php get_footer(); ?>
