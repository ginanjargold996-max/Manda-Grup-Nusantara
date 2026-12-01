(function () {
  'use strict';

  /* 1. Tab Switcher Login vs Register di auth.php */
  var authTabs = document.querySelectorAll('[data-auth-tab]');
  var loginPanel = document.getElementById('auth-panel-login');
  var registerPanel = document.getElementById('auth-panel-register');

  function setAuthMode(mode) {
    if (!loginPanel || !registerPanel) return;
    var isLogin = mode === 'login';
    loginPanel.hidden = !isLogin;
    registerPanel.hidden = isLogin;

    authTabs.forEach(function (tab) {
      var active = tab.getAttribute('data-auth-tab') === mode;
      tab.classList.toggle('is-active', active);
      tab.setAttribute('aria-selected', String(active));
    });
  }

  authTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      setAuthMode(tab.getAttribute('data-auth-tab'));
    });
  });

  document.querySelectorAll('[data-switch-auth]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      setAuthMode(btn.getAttribute('data-switch-auth'));
    });
  });

  /* 2. Tombol Lihat / Sembunyikan Password */
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var inputId = btn.getAttribute('data-toggle-password');
      var input = inputId ? document.getElementById(inputId) : null;
      if (!input) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'Tutup' : 'Lihat';
    });
  });

  /* 3. Formulir Upload Dokumen Syarat Terpadu (Semua Slot Sekaligus) di Dashboard Member */
  var unifiedForm = document.getElementById('unified-upload-form');
  if (unifiedForm) {
    var serviceSelect = document.getElementById('service-name');
    var slotCards = Array.prototype.slice.call(unifiedForm.querySelectorAll('[data-slot-card]'));
    var summaryEl = document.getElementById('batch-summary-text');
    var maxFileBytes = parseInt(unifiedForm.getAttribute('data-max-file-bytes') || '0', 10);
    var maxPostBytes = parseInt(unifiedForm.getAttribute('data-max-post-bytes') || '0', 10);

    var submitBtn = document.getElementById('batch-submit-btn');
    var lastCheck = { totalFiles: 0, totalBytes: 0, oversizedFile: null };

    function updateBatchSummary() {
      var totalFiles = 0;
      var totalBytes = 0;
      var oversizedFile = null;

      slotCards.forEach(function (card) {
        var input = card.querySelector('[data-slot-input]');
        var statusText = card.querySelector('[data-slot-status]');
        if (!input || card.hidden || input.disabled) {
          card.classList.remove('has-files');
          return;
        }

        var files = input.files ? Array.prototype.slice.call(input.files) : [];
        if (files.length === 0) {
          card.classList.remove('has-files');
          if (statusText) {
            statusText.textContent = 'Belum ada file dipilih';
            statusText.style.color = '';
          }
          return;
        }

        var slotBytes = 0;
        files.forEach(function (f) {
          slotBytes += f.size;
          if (maxFileBytes > 0 && f.size > maxFileBytes && !oversizedFile) {
            oversizedFile = f.name;
          }
        });

        totalFiles += files.length;
        totalBytes += slotBytes;
        card.classList.add('has-files');

        if (statusText) {
          var namesPreview = files.map(function (f) { return f.name; }).join(', ');
          statusText.textContent = files.length + ' file dipilih (' + (slotBytes / 1048576).toFixed(2) + ' MB): ' + namesPreview;
          statusText.style.color = '#067647';
        }
      });

      lastCheck = { totalFiles: totalFiles, totalBytes: totalBytes, oversizedFile: oversizedFile };
      if (!summaryEl) return;

      if (oversizedFile) {
        summaryEl.textContent = 'Peringatan: File "' + oversizedFile + '" melebihi batas ukuran maksimal per file!';
        summaryEl.style.color = '#b42318';
      } else if (maxPostBytes > 0 && totalBytes > maxPostBytes) {
        summaryEl.textContent = 'Peringatan: Total ukuran (' + (totalBytes / 1048576).toFixed(2) + ' MB) melebihi batas pengiriman sekaligus!';
        summaryEl.style.color = '#b42318';
      } else if (totalFiles > 0) {
        summaryEl.textContent = totalFiles + ' berkas siap diunggah sekaligus (Total ' + (totalBytes / 1048576).toFixed(2) + ' MB).';
        summaryEl.style.color = '#067647';
      } else {
        summaryEl.textContent = 'Pilih berkas dokumen syarat di atas untuk diunggah sekaligus dalam 1 paket.';
        summaryEl.style.color = '';
      }
    }

    unifiedForm.addEventListener('submit', function (event) {
      updateBatchSummary();
      if (lastCheck.totalFiles === 0) {
        event.preventDefault();
        if (summaryEl) {
          summaryEl.textContent = 'Pilih minimal 1 berkas dokumen syarat sebelum mengunggah.';
          summaryEl.style.color = '#b42318';
        }
        return;
      }
      if (lastCheck.oversizedFile || (maxPostBytes > 0 && lastCheck.totalBytes > maxPostBytes)) {
        event.preventDefault();
        return;
      }
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Mengunggah ' + lastCheck.totalFiles + ' berkas...';
      }
    });

    function syncSlotsForService() {
      var chosenService = serviceSelect ? serviceSelect.value : '';
      slotCards.forEach(function (card) {
        var allowedRaw = card.getAttribute('data-services') || '[]';
        var allowed = [];
        try {
          allowed = JSON.parse(allowedRaw);
        } catch (_) {}

        var visible = allowed.indexOf(chosenService) !== -1;
        card.hidden = !visible;
        var input = card.querySelector('[data-slot-input]');
        if (input) {
          input.disabled = !visible;
        }
      });
      updateBatchSummary();
    }

    if (serviceSelect) {
      serviceSelect.addEventListener('change', syncSlotsForService);
    }

    slotCards.forEach(function (card) {
      var input = card.querySelector('[data-slot-input]');
      if (input) {
        input.addEventListener('change', updateBatchSummary);
      }
    });

    syncSlotsForService();
  }

  /* 5. Konfirmasi Hapus / Bersihkan Data */
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      var msg = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
      if (!window.confirm(msg)) {
        event.preventDefault();
      }
    });
  });

  /* 6. Modal Pratinjau Dokumen Syarat (Gambar & PDF) di Member & Admin */
  var docModal = document.getElementById('doc-preview-modal');
  var docModalTitle = document.getElementById('doc-modal-title');
  var docModalBody = document.getElementById('doc-modal-body');
  var docModalClose = document.getElementById('doc-modal-close');
  var lastPreviewBtn = null;

  function closeDocModal() {
    if (!docModal) return;
    docModal.hidden = true;
    if (docModalBody) docModalBody.innerHTML = '';
    document.body.classList.remove('modal-open');
    if (lastPreviewBtn && typeof lastPreviewBtn.focus === 'function') {
      lastPreviewBtn.focus();
    }
  }

  document.querySelectorAll('[data-preview-doc]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!docModal || !docModalBody) return;
      lastPreviewBtn = btn;
      var url = btn.getAttribute('data-preview-doc') || '';
      var mime = btn.getAttribute('data-preview-mime') || '';
      var title = btn.getAttribute('data-preview-title') || 'Pratinjau Dokumen';

      if (docModalTitle) docModalTitle.textContent = title;
      docModalBody.innerHTML = '';

      if (mime.indexOf('pdf') !== -1) {
        var iframe = document.createElement('iframe');
        iframe.src = url;
        iframe.title = title;
        docModalBody.appendChild(iframe);
      } else {
        var img = document.createElement('img');
        img.src = url;
        img.alt = title;
        docModalBody.appendChild(img);
      }

      docModal.hidden = false;
      document.body.classList.add('modal-open');
      if (docModalClose) docModalClose.focus();
    });
  });

  if (docModalClose) {
    docModalClose.addEventListener('click', closeDocModal);
  }

  if (docModal) {
    docModal.addEventListener('click', function (event) {
      if (event.target === docModal) {
        closeDocModal();
      }
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && docModal && !docModal.hidden) {
      closeDocModal();
    }
  });
})();
