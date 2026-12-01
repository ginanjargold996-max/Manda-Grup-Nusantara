/**
 * Manda Grup Nusantara — Pencarian KBLI Resmi Tersinkron OSS (oss.go.id)
 * Mendukung KBLI 2025 & KBLI 2020, Filter Kategori, Matriks Risiko & Perizinan Berusaha, serta Konversi KBLI.
 */
(function () {
  'use strict';

  var OSS_DIRECT_BASE = 'https://gw.oss.go.id/v2/portal';
  var bodyEl = document.body;
  var PROXY_API = (bodyEl && bodyEl.getAttribute('data-kbli-api')) || '/kbli_api.php';
  var TRACK_URL = (bodyEl && bodyEl.getAttribute('data-track-url')) || '/track.php';
  var WA_NUMBER = (bodyEl && bodyEl.getAttribute('data-wa-number')) || '6281222568883';

  var state = {
    versions: [],
    versionId: '',
    versionLabel: '2025',
    categories: [],
    categoryId: '',
    query: '',
    page: 1,
    limit: 12,
    totalCount: 0,
    totalPage: 1,
    activeDetail: null,
  };

  /* DOM Elements */
  var syncStatusEl = document.getElementById('kbli-sync-status');
  var syncTextEl = document.getElementById('kbli-sync-text');
  var searchForm = document.getElementById('kbli-search-form');
  var queryInput = document.getElementById('kbli-query-input');
  var clearBtn = document.getElementById('kbli-clear-btn');
  var versionSwitcher = document.getElementById('kbli-version-switcher');
  var categorySelect = document.getElementById('kbli-category-select');
  var resultsSummary = document.getElementById('kbli-results-summary');
  var resultsGrid = document.getElementById('kbli-results-grid');
  var suggestBar = document.getElementById('kbli-suggest-bar');
  var paginationEl = document.getElementById('kbli-pagination');
  var toggleCatBtn = document.getElementById('kbli-toggle-categories');
  var closeCatBtn = document.getElementById('kbli-close-categories');
  var categoriesDrawer = document.getElementById('kbli-categories-drawer');
  var categoriesGrid = document.getElementById('kbli-categories-grid');
  var toastEl = document.getElementById('kbli-toast');

  /* Modal Elements */
  var modalEl = document.getElementById('kbli-detail-modal');
  var modalBadgesEl = document.getElementById('kbli-modal-badges');
  var modalTitleEl = document.getElementById('kbli-modal-title');
  var modalBodyEl = document.getElementById('kbli-modal-body');
  var modalCloseBtn = document.getElementById('kbli-modal-close');
  var modalCopyBtn = document.getElementById('kbli-modal-copy');
  var modalOssLink = document.getElementById('kbli-modal-oss-link');
  var modalWaLink = document.getElementById('kbli-modal-wa-link');

  var toastTimer = null;
  var searchDebounce = null;
  var lastFocusedEl = null;

  /* ==================== HELPERS ==================== */

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function stripHtmlTags(str) {
    if (!str) return '';
    var tmp = document.createElement('div');
    tmp.innerHTML = String(str);
    return (tmp.textContent || tmp.innerText || '').replace(/\s+/g, ' ').trim();
  }

  function formatMultiline(str) {
    var safe = escapeHtml(str || '').trim();
    if (!safe) return '<p class="kbli-muted">Tidak ada uraian tambahan.</p>';
    return safe
      .split(/\n+/)
      .map(function (line) {
        var trimmed = line.trim();
        if (!trimmed) return '';
        return '<p>' + trimmed + '</p>';
      })
      .join('');
  }

  function truncate(str, maxLen) {
    var clean = String(str || '').replace(/\s+/g, ' ').trim();
    if (clean.length <= maxLen) return clean;
    return clean.slice(0, maxLen).trim() + '...';
  }

  function locText(obj, field) {
    if (!obj || !obj.localization) return '';
    var idBlock = obj.localization.id || obj.localization.en || {};
    var enBlock = obj.localization.en || {};
    return String(idBlock[field] || enBlock[field] || '').trim();
  }

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add('is-visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () {
      toastEl.classList.remove('is-visible');
    }, 2400);
  }

  function copyText(text, successMsg) {
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard
        .writeText(text)
        .then(function () { showToast(successMsg || 'Berhasil disalin!'); })
        .catch(function () { fallbackCopy(text, successMsg); });
    } else {
      fallbackCopy(text, successMsg);
    }
  }

  function fallbackCopy(text, successMsg) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', '');
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand('copy');
      showToast(successMsg || 'Berhasil disalin!');
    } catch (_) {
      showToast(text);
    }
    document.body.removeChild(ta);
  }

  function trackKbli(eventName, description) {
    if (window.location.protocol === 'file:') return;
    var payload = JSON.stringify({
      category: 'service',
      event: eventName,
      description: description,
      service: 'Cek KBLI OSS',
      page: 'kbli.php',
    });
    try {
      if (navigator.sendBeacon) {
        navigator.sendBeacon(TRACK_URL, new Blob([payload], { type: 'application/json' }));
      } else if (window.fetch) {
        fetch(TRACK_URL, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: payload,
          keepalive: true,
        }).catch(function () {});
      }
    } catch (_) {}
  }

  function setSyncBadge(mode, text) {
    if (!syncStatusEl || !syncTextEl) return;
    syncStatusEl.classList.remove('is-live', 'is-error');
    if (mode === 'live') syncStatusEl.classList.add('is-live');
    if (mode === 'error') syncStatusEl.classList.add('is-error');
    syncTextEl.textContent = text;
  }

  function riskBadgeClass(riskLabel) {
    var lower = String(riskLabel || '').toLowerCase();
    if (lower.indexOf('menengah tinggi') !== -1) return 'risk-med-high';
    if (lower.indexOf('menengah rendah') !== -1) return 'risk-med-low';
    if (lower.indexOf('tinggi') !== -1) return 'risk-high';
    if (lower.indexOf('rendah') !== -1) return 'risk-low';
    return 'risk-neutral';
  }

  /* ==================== DUAL-PATH OSS FETCHER (PHP PROXY + DIRECT CORS FALLBACK) ==================== */

  function fetchJsonWithFallback(proxyQuery, directUrl) {
    var proxyUrl = PROXY_API + (PROXY_API.indexOf('?') === -1 ? '?' : '&') + proxyQuery;
    return fetch(proxyUrl, { headers: { Accept: 'application/json' } })
      .then(function (r) {
        if (!r.ok) throw new Error('Proxy HTTP ' + r.status);
        return r.json();
      })
      .then(function (data) {
        if (data && data.success === false && (data.code === 503 || data.code === 502) && directUrl) {
          throw new Error('Proxy fallback');
        }
        return data;
      })
      .catch(function () {
        if (!directUrl) throw new Error('Gagal menghubungi server OSS.');
        return fetch(directUrl, { headers: { Accept: 'application/json' } }).then(function (r2) {
          if (!r2.ok) throw new Error('OSS HTTP ' + r2.status);
          return r2.json();
        });
      });
  }

  /* ==================== API CALLS ==================== */

  function loadVersions() {
    return fetchJsonWithFallback('action=versions', OSS_DIRECT_BASE + '/kbli/version')
      .then(function (res) {
        var list = (res && Array.isArray(res.data)) ? res.data : [];
        if (list.length === 0) {
          list = [
            { id: 'fff4053d-cbb0-51e9-9dc5-1e85b5740704', version: '2025' },
            { id: 'cb0343bd-fdd8-4acf-8de0-e8e79afcce4e', version: '2020' },
          ];
        }
        // Urutkan versi terbaru (2025) di depan
        list.sort(function (a, b) {
          return String(b.version || '').localeCompare(String(a.version || ''));
        });
        state.versions = list;
        state.versionId = list[0].id;
        state.versionLabel = String(list[0].version || '2025');
        renderVersionButtons();
        setSyncBadge('live', 'Tersinkron Langsung dengan OSS.go.id (KBLI ' + list.map(function (v) { return v.version; }).join(' & ') + ')');
      })
      .catch(function () {
        state.versions = [
          { id: 'fff4053d-cbb0-51e9-9dc5-1e85b5740704', version: '2025' },
          { id: 'cb0343bd-fdd8-4acf-8de0-e8e79afcce4e', version: '2020' },
        ];
        state.versionId = state.versions[0].id;
        state.versionLabel = '2025';
        renderVersionButtons();
        setSyncBadge('error', 'Mode cadangan OSS — periksa koneksi internet Anda');
      });
  }

  function loadCategories() {
    var qs = 'action=categories&version=' + encodeURIComponent(state.versionId);
    var direct = OSS_DIRECT_BASE + '/kbli/kategori?kategori=kbli&search=&lang=id&localization=id&id_version=' + encodeURIComponent(state.versionId);
    return fetchJsonWithFallback(qs, direct)
      .then(function (res) {
        var list = (res && Array.isArray(res.data)) ? res.data : [];
        list.sort(function (a, b) {
          return String(a.kode || '').localeCompare(String(b.kode || ''));
        });
        state.categories = list;
        renderCategories();
      })
      .catch(function () {
        state.categories = [];
        renderCategories();
      });
  }

  function runSearch() {
    if (!resultsGrid) return;
    resultsGrid.innerHTML =
      '<div class="kbli-loading-state">' +
      '<div class="kbli-spinner" aria-hidden="true"></div>' +
      '<p>Mencari data KBLI ' + escapeHtml(state.versionLabel) + ' dari server resmi OSS...</p>' +
      '</div>';
    if (paginationEl) paginationEl.hidden = true;
    if (suggestBar) suggestBar.hidden = true;

    var params = new URLSearchParams();
    params.set('action', 'search');
    params.set('q', state.query);
    params.set('version', state.versionId);
    params.set('page', String(state.page));
    params.set('limit', String(state.limit));
    if (state.categoryId) {
      params.set('category', state.categoryId);
    }

    var directParams = new URLSearchParams();
    directParams.set('lang', 'id');
    directParams.set('localization', 'id');
    directParams.set('limit', String(state.limit));
    directParams.set('page', String(state.page));
    if (state.versionId) directParams.set('id_version', state.versionId);
    if (state.categoryId) {
      directParams.set('id_kategori', state.categoryId);
      if (state.query) directParams.set('search', state.query);
    } else {
      directParams.set('kategori', 'semua');
      directParams.set('search', state.query);
    }

    fetchJsonWithFallback(params.toString(), OSS_DIRECT_BASE + '/kbli?' + directParams.toString())
      .then(function (res) {
        var items = [];
        if (res && res.data && Array.isArray(res.data.result)) {
          items = res.data.result;
        } else if (res && Array.isArray(res.result)) {
          items = res.result;
        }
        var meta = (res && res.meta) || (res && res.data && res.data.meta) || {};
        state.totalCount = Number(meta.count || items.length || 0);
        state.totalPage = Math.max(1, Number(meta.totalPage || 1));

        var suggest = (res && res.data && res.data.suggest && res.data.suggest.id) || null;
        renderSuggestions(suggest);
        renderResults(items);
        renderPagination();
        updateSummaryText();

        if (state.query) {
          trackKbli('search_kbli_oss', 'Mencari KBLI ' + state.versionLabel + ': "' + state.query + '" (' + state.totalCount + ' hasil)');
        }
      })
      .catch(function (err) {
        if (resultsSummary) {
          resultsSummary.textContent = 'Gagal memuat data dari server OSS.';
        }
        resultsGrid.innerHTML =
          '<div class="empty-state kbli-empty">' +
          '<strong>Gagal terhubung ke server OSS (oss.go.id)</strong>' +
          '<p>' + escapeHtml(err && err.message ? err.message : 'Koneksi ke portal OSS sedang sibuk.') + '</p>' +
          '<div style="margin-top:14px;"><button type="button" class="btn btn-primary btn-sm" id="kbli-retry-btn">Coba Lagi</button></div>' +
          '</div>';
        var retryBtn = document.getElementById('kbli-retry-btn');
        if (retryBtn) retryBtn.addEventListener('click', runSearch);
      });
  }

  /* ==================== RENDERING ==================== */

  function renderVersionButtons() {
    if (!versionSwitcher) return;
    versionSwitcher.innerHTML = '';
    state.versions.forEach(function (v, idx) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'kbli-ver-btn' + (v.id === state.versionId ? ' is-active' : '');
      btn.textContent = 'KBLI ' + v.version + (idx === 0 ? ' (Terbaru)' : '');
      btn.addEventListener('click', function () {
        if (state.versionId === v.id) return;
        state.versionId = v.id;
        state.versionLabel = String(v.version);
        state.categoryId = '';
        state.page = 1;
        renderVersionButtons();
        loadCategories().then(runSearch);
      });
      versionSwitcher.appendChild(btn);
    });
  }

  function renderCategories() {
    if (categorySelect) {
      var prev = state.categoryId;
      categorySelect.innerHTML = '<option value="">Semua Kategori Lapangan Usaha (A – V)</option>';
      state.categories.forEach(function (cat) {
        var opt = document.createElement('option');
        opt.value = cat.id;
        opt.textContent = cat.kode + ' — ' + locText(cat, 'judul');
        if (cat.id === prev) opt.selected = true;
        categorySelect.appendChild(opt);
      });
    }

    if (categoriesGrid) {
      categoriesGrid.innerHTML = '';
      state.categories.forEach(function (cat) {
        var card = document.createElement('button');
        card.type = 'button';
        card.className = 'kbli-cat-card' + (cat.id === state.categoryId ? ' is-active' : '');
        card.innerHTML =
          '<span class="kbli-cat-code">' + escapeHtml(cat.kode) + '</span>' +
          '<div class="kbli-cat-info">' +
            '<strong>' + escapeHtml(locText(cat, 'judul')) + '</strong>' +
            '<small>' + escapeHtml(truncate(locText(cat, 'uraian'), 110)) + '</small>' +
          '</div>';
        card.addEventListener('click', function () {
          state.categoryId = (state.categoryId === cat.id) ? '' : cat.id;
          state.page = 1;
          if (categorySelect) categorySelect.value = state.categoryId;
          renderCategories();
          if (categoriesDrawer) categoriesDrawer.hidden = true;
          runSearch();
        });
        categoriesGrid.appendChild(card);
      });
    }
  }

  function renderSuggestions(suggestText) {
    if (!suggestBar) return;
    if (!suggestText || String(suggestText).toLowerCase() === state.query.toLowerCase()) {
      suggestBar.hidden = true;
      return;
    }
    suggestBar.hidden = false;
    suggestBar.innerHTML =
      'Maksud Anda: <button type="button" class="text-link-btn" id="kbli-suggest-btn">' +
      escapeHtml(suggestText) +
      '</button>?';
    var btn = document.getElementById('kbli-suggest-btn');
    if (btn) {
      btn.addEventListener('click', function () {
        state.query = String(suggestText);
        state.page = 1;
        if (queryInput) queryInput.value = state.query;
        syncClearBtn();
        runSearch();
      });
    }
  }

  function updateSummaryText() {
    if (!resultsSummary) return;
    var parts = [];
    parts.push('Menampilkan <strong>' + state.totalCount.toLocaleString('id-ID') + '</strong> kode <strong>KBLI ' + escapeHtml(state.versionLabel) + '</strong>');
    if (state.query) {
      parts.push('untuk pencarian "<strong>' + escapeHtml(state.query) + '</strong>"');
    }
    if (state.categoryId) {
      var foundCat = state.categories.find(function (c) { return c.id === state.categoryId; });
      if (foundCat) {
        parts.push('pada Kategori <strong>' + escapeHtml(foundCat.kode + ' — ' + locText(foundCat, 'judul')) + '</strong>');
      }
    }
    parts.push('(Hal. ' + state.page + ' dari ' + state.totalPage + ')');
    resultsSummary.innerHTML = parts.join(' ');
  }

  function renderResults(items) {
    if (!resultsGrid) return;
    if (!items || items.length === 0) {
      resultsGrid.innerHTML =
        '<div class="empty-state kbli-empty">' +
        '<strong>Kode atau kata kunci KBLI tidak ditemukan</strong>' +
        '<p>Coba gunakan kata kunci yang lebih umum (misal: "perdagangan", "restoran", "konstruksi", "jasa") atau ubah versi KBLI (2025 / 2020).</p>' +
        '</div>';
      return;
    }

    resultsGrid.innerHTML = '';
    items.forEach(function (row) {
      var src = row._source || row;
      var id = row._id || src.id || '';
      var kode = String(src.kode || '-');
      var ver = String(src.version || state.versionLabel);
      var judul = locText(src, 'judul') || 'Tanpa Judul';
      var uraian = locText(src, 'uraian') || '';
      var waMsg = 'Halo Manda Grup Nusantara, saya ingin konsultasi pengurusan legalitas/NIB untuk KBLI ' + kode + ' — ' + judul + ' (KBLI ' + ver + ').';

      var card = document.createElement('article');
      card.className = 'kbli-card';
      var isLeafCode = /^[0-9]{5}$/.test(kode);
      var levelBadge = isLeafCode
        ? '<span class="kbli-ver-tag">KBLI ' + escapeHtml(ver) + '</span>'
        : '<span class="kbli-ver-tag" style="background:var(--bg-soft);color:var(--text-muted);border-color:var(--border);">Induk ' + kode.length + ' Digit &middot; ' + escapeHtml(ver) + '</span>';
      card.innerHTML =
        '<div class="kbli-card-top">' +
          '<span class="kbli-code-badge">' + escapeHtml(kode) + '</span>' +
          levelBadge +
        '</div>' +
        '<h3 class="kbli-card-title">' + escapeHtml(judul) + '</h3>' +
        '<p class="kbli-card-desc">' + escapeHtml(truncate(uraian, 185)) + '</p>' +
        '<div class="kbli-card-actions">' +
          '<button type="button" class="btn btn-primary btn-xs kbli-open-detail">' + (isLeafCode ? 'Lihat Risiko &amp; Detail' : 'Lihat Detail') + '</button>' +
          '<button type="button" class="btn btn-outline btn-xs kbli-copy-btn" title="Salin kode dan judul KBLI">Salin</button>' +
          '<a class="btn btn-outline btn-xs" href="https://wa.me/' + encodeURIComponent(WA_NUMBER) + '?text=' + encodeURIComponent(waMsg) + '" target="_blank" rel="noopener noreferrer">Konsultasi</a>' +
        '</div>';

      var detailBtn = card.querySelector('.kbli-open-detail');
      if (detailBtn) {
        detailBtn.addEventListener('click', function () {
          openKbliDetail(id, kode, judul, ver, uraian);
        });
      }
      var copyBtn = card.querySelector('.kbli-copy-btn');
      if (copyBtn) {
        copyBtn.addEventListener('click', function () {
          copyText(kode + ' - ' + judul + ' (KBLI ' + ver + ')', 'KBLI ' + kode + ' berhasil disalin!');
        });
      }

      resultsGrid.appendChild(card);
    });
  }

  function renderPagination() {
    if (!paginationEl) return;
    if (state.totalPage <= 1) {
      paginationEl.hidden = true;
      return;
    }
    paginationEl.hidden = false;
    paginationEl.innerHTML = '';

    var makeBtn = function (label, targetPage, disabled, active) {
      var b = document.createElement('button');
      b.type = 'button';
      b.className = 'kbli-page-btn' + (active ? ' is-active' : '');
      b.textContent = label;
      b.disabled = Boolean(disabled);
      b.addEventListener('click', function () {
        if (targetPage === state.page || targetPage < 1 || targetPage > state.totalPage) return;
        state.page = targetPage;
        runSearch();
        var workspace = document.querySelector('.kbli-workspace');
        if (workspace) workspace.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
      return b;
    };

    paginationEl.appendChild(makeBtn('← Sebelumnya', state.page - 1, state.page <= 1, false));

    var start = Math.max(1, state.page - 2);
    var end = Math.min(state.totalPage, state.page + 2);
    if (start > 1) {
      paginationEl.appendChild(makeBtn('1', 1, false, false));
      if (start > 2) {
        var dots1 = document.createElement('span');
        dots1.className = 'kbli-page-dots';
        dots1.textContent = '...';
        paginationEl.appendChild(dots1);
      }
    }
    for (var p = start; p <= end; p++) {
      paginationEl.appendChild(makeBtn(String(p), p, false, p === state.page));
    }
    if (end < state.totalPage) {
      if (end < state.totalPage - 1) {
        var dots2 = document.createElement('span');
        dots2.className = 'kbli-page-dots';
        dots2.textContent = '...';
        paginationEl.appendChild(dots2);
      }
      paginationEl.appendChild(makeBtn(String(state.totalPage), state.totalPage, false, false));
    }

    paginationEl.appendChild(makeBtn('Berikutnya →', state.page + 1, state.page >= state.totalPage, false));
  }

  /* ==================== DETAIL MODAL (RISIKO, PERIZINAN, KONVERSI OSS) ==================== */

  function closeModal() {
    if (!modalEl) return;
    modalEl.hidden = true;
    document.body.classList.remove('modal-open');
    if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
      lastFocusedEl.focus();
    }
  }

  function openKbliDetail(id, fallbackKode, fallbackJudul, fallbackVer, fallbackUraian) {
    if (!modalEl || !modalBodyEl) return;
    lastFocusedEl = document.activeElement;

    state.activeDetail = {
      id: id,
      kode: fallbackKode,
      judul: fallbackJudul,
      version: fallbackVer,
    };

    if (modalBadgesEl) {
      modalBadgesEl.innerHTML =
        '<span class="kbli-code-badge">' + escapeHtml(fallbackKode) + '</span>' +
        '<span class="kbli-ver-tag">KBLI ' + escapeHtml(fallbackVer) + '</span>';
    }
    if (modalTitleEl) {
      modalTitleEl.textContent = fallbackJudul;
    }
    if (modalOssLink) {
      modalOssLink.href = 'https://oss.go.id/id/kbli/detail/' + encodeURIComponent(id);
    }
    if (modalWaLink) {
      var waMsg = 'Halo Manda Grup Nusantara, saya ingin konsultasi pengurusan legalitas & NIB OSS untuk KBLI ' + fallbackKode + ' — ' + fallbackJudul + ' (KBLI ' + fallbackVer + ').';
      modalWaLink.href = 'https://wa.me/' + encodeURIComponent(WA_NUMBER) + '?text=' + encodeURIComponent(waMsg);
    }

    modalBodyEl.innerHTML =
      '<div class="kbli-loading-state">' +
      '<div class="kbli-spinner" aria-hidden="true"></div>' +
      '<p>Mengambil matriks tingkat risiko, skala usaha, persyaratan, dan konversi KBLI dari OSS...</p>' +
      '</div>';

    modalEl.hidden = false;
    document.body.classList.add('modal-open');
    if (modalCloseBtn) modalCloseBtn.focus();

    trackKbli('view_kbli_detail', 'Membuka detail KBLI ' + fallbackKode + ' — ' + fallbackJudul + ' (KBLI ' + fallbackVer + ')');

    var loadDetail = fetchJsonWithFallback('action=detail&id=' + encodeURIComponent(id), null)
      .catch(function () {
        // Fallback langsung ke 3 endpoint OSS jika proxy gagal
        var pDetail = fetch(OSS_DIRECT_BASE + '/kbli/' + encodeURIComponent(id) + '?lang=id').then(function (r) { return r.json(); }).catch(function () { return {}; });
        var pScope = fetch(OSS_DIRECT_BASE + '/kbli/ruang-lingkup/' + encodeURIComponent(id) + '?lang=id').then(function (r) { return r.json(); }).catch(function () { return {}; });
        var pKonv = fallbackKode
          ? fetch(OSS_DIRECT_BASE + '/kbli/konversi?kode=' + encodeURIComponent(fallbackKode)).then(function (r) { return r.json(); }).catch(function () { return {}; })
          : Promise.resolve({});
        return Promise.all([pDetail, pScope, pKonv]).then(function (arr) {
          return {
            success: true,
            detail: arr[0] && arr[0].data ? arr[0].data : null,
            ruang_lingkup: arr[1] && Array.isArray(arr[1].data) ? arr[1].data : [],
            konversi: arr[2] && arr[2].data ? arr[2].data : null,
          };
        });
      });

    loadDetail.then(function (payload) {
      var detailSrc = (payload && payload.detail && payload.detail._source) || null;
      var kode = (detailSrc && detailSrc.kode) || fallbackKode;
      var ver = (detailSrc && detailSrc.version) || fallbackVer;
      var judul = (detailSrc && locText(detailSrc, 'judul')) || fallbackJudul;
      var uraian = (detailSrc && locText(detailSrc, 'uraian')) || fallbackUraian;
      var scopes = (payload && Array.isArray(payload.ruang_lingkup)) ? payload.ruang_lingkup : [];
      var konversi = (payload && payload.konversi) || null;

      state.activeDetail = { id: id, kode: kode, judul: judul, version: ver };
      if (modalTitleEl) modalTitleEl.textContent = judul;
      if (modalBadgesEl) {
        modalBadgesEl.innerHTML =
          '<span class="kbli-code-badge">' + escapeHtml(kode) + '</span>' +
          '<span class="kbli-ver-tag">KBLI ' + escapeHtml(ver) + '</span>' +
          '<span class="kbli-oss-tag">Sumber: OSS.go.id</span>';
      }

      var html = [];

      /* 1. Uraian KBLI */
      html.push('<section class="kbli-detail-section">');
      html.push('<h4>Uraian Kegiatan Usaha</h4>');
      html.push('<div class="kbli-detail-uraian">' + formatMultiline(uraian) + '</div>');
      html.push('</section>');

      /* 2. Konversi KBLI 2020 <-> 2025 */
      if (konversi && (Array.isArray(konversi.from) || Array.isArray(konversi.to))) {
        html.push('<section class="kbli-detail-section kbli-conv-box">');
        html.push(
          '<div class="kbli-conv-head">' +
            '<h4>Konversi KBLI 2020 &harr; KBLI 2025</h4>' +
            '<span class="kbli-conv-pill">' + escapeHtml(String(konversi.type || 'Padanan').toUpperCase()) + (konversi.notasi ? ' (' + escapeHtml(konversi.notasi) + ')' : '') + '</span>' +
          '</div>'
        );
        html.push('<div class="kbli-conv-cols">');

        var renderConvSide = function (title, arr) {
          var out = '<div class="kbli-conv-col"><strong>' + escapeHtml(title) + '</strong><ul>';
          (arr || []).forEach(function (item) {
            out +=
              '<li>' +
                '<button type="button" class="kbli-conv-link" data-jump-id="' + escapeHtml(item.id || '') + '" data-jump-kode="' + escapeHtml(item.kode || '') + '" data-jump-judul="' + escapeHtml(item.judul || '') + '" data-jump-ver="' + escapeHtml(item.version || '') + '">' +
                  '<code>' + escapeHtml(item.kode || '-') + '</code> ' + escapeHtml(item.judul || '') +
                '</button>' +
              '</li>';
          });
          out += '</ul></div>';
          return out;
        };

        html.push(renderConvSide('KBLI 2020', konversi.from));
        html.push(renderConvSide('KBLI 2025', konversi.to));
        html.push('</div></section>');
      }

      /* 3. Matriks Risiko & Perizinan Berusaha OSS */
      html.push('<section class="kbli-detail-section">');
      html.push('<h4>Matriks Tingkat Risiko &amp; Perizinan Berusaha (OSS RBA)</h4>');

      if (scopes.length === 0) {
        html.push('<p class="kbli-muted">Kode ini merupakan kelompok/golongan induk atau belum memiliki matriks ruang lingkup risiko khusus pada portal OSS. Klik <strong>Buka di OSS.go.id</strong> untuk pengecekan lanjutan.</p>');
      } else {
        scopes.forEach(function (scope) {
          var scopeTitle = locText(scope, 'uraian') || 'Seluruh Kegiatan';
          var sektorName = scope.Sektor ? locText(scope.Sektor, 'uraian') : '';
          var risks = Array.isArray(scope.KbliResikos) ? scope.KbliResikos : [];
          var regs = Array.isArray(scope.ReferensiPeraturans) ? scope.ReferensiPeraturans : [];

          html.push('<div class="kbli-scope-card">');
          html.push('<div class="kbli-scope-head">');
          html.push('<div><span class="kbli-scope-label">Ruang Lingkup</span><h5>' + escapeHtml(scopeTitle) + '</h5></div>');
          if (sektorName) {
            html.push('<span class="subtle-tag">Sektor: ' + escapeHtml(sektorName) + '</span>');
          }
          html.push('</div>');

          if (risks.length > 0) {
            html.push('<div class="kbli-risk-list">');
            risks.forEach(function (rk, idx) {
              var skala = rk.SkalaUsaha ? locText(rk.SkalaUsaha, 'uraian') : 'Semua Skala';
              var tingkat = rk.Resiko ? locText(rk.Resiko, 'uraian') : '-';
              var izin = (rk.KbliIzins && rk.KbliIzins.JenisPerizinan) ? locText(rk.KbliIzins.JenisPerizinan, 'uraian') : '-';
              var kewenangan = (rk.KbliResikoKewenangans && rk.KbliResikoKewenangans.Kewenangan) ? locText(rk.KbliResikoKewenangans.Kewenangan, 'uraian') : '-';
              var syarats = Array.isArray(rk.KbliPersyaratans) ? rk.KbliPersyaratans : [];
              var kewajibans = Array.isArray(rk.KbliKewajibans) ? rk.KbliKewajibans : [];

              html.push('<details class="kbli-risk-item"' + (idx === 0 ? ' open' : '') + '>');
              html.push(
                '<summary>' +
                  '<span class="kbli-skala-name">' + escapeHtml(skala) + '</span>' +
                  '<span class="kbli-risk-pill ' + riskBadgeClass(tingkat) + '">Risiko: ' + escapeHtml(tingkat) + '</span>' +
                '</summary>'
              );
              html.push('<div class="kbli-risk-detail">');
              html.push(
                '<div class="kbli-risk-meta-grid">' +
                  '<div><small>Perizinan Berusaha</small><strong>' + escapeHtml(izin) + '</strong></div>' +
                  '<div><small>Kewenangan Penerbit</small><strong>' + escapeHtml(kewenangan) + '</strong></div>' +
                '</div>'
              );

              if (syarats.length > 0) {
                html.push('<div class="kbli-sublist"><strong>Persyaratan Perizinan:</strong><ul>');
                syarats.forEach(function (sy) {
                  var txt = stripHtmlTags(locText(sy, 'uraian'));
                  if (txt) html.push('<li>' + escapeHtml(txt) + '</li>');
                });
                html.push('</ul></div>');
              }

              if (kewajibans.length > 0) {
                html.push('<div class="kbli-sublist"><strong>Kewajiban Usaha:</strong><ul>');
                kewajibans.forEach(function (kw) {
                  var txt = stripHtmlTags(locText(kw, 'uraian'));
                  if (txt) html.push('<li>' + escapeHtml(txt) + '</li>');
                });
                html.push('</ul></div>');
              }

              html.push('</div></details>');
            });
            html.push('</div>');
          }

          if (regs.length > 0) {
            html.push('<div class="kbli-regs-box"><strong>Referensi Peraturan OSS:</strong><ul>');
            regs.slice(0, 6).forEach(function (rg) {
              var regText = stripHtmlTags(locText(rg, 'uraian') || rg.nama || rg.judul || '');
              if (regText) html.push('<li>' + escapeHtml(regText) + '</li>');
            });
            html.push('</ul></div>');
          }

          html.push('</div>');
        });
      }
      html.push('</section>');

      modalBodyEl.innerHTML = html.join('');

      /* Bind klik padanan konversi di dalam modal */
      modalBodyEl.querySelectorAll('[data-jump-id]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var jId = btn.getAttribute('data-jump-id');
          if (!jId || jId === id) return;
          openKbliDetail(
            jId,
            btn.getAttribute('data-jump-kode') || '',
            btn.getAttribute('data-jump-judul') || 'Detail KBLI',
            btn.getAttribute('data-jump-ver') || '',
            ''
          );
        });
      });
    });
  }

  /* ==================== EVENTS & INIT ==================== */

  function syncClearBtn() {
    if (!clearBtn || !queryInput) return;
    clearBtn.hidden = queryInput.value.trim() === '';
  }

  function initMobileNav() {
    var menuToggle = document.getElementById('menu-toggle');
    var mainNav = document.getElementById('main-nav');
    if (!menuToggle || !mainNav) return;

    menuToggle.addEventListener('click', function () {
      var isOpen = mainNav.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', String(isOpen));
    });
    document.addEventListener('click', function (ev) {
      if (mainNav.classList.contains('is-open') && !mainNav.contains(ev.target) && !menuToggle.contains(ev.target)) {
        mainNav.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  function init() {
    initMobileNav();

    if (queryInput) {
      state.query = queryInput.value.trim();
      syncClearBtn();

      queryInput.addEventListener('input', function () {
        syncClearBtn();
        window.clearTimeout(searchDebounce);
        searchDebounce = window.setTimeout(function () {
          var nextQ = queryInput.value.trim();
          if (nextQ !== state.query) {
            state.query = nextQ;
            state.page = 1;
            runSearch();
          }
        }, 420);
      });
    }

    if (searchForm) {
      searchForm.addEventListener('submit', function (ev) {
        ev.preventDefault();
        window.clearTimeout(searchDebounce);
        state.query = queryInput ? queryInput.value.trim() : '';
        state.page = 1;
        runSearch();
      });
    }

    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        if (queryInput) {
          queryInput.value = '';
          queryInput.focus();
        }
        state.query = '';
        state.page = 1;
        syncClearBtn();
        runSearch();
      });
    }

    document.querySelectorAll('[data-quick-q]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        var qVal = chip.getAttribute('data-quick-q') || '';
        state.query = qVal;
        state.categoryId = '';
        state.page = 1;
        if (queryInput) queryInput.value = qVal;
        if (categorySelect) categorySelect.value = '';
        syncClearBtn();
        runSearch();
      });
    });

    if (categorySelect) {
      categorySelect.addEventListener('change', function () {
        state.categoryId = categorySelect.value || '';
        state.page = 1;
        renderCategories();
        runSearch();
      });
    }

    if (toggleCatBtn && categoriesDrawer) {
      toggleCatBtn.addEventListener('click', function () {
        categoriesDrawer.hidden = !categoriesDrawer.hidden;
      });
    }
    if (closeCatBtn && categoriesDrawer) {
      closeCatBtn.addEventListener('click', function () {
        categoriesDrawer.hidden = true;
      });
    }

    if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeModal);
    if (modalEl) {
      modalEl.addEventListener('click', function (ev) {
        if (ev.target === modalEl) closeModal();
      });
    }
    if (modalCopyBtn) {
      modalCopyBtn.addEventListener('click', function () {
        if (!state.activeDetail) return;
        var d = state.activeDetail;
        copyText(d.kode + ' - ' + d.judul + ' (KBLI ' + d.version + ')', 'KBLI ' + d.kode + ' berhasil disalin!');
      });
    }
    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape' && modalEl && !modalEl.hidden) {
        closeModal();
      }
    });

    loadVersions().then(loadCategories).then(runSearch);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
