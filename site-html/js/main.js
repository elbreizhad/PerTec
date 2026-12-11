// ==========================================
// PERTEC.FR - JavaScript
// ==========================================

document.addEventListener('DOMContentLoaded', function() {

  // Header scroll effect
  const header = document.querySelector('.header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });

  // Mobile menu
  const menuToggle = document.querySelector('.menu-toggle');
  const mobileMenu = document.querySelector('.mobile-menu');

  if (menuToggle && mobileMenu) {
    const basculer = (ouvrir) => {
      mobileMenu.classList.toggle('active', ouvrir);
      menuToggle.classList.toggle('ouvert', ouvrir);
      menuToggle.setAttribute('aria-expanded', ouvrir ? 'true' : 'false');
      menuToggle.setAttribute('aria-label', ouvrir ? 'Fermer le menu' : 'Ouvrir le menu');
      document.body.style.overflow = ouvrir ? 'hidden' : '';
      if (ouvrir) mobileMenu.scrollTop = 0;
    };
    menuToggle.addEventListener('click', () => basculer(!mobileMenu.classList.contains('active')));

    // Fermer en choisissant un lien, avec Échap, ou si l'écran s'élargit
    mobileMenu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => basculer(false)));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mobileMenu.classList.contains('active')) { basculer(false); menuToggle.focus(); }
    });
    window.addEventListener('resize', () => {
      if (window.innerWidth > 1060 && mobileMenu.classList.contains('active')) basculer(false);
    });
  }

  // Scroll animations - Enhanced 2026
  const animatedElements = document.querySelectorAll('[data-animate]');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible', 'animate');
      }
    });
  }, {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  });

  animatedElements.forEach(el => observer.observe(el));

  // FAQ Accordion
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');

    question.addEventListener('click', () => {
      // Close other items
      faqItems.forEach(other => {
        if (other !== item) {
          other.classList.remove('active');
        }
      });

      item.classList.toggle('active');
    });
  });

  // Contact form handling
  const contactForm = document.getElementById('contact-form');

  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;

      // Loading state
      submitBtn.innerHTML = `
        <svg class="animate-spin" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
          <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/>
        </svg>
        Envoi en cours...
      `;
      submitBtn.disabled = true;

      try {
        const formData = new FormData(contactForm);
        const response = await fetch(contactForm.action, {
          method: 'POST',
          body: formData,
          headers: { 'Accept': 'application/json' }
        });

        if (response.ok) {
          contactForm.innerHTML = `
            <div style="text-align: center; padding: 3rem;">
              <div style="width: 64px; height: 64px; margin: 0 auto 1.5rem; background: rgba(34, 197, 94, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
              </div>
              <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Message envoyé !</h3>
              <p style="color: #9ca3af;">Merci pour votre demande. Je vous recontacte sous 24h.</p>
            </div>
          `;
        } else {
          let detail = 'HTTP ' + response.status;
          try { detail = (await response.json()).message || detail; } catch (_) { /* réponse non JSON */ }
          throw new Error(detail);
        }
      } catch (error) {
        // Suivi : un envoi qui échoue est une demande perdue, à repérer dans l'admin
        if (window.pertecSuivi) window.pertecSuivi('Formulaire contact : échec', error && error.message);
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        alert('Une erreur est survenue. Veuillez réessayer ou me contacter par email.');
      }
    });
  }

  // Scroll to top button
  const scrollTopBtn = document.querySelector('.scroll-top');

  if (scrollTopBtn) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 500) {
        scrollTopBtn.classList.add('visible');
      } else {
        scrollTopBtn.classList.remove('visible');
      }
    });

    scrollTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // Add animation delays to grid items
  document.querySelectorAll('.features-grid > *, .secteurs-grid > *, .testimonials-grid > *, .portfolio-grid > *, .blog-grid > *').forEach((item, index) => {
    item.style.transitionDelay = `${index * 0.1}s`;
  });

});

// CSS for spinner animation (add to style)
const style = document.createElement('style');
style.textContent = `
  @keyframes spin {
    to { transform: rotate(360deg); }
  }
  .animate-spin {
    animation: spin 1s linear infinite;
  }
`;
document.head.appendChild(style);

// Scroll progress indicator - Tendance 2026
const scrollProgress = document.createElement('div');
scrollProgress.className = 'scroll-progress';
document.body.prepend(scrollProgress);

window.addEventListener('scroll', () => {
  const scrollTop = window.scrollY;
  const docHeight = document.documentElement.scrollHeight - window.innerHeight;
  const scrollPercent = (scrollTop / docHeight) * 100;
  scrollProgress.style.width = scrollPercent + '%';
});

// Formulaire de contact prérempli depuis l'aperçu interactif (?projet=…&entreprise=…)
(function () {
  var params = new URLSearchParams(window.location.search);
  var projet = document.getElementById('projet');
  var entreprise = document.getElementById('entreprise');
  if (projet && params.get('projet') && projet.querySelector('option[value="' + CSS.escape(params.get('projet')) + '"]')) {
    projet.value = params.get('projet');
  }
  if (entreprise && params.get('entreprise') && !entreprise.value) {
    entreprise.value = params.get('entreprise').slice(0, 60);
  }
})();

