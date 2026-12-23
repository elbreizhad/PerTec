  </main>
  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-brand">
          <a href="/" class="logo logo-clair">
            <svg class="logo-ico" viewBox="2 6 44 40" width="34" height="31" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="8" width="32" height="26" rx="3"/><circle cx="10" cy="13" r="1.5" fill="currentColor" stroke="none"/><circle cx="16" cy="13" r="1.5" fill="currentColor" stroke="none"/><circle cx="22" cy="13" r="1.5" fill="currentColor" stroke="none"/><path d="M4 18h32"/><path d="M10 30l6-6 6 6 4-4 6 6" stroke-width="1.6"/><circle cx="28" cy="24" r="2" fill="currentColor" stroke="none"/><path d="M34 32v10l4-4 4 6 2-2-4-6h4z" fill="currentColor" stroke="none"/></svg><span class="logo-nom">Per<span>tec</span></span>
          </a>
          <p>Sites internet clé en main pour toutes les entreprises, avec une spécialité : la sécurité privée. Basé à Évreux, j'interviens partout en France.</p>
          <a href="/devis" class="btn btn-primary" style="margin-top: 1.25rem; padding: 0.75rem 1.5rem; font-size: 0.875rem;">Mon devis gratuit immédiat</a>
        </div>

        <div class="footer-col">
          <h2>Services</h2>
          <ul>
            <li><a href="/services">Site clé en main</a></li>
            <li><a href="/referencement">Référencement et performance</a></li>
            <li><a href="/sur-mesure">Outils métier sur mesure</a></li>
            <li><a href="/assistant-ia">Assistant IA pour site internet</a></li>
            <li><a href="/developpeur-full-stack-ia">Développeur full-stack IA</a></li>
            <li><a href="/tarifs">Tarifs</a></li>
            <li><a href="/pack-creation">Pack Création</a></li>
            <li><a href="/realisations">Réalisations</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h2>Secteurs</h2>
          <ul>
            <li><a href="/secteurs/securite-privee">Sécurité privée</a></li>
            <li><a href="/secteurs/societe-gardiennage">Gardiennage</a></li>
            <li><a href="/secteurs/centre-formation-securite">Centres de formation</a></li>
            <li><a href="/outils/">Outils gratuits pour agents</a></li>
            <li><a href="/secteurs/artisan">Artisans</a></li>
            <li><a href="/secteurs/commerces">Commerces</a></li>
            <li><a href="/secteurs/restaurant">Restaurants</a></li>
            <li><a href="/secteurs/">Tous les secteurs →</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h2>Villes</h2>
          <ul>
            <li><a href="/creation-site-internet/evreux">Évreux</a></li>
            <li><a href="/creation-site-internet/vernon">Vernon</a></li>
            <li><a href="/creation-site-internet/louviers">Louviers</a></li>
            <li><a href="/creation-site-internet/rouen">Rouen</a></li>
            <li><a href="/creation-site-internet/bernay">Bernay</a></li>
            <li><a href="/creation-site-internet/dreux">Dreux</a></li>
            <li><a href="/creation-site-internet/chartres">Chartres</a></li>
            <li><a href="/zone-intervention">Toute la zone →</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h2>Pertec</h2>
          <ul>
            <li><a href="/a-propos">À propos</a></li>
            <li><a href="/conseils/">Conseils</a></li>
            <li><a href="/contact">Contact</a></li>
            <li>Évreux, Normandie</li>
            <li><a href="tel:<?= PERTEC_TEL_INTL ?>"><?= PERTEC_TEL ?></a></li>
            <li>contact@pertec.fr</li>
            <li>Lun - Ven : 9h - 18h</li>
            <li><a href="<?= GOOGLE_BUSINESS_URL ?>" target="_blank" rel="noopener">★ Avis Google</a></li>
          </ul>
        </div>
      </div>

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

  <!-- Barre fixe sur téléphone : appeler, devis, question à l'assistant (sinon page Contact) -->
<?php require_once __DIR__ . '/assistant.php'; $avecAssistant = assistant_disponible(); ?>
  <nav class="barre-mobile" aria-label="Contact rapide">
    <a href="tel:<?= PERTEC_TEL_INTL ?>" data-track="Barre mobile : appeler">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.4c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/></svg>
      <span>Appeler</span>
    </a>
    <a href="/devis" class="barre-devis" data-track="Barre mobile : devis">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/></svg>
      <span>Devis immédiat</span>
    </a>
    <a href="/contact"<?= $avecAssistant ? ' data-barre-question' : '' ?> data-track="Barre mobile : question">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 10h8M8 14h5M21 12a8.5 8.5 0 0 1-12.4 7.5L3 21l1.6-5.1A8.5 8.5 0 1 1 21 12z"/></svg>
      <span><?= $avecAssistant ? 'Question IA' : 'Écrire' ?></span>
    </a>
  </nav>

  <!-- JavaScript -->
  <script src="<?= asset('/js/main.js') ?>"></script>
  <script src="<?= asset('/js/menu.js') ?>" defer></script>
<?php if (!empty($GLOBALS['suiviPv'])): ?>
  <script src="<?= asset('/js/suivi.js') ?>" data-pv="<?= $GLOBALS['suiviPv'] ?>" defer></script>
<?php endif; ?>
<?php if ($avecAssistant): ?>
  <link rel="stylesheet" href="<?= asset('/css/assistant.css') ?>">
  <script src="<?= asset('/js/assistant.js') ?>" data-url="<?= SITE_BASE ?>/assistant.php" defer></script>
<?php endif; ?>
<?= $extraScripts ?? '' ?>
</body>
</html>
