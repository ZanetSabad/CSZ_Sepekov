<footer class="site-footer">

  <div class="container footer-grid">

    <div class="footer-brand">

      <div class="footer-logo">
        <img 
          src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png"
          alt="Logo ČSŽ Sepekov"
        >
      </div>

      <div>
        <h3>ČSŽ Sepekov</h3>

        <p>
          Český svaz žen v Sepekově pořádá komunitní akce,
          výlety, programy pro děti a podporuje místní tradice.
        </p>
      </div>

    </div>

    <div>

      <h4>Menu</h4>

      <?php
      wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
      ]);
      ?>

    </div>

    <div>

      <h4>Kontakt</h4>

      <p>
        Sepekov
      </p>

      <p>
        Facebook ČSŽ Sepekov
      </p>

      <p>
        info@sepekov.cz
      </p>

    </div>

  </div>

  <div class="footer-bottom">
    © <?php echo date('Y'); ?> ČSŽ Sepekov
  </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
