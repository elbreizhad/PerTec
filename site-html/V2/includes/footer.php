  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-brand">
          <a href="/">
            <img src="<?= asset('/images/logo-pertec.svg') ?>" alt="Pertec" style="height: 40px;">
          </a>
          <p>Sites internet clé en main pour les TPE de l'Eure et les entreprises de sécurité privée partout en France. Basé à Évreux.</p>
          <a href="/contact" class="btn btn-primary" style="margin-top: 1.25rem; padding: 0.75rem 1.5rem; font-size: 0.875rem;">Demander un devis</a>
        </div>

        <div class="footer-col">
          <h4>Offres</h4>
          <ul>
            <li><a href="/services">Site clé en main</a></li>
            <li><a href="/secteurs/securite-privee">Sécurité privée</a></li>
            <li><a href="/sur-mesure">Projets sur mesure</a></li>
            <li><a href="/tarifs">Tarifs</a></li>
            <li><a href="/realisations">Réalisations</a></li>
            <li><a href="/secteurs/">Tous les secteurs</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Villes</h4>
          <ul>
            <li><a href="/creation-site-internet/evreux">Évreux</a></li>
            <li><a href="/creation-site-internet/vernon">Vernon</a></li>
            <li><a href="/creation-site-internet/louviers">Louviers</a></li>
            <li><a href="/creation-site-internet/rouen">Rouen</a></li>
            <li><a href="/creation-site-internet/bernay">Bernay</a></li>
            <li><a href="/zone-intervention">Toute la zone →</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Pertec</h4>
          <ul>
            <li><a href="/a-propos">À propos</a></li>
            <li><a href="/conseils/">Conseils</a></li>
            <li><a href="/contact">Contact</a></li>
            <li>Évreux, Normandie</li>
            <li>contact@pertec.fr</li>
            <li>Lun - Ven : 9h - 18h</li>
            <li><a href="<?= GOOGLE_BUSINESS_URL ?>" target="_blank" rel="noopener">★ Avis Google</a></li>
          </ul>
        </div>
      </div>

      <nav class="footer-secteurs" aria-label="Sites par secteur">
        <span>Sites par secteur :</span>
        <a href="/secteurs/securite-privee">Sécurité privée</a><a href="/secteurs/artisan">Artisans</a><a href="/secteurs/plombier">Plombiers</a><a href="/secteurs/commerces">Commerces</a><a href="/secteurs/restaurant">Restaurants</a><a href="/secteurs/professions-liberales">Professions libérales</a><a href="/secteurs/coiffeur">Coiffeurs</a><a href="/secteurs/therapeute">Thérapeutes</a><a href="/secteurs/gite">Gîtes</a><a href="/secteurs/auto-ecole">Auto-écoles</a><a href="/secteurs/traiteur">Traiteurs</a><a href="/secteurs/">Tous</a>
      </nav>

      <div class="footer-bottom">
        <p>© <?= date('Y') ?> Pertec.fr - Création de sites internet</p>
        <div class="footer-legal">
          <a href="/mentions-legales">Mentions légales</a>
          <a href="/politique-confidentialite">Confidentialité</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scroll to top -->
  <button class="scroll-top" aria-label="Retour en haut">
    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
    </svg>
  </button>

  <!-- JavaScript -->
  <script src="<?= asset('/js/main.js') ?>"></script>
<?php if (!empty($GLOBALS['suiviPv'])): ?>
  <script src="<?= asset('/js/suivi.js') ?>" data-pv="<?= $GLOBALS['suiviPv'] ?>" defer></script>
<?php endif; ?>
<?= $extraScripts ?? '' ?>
</body>
</html>
