<footer class="footer">
  <div class="container">
    <div class="footer-content">
      <?php
      $lang = rufus_lang();
      $links = [
          'ge' => ['terms' => 'დონაციის წესები და პირობები', 'privacy' => 'კონფიდენციალურობის პოლიტიკა', 'copy' => '© 2026 Rufus The Churchill, o. z. ყველა უფლება დაცულია.'],
          'en' => ['terms' => 'Terms & Donation Policy',      'privacy' => 'Privacy Policy',                'copy' => '© 2026 Rufus The Churchill, o. z. All rights reserved.'],
          'sk' => ['terms' => 'Podmienky a politika darov',   'privacy' => 'Zásady ochrany súkromia',       'copy' => '© 2026 Rufus The Churchill, o. z. Všetky práva vyhradené.'],
      ];
      $l = $links[$lang] ?? $links['ge'];
      ?>

      <div class="footer-links">
        <a href="<?php echo esc_url(home_url('/terms/')); ?>"><?php echo esc_html($l['terms']); ?></a>
        <span style="color:var(--text-light);">|</span>
        <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php echo esc_html($l['privacy']); ?></a>
      </div>

      <div class="footer-social-icons" aria-label="Social media links">
        <a href="https://www.instagram.com/rufusthechurchill" target="_blank" rel="noopener noreferrer" title="Instagram">
          <svg viewBox="0 0 24 24" aria-hidden="true" width="23" height="23">
            <defs>
              <linearGradient id="igGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%"   stop-color="#feda75"/>
                <stop offset="35%"  stop-color="#fa7e1e"/>
                <stop offset="65%"  stop-color="#d62976"/>
                <stop offset="100%" stop-color="#4f5bd5"/>
              </linearGradient>
            </defs>
            <rect x="3" y="3" width="18" height="18" rx="5" fill="url(#igGrad)"/>
            <circle cx="12" cy="12" r="4" fill="none" stroke="#fff" stroke-width="2"/>
            <circle cx="17.2" cy="6.8" r="1.2" fill="#fff"/>
          </svg>
        </a>
        <a href="https://www.facebook.com/profile.php?id=61583384199866" target="_blank" rel="noopener noreferrer" title="Facebook">
          <svg viewBox="0 0 24 24" aria-hidden="true" width="23" height="23">
            <circle cx="12" cy="12" r="10" fill="#1877F2"/>
            <path d="M14.8 8.8h-1.6c-.5 0-.7.2-.7.8v1.2h2.2l-.3 2.2h-1.9v5.7h-2.4V13H8.2v-2.2h1.9V9.3c0-2 1.2-3.1 3-3.1.9 0 1.6.1 1.8.1v2.5z" fill="#fff"/>
          </svg>
        </a>
      </div>

      <p class="footer-copyright"><?php echo esc_html($l['copy']); ?></p>
    </div>
  </div>
</footer>

<div class="mascot" title="Hi! I'm Rufus!">
  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>"
       alt="Rufus" style="width:76px;height:auto;">
</div>

<?php wp_footer(); ?>
</body>
</html>
