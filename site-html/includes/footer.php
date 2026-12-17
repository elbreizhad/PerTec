  </main>
  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-brand">
          <a href="/" class="logo logo-clair">
            <svg class="logo-ico" viewBox="2 6 44 40" width="34" height="31" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="8" width="32" height="26" rx="3"/><circle cx="10" cy="13" r="1.5" fill="currentColor" stroke="none"/><circle cx="16" cy="13" r="1.5" fill="currentColor" stroke="none"/><circle cx="22" cy="13" r="1.5" fill="currentColor" stroke="none"/><path d="M4 18h32"/><path d="M10 30l6-6 6 6 4-4 6 6" stroke-width="1.6"/><circle cx="28" cy="24" r="2" fill="currentColor" stroke="none"/><path d="M34 32v10l4-4 4 6 2-2-4-6h4z" fill="currentColor" stroke="none"/></svg><span class="logo-nom">Per<span>tec</span></span>
          </a>
          <p>Sites internet clé en main pour les TPE de l'Eure et les entreprises de sécurité privée partout en France. Basé à Évreux.</p>
          <a href="/devis" class="btn btn-primary" style="margin-top: 1.25rem; padding: 0.75rem 1.5rem; font-size: 0.875rem;">Demander un devis</a>
        </div>

        <div class="footer-col">
          <h2>Offres</h2>
          <ul>
            <li><a href="/services">Site clé en main</a></li>
            <li><a href="/referencement">Référencement et performance</a></li>
            <li><a href="/assistant-ia">Assistant IA pour site internet</a></li>
            <li><a href="/secteurs/securite-privee">Sécurité privée</a></li>
            <li><a href="/secteurs/societe-gardiennage">Site pour société de gardiennage</a></li>
            <li><a href="/secteurs/centre-formation-securite">Site pour centre de formation</a></li>
            <li><a href="/sur-mesure">Outils métier</a></li>
            <li><a href="/tarifs">Tarifs</a></li>
            <li><a href="/devis">Devis en ligne</a></li>
            <li><a href="/pack-creation">Pack Création</a></li>
            <li><a href="/realisations">Réalisations</a></li>
            <li><a href="/secteurs/">Tous les secteurs</a></li>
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
            <li><a href="/outils/">Outils gratuits</a></li>
            <li><a href="/outils/planning-agent-securite">Planning agents de sécurité</a></li>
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
        <a href="/secteurs/securite-privee">Sécurité privée</a><a href="/secteurs/artisan">Artisans</a><a href="/secteurs/plombier">Plombiers</a><a href="/secteurs/commerces">Commerces</a><a href="/secteurs/restaurant">Restaurants</a><a href="/secteurs/professions-liberales">Professions libérales</a><a href="/secteurs/coiffeur">Coiffeurs</a><a href="/secteurs/therapeute">Thérapeutes</a><a href="/secteurs/gite">Gîtes</a><a href="/secteurs/auto-ecole">Auto-écoles</a><a href="/secteurs/vtc-taxi">VTC et taxis</a><a href="/secteurs/traiteur">Traiteurs</a><a href="/secteurs/">Tous</a>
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
<?php require_once __DIR__ . '/assistant.php'; if (assistant_disponible()): ?>
  <link rel="stylesheet" href="<?= asset('/css/assistant.css') ?>">
  <script src="<?= asset('/js/assistant.js') ?>" data-url="<?= SITE_BASE ?>/assistant.php" defer></script>
<?php endif; ?>
<?= $extraScripts ?? '' ?>
</body>
</html>
