/**
 * Manda Grup Nusantara — Interactive UI & Real-Time User Behavior Telemetry
 */
(function () {
  'use strict';

  const WA_NUMBER = '6281222568883';
  const DISPLAY_PHONE = '081222568883';

  function getTrackEndpoint() {
    if (document.body) {
      const configured = document.body.getAttribute('data-track-url');
      if (configured) return configured;
    }
    return '/track.php';
  }

  function trackBehavior(category, eventName, description, serviceName) {
    if (window.location.protocol === 'file:') return;
    const endpoint = getTrackEndpoint();
    const currentPage = (document.body && document.body.getAttribute('data-page-name')) || 'index.php';
    const payload = JSON.stringify({
      category: category,
      event: eventName,
      description: description,
      service: serviceName || '',
      page: currentPage,
    });

    try {
      if (navigator.sendBeacon) {
        const blob = new Blob([payload], { type: 'application/json' });
        navigator.sendBeacon(endpoint, blob);
      } else if (window.fetch) {
        fetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: payload,
          keepalive: true,
        }).catch(function () {});
      }
    } catch (_) {}
  }

  function init() {
    initStickyHeaderAndNav();
    initQuickPriceBoard();
    initRequirementTabs();
    initFaqAccordion();
    initConsultForm();
    initCopyPhoneButtons();
    initTrackedLinks();
  }

  /* 1. Sticky Header, Mobile Drawer & Active Section Highlight */
  function initStickyHeaderAndNav() {
    const header = document.getElementById('site-header');
    const menuToggle = document.getElementById('menu-toggle');
    const mainNav = document.getElementById('main-nav');
    const navLinks = mainNav ? Array.from(mainNav.querySelectorAll('a[href^="#"]')) : [];

    const updateHeaderScroll = () => {
      if (!header) return;
      header.classList.toggle('is-scrolled', window.scrollY > 16);
    };

    updateHeaderScroll();
    window.addEventListener('scroll', updateHeaderScroll, { passive: true });

    if (menuToggle && mainNav) {
      const closeMenu = () => {
        mainNav.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
      };

      menuToggle.addEventListener('click', () => {
        const isOpen = mainNav.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', String(isOpen));
      });

      navLinks.forEach((link) => {
        link.addEventListener('click', closeMenu);
      });

      document.addEventListener('click', (event) => {
        if (
          mainNav.classList.contains('is-open') &&
          !mainNav.contains(event.target) &&
          !menuToggle.contains(event.target)
        ) {
          closeMenu();
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mainNav.classList.contains('is-open')) {
          closeMenu();
          menuToggle.focus();
        }
      });
    }

    if ('IntersectionObserver' in window && navLinks.length > 0) {
      const sections = navLinks
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);

      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const activeId = '#' + entry.target.id;
            navLinks.forEach((link) => {
              link.classList.toggle('is-active', link.getAttribute('href') === activeId);
            });
          });
        },
        { rootMargin: '-30% 0px -55% 0px' }
      );

      sections.forEach((section) => observer.observe(section));
    }
  }

  /* 2. Quick Price Board & Hash Target Card Highlight + Behavior Track */
  function initQuickPriceBoard() {
    const highlightCard = (targetCard) => {
      if (!targetCard) return;
      document.querySelectorAll('.package-card.is-highlighted').forEach((el) => {
        el.classList.remove('is-highlighted');
      });
      targetCard.classList.add('is-highlighted');
      window.setTimeout(() => {
        targetCard.classList.remove('is-highlighted');
      }, 2200);
    };

    if (window.location.hash && window.location.hash.startsWith('#card-')) {
      const hashTarget = document.getElementById(window.location.hash.slice(1));
      if (hashTarget) {
        highlightCard(hashTarget);
      }
    }

    const quickLinks = document.querySelectorAll('.quick-row[data-service-name], [data-target-card]');
    quickLinks.forEach((link) => {
      link.addEventListener('click', (event) => {
        const cardId = link.getAttribute('data-target-card');
        const serviceName = link.getAttribute('data-service-name') || '';

        if (serviceName) {
          trackBehavior('service', 'click_price_row', 'Mengklik baris harga cepat: ' + serviceName, serviceName);
        }

        const targetCard = cardId ? document.getElementById(cardId) : null;
        if (!targetCard) return;

        event.preventDefault();
        targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        highlightCard(targetCard);
      });
    });
  }

  /* 3. Accessible Tabbed Document Requirements Switcher */
  function initRequirementTabs() {
    const tabButtons = Array.from(document.querySelectorAll('[data-req-tab]'));
    const tabPanels = Array.from(document.querySelectorAll('[data-req-panel]'));

    if (tabButtons.length === 0 || tabPanels.length === 0) return;

    const activateTab = (key, moveFocus, isUserClick) => {
      let chosenService = '';
      tabButtons.forEach((btn) => {
        const active = btn.dataset.reqTab === key;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-selected', String(active));
        btn.tabIndex = active ? 0 : -1;
        if (active) {
          chosenService = btn.getAttribute('data-service-label') || btn.textContent.trim();
          if (moveFocus) btn.focus();
        }
      });

      tabPanels.forEach((panel) => {
        const active = panel.dataset.reqPanel === key;
        panel.hidden = !active;
      });

      if (isUserClick && chosenService) {
        trackBehavior('service', 'switch_requirement_tab', 'Membuka tab syarat dokumen: ' + chosenService, chosenService);
      }
    };

    tabButtons.forEach((btn, index) => {
      btn.addEventListener('click', () => {
        activateTab(btn.dataset.reqTab, false, true);
      });

      btn.addEventListener('keydown', (event) => {
        let nextIndex = null;
        if (event.key === 'ArrowRight') {
          nextIndex = (index + 1) % tabButtons.length;
        } else if (event.key === 'ArrowLeft') {
          nextIndex = (index - 1 + tabButtons.length) % tabButtons.length;
        } else if (event.key === 'Home') {
          nextIndex = 0;
        } else if (event.key === 'End') {
          nextIndex = tabButtons.length - 1;
        }
        if (nextIndex !== null) {
          event.preventDefault();
          activateTab(tabButtons[nextIndex].dataset.reqTab, true, true);
        }
      });
    });

    const initialKey =
      (document.body && document.body.getAttribute('data-initial-req-tab')) ||
      tabButtons[0].dataset.reqTab;
    const validInitial = tabButtons.some((b) => b.dataset.reqTab === initialKey)
      ? initialKey
      : tabButtons[0].dataset.reqTab;
    activateTab(validInitial, false, false);
  }

  /* 4. Exclusive FAQ Accordion + Behavior Track */
  function initFaqAccordion() {
    const faqItems = Array.from(document.querySelectorAll('.faq-item'));
    faqItems.forEach((item) => {
      item.addEventListener('toggle', () => {
        if (!item.open) return;
        faqItems.forEach((other) => {
          if (other !== item && other.open) {
            other.open = false;
          }
        });
        const question = item.querySelector('summary')?.textContent?.trim() || '';
        if (question) {
          trackBehavior('page', 'open_faq', 'Membaca FAQ: ' + question);
        }
      });
    });
  }

  /* 5. Interactive WhatsApp Quick Consultation & Price Estimator */
  function initConsultForm() {
    const form = document.getElementById('wa-consult-form');
    const serviceSelect = document.getElementById('consult-service');
    const estimateValue = document.getElementById('consult-estimate');

    if (!form || !serviceSelect) return;

    const updateEstimate = () => {
      const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
      const priceText = selectedOption ? selectedOption.getAttribute('data-price') : '';
      if (estimateValue && priceText) {
        estimateValue.textContent = priceText;
      }
    };

    serviceSelect.addEventListener('change', () => {
      updateEstimate();
      const val = serviceSelect.value;
      if (val) {
        trackBehavior('service', 'select_consult_service', 'Memilih layanan pada simulator form: ' + val, val);
      }
    });
    updateEstimate();

    form.addEventListener('submit', (event) => {
      event.preventDefault();

      const name = (document.getElementById('consult-name')?.value || '').trim();
      const entityName = (document.getElementById('consult-company')?.value || '').trim();
      const city = (document.getElementById('consult-city')?.value || '').trim();
      const notes = (document.getElementById('consult-notes')?.value || '').trim();
      const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
      const serviceLabel = selectedOption ? selectedOption.value : 'Jasa Legalitas Perusahaan';
      const priceLabel = selectedOption ? selectedOption.getAttribute('data-price') || '' : '';

      trackBehavior(
        'whatsapp',
        'submit_consult_form',
        'Mengirim Form Konsultasi WhatsApp untuk ' + serviceLabel + (city ? ' (Domisili: ' + city + ')' : ''),
        serviceLabel
      );

      const lines = [
        'Halo Manda Grup Nusantara, saya ingin konsultasi layanan legalitas perusahaan:',
        '',
        '• Layanan: ' + serviceLabel + (priceLabel ? ' (' + priceLabel + ')' : ''),
      ];

      if (name) lines.push('• Nama: ' + name);
      if (entityName) lines.push('• Nama Usaha/Badan: ' + entityName);
      if (city) lines.push('• Domisili Usaha: ' + city);
      if (notes) lines.push('• Pertanyaan/Catatan: ' + notes);

      lines.push('', 'Mohon informasi syarat dan langkah selanjutnya. Terima kasih!');

      const waUrl = 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(lines.join('\n'));
      window.open(waUrl, '_blank', 'noopener,noreferrer');
    });
  }

  /* 6. Copy Phone Number */
  function initCopyPhoneButtons() {
    const copyButtons = document.querySelectorAll('[data-copy-phone]');
    const toast = document.getElementById('copy-toast');
    let toastTimer = null;

    const showToast = (message) => {
      if (!toast) return;
      toast.textContent = message;
      toast.classList.add('is-visible');
      window.clearTimeout(toastTimer);
      toastTimer = window.setTimeout(() => {
        toast.classList.remove('is-visible');
      }, 2400);
    };

    const fallbackCopy = (text) => {
      const textarea = document.createElement('textarea');
      textarea.value = text;
      textarea.setAttribute('readonly', '');
      textarea.style.position = 'fixed';
      textarea.style.opacity = '0';
      document.body.appendChild(textarea);
      textarea.select();
      try {
        document.execCommand('copy');
        showToast('Nomor ' + text + ' berhasil disalin!');
      } catch (_) {
        showToast('Nomor kontak: ' + text);
      }
      document.body.removeChild(textarea);
    };

    copyButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        trackBehavior('whatsapp', 'copy_phone', 'Menyalin nomor kontak 081222568883');
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard
            .writeText(DISPLAY_PHONE)
            .then(() => showToast('Nomor ' + DISPLAY_PHONE + ' berhasil disalin!'))
            .catch(() => fallbackCopy(DISPLAY_PHONE));
        } else {
          fallbackCopy(DISPLAY_PHONE);
        }
      });
    });
  }

  /* 7. Tracked CTA Links (WhatsApp & Upload Syarat Clicks) */
  function initTrackedLinks() {
    document.querySelectorAll('[data-track-wa]').forEach((link) => {
      link.addEventListener('click', () => {
        const label = link.getAttribute('data-track-wa') || 'Tombol WhatsApp';
        const srv = link.getAttribute('data-service-name') || '';
        trackBehavior('whatsapp', 'click_whatsapp_cta', 'Klik tombol Hubungi Kami (WA): ' + label, srv);
      });
    });

    document.querySelectorAll('[data-track-service]').forEach((link) => {
      link.addEventListener('click', () => {
        const srv = link.getAttribute('data-track-service') || '';
        if (srv) {
          trackBehavior('service', 'click_upload_syarat_cta', 'Klik tombol Upload Dokumen Syarat untuk ' + srv, srv);
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
