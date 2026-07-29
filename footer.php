</main>

<footer class="footer">
    <div class="footer-inner">
      <div class="footer-legal">
        <script>
          document.write('<img class="footer-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-locinfinix.png?v=' + window.assetVersion +
            '" alt="LocInfinix">');
        </script>
        <noscript><img class="footer-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-locinfinix.png" alt="LocInfinix"></noscript>
        <div class="footer-copy">
          <p>LocInfiniX specializes in end-to-end Localization Testing, Internationalization (i18n) Validation,
            Functional Localization Testing, and Automation Solutions, helping global organizations deliver high-quality
            multilingual digital experiences across markets.</p>
          <p>LocInfiniX is the official trade name and dedicated Localization Testing Services business unit of 8NTY
            B.V., a private limited company incorporated under the laws of the Netherlands.</p>
          <p>8NTY B.V. is registered with the Dutch Chamber of Commerce (Kamer van Koophandel - KvK) under registration
            number 88099733, with its registered office at:</p>
          <address>
            Vogellaan 37<br>
            1422 WN Uithoorn<br>
            The Netherlands
          </address>
          <p><a href="mailto:admin@locinfinix.com">admin@locinfinix.com</a></p>
        </div>
      </div>
      <div class="footer-contact">
        <div class="footer-details">
          <h3>India Office</h3>
          <p>Offshore Delivery Center - Pune, India- Coming Soon</p>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© <?php echo date('Y'); ?> LocInfinix</p>
    </div>
  </footer>

  <script>
    const siteScript = document.createElement("script");
    siteScript.src = "script.js?v=" + window.assetVersion;
    document.body.appendChild(siteScript);
  </script>

  <?php wp_footer(); ?>

</body>

</html>