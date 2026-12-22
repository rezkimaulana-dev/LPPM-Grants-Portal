(function () {
  'use strict';

  var helpers = window.LPPM || {};
  var data = window.LPPM_DATA || { grants: [] };
  var escapeHtml = helpers.escapeHtml || function (value) { return String(value == null ? '' : value); };
  var formatDate = helpers.formatDate || function (value) { return value || '-'; };
  var formatRupiah = helpers.formatRupiah || function (value) { return String(value || 0); };
  var statusLabel = helpers.statusLabel || function (value) { return value || '-'; };
  var schemeLabel = helpers.schemeLabel || function (value) { return value || '-'; };
  var fundingLabel = helpers.fundingLabel || function (value) { return value || '-'; };

  // ------------------------------------------------------------
  // Mobile navigation drawer
  // ------------------------------------------------------------
  var drawer = document.getElementById('mobile-drawer');
  var openDrawerBtn = document.getElementById('mobile-menu-open');
  var closeDrawerBtn = document.getElementById('mobile-menu-close');
  var drawerBackdrop = document.getElementById('mobile-drawer-backdrop');
  var mobileLinks = document.querySelectorAll('.mobile-nav-link');

  function setDrawer(open) {
    if (!drawer) return;
    drawer.hidden = !open;
    if (openDrawerBtn) openDrawerBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('overflow-hidden', open);
  }

  if (openDrawerBtn) openDrawerBtn.addEventListener('click', function () { setDrawer(true); });
  if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', function () { setDrawer(false); });
  if (drawerBackdrop) drawerBackdrop.addEventListener('click', function () { setDrawer(false); });
  mobileLinks.forEach(function (link) {
    link.addEventListener('click', function () { setDrawer(false); });
  });

  // ------------------------------------------------------------
  // Toast feedback
  // ------------------------------------------------------------
  var toast = document.getElementById('action-toast');
  var toastMessage = document.getElementById('toast-message');
  var toastTimer = null;

  function showToast(message) {
    if (!toast || !toastMessage) return;
    toastMessage.textContent = message;
    toast.hidden = false;
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () {
      toast.hidden = true;
    }, 2800);
  }

  // ------------------------------------------------------------
  // Resolve grant data (seed + optional admin preview from session)
  // ------------------------------------------------------------
  function loadGrants() {
    var seed = Array.isArray(data.grants) ? data.grants.slice() : [];
    try {
      var raw = window.sessionStorage.getItem('lppm_prototype_grants');
      if (!raw) return seed;
      var stored = JSON.parse(raw);
      if (!Array.isArray(stored)) return seed;
      var updates = {};
      stored.forEach(function (item) {
        if (item && item.slug) updates[item.slug] = item;
      });
      var seen = {};
      var merged = seed.map(function (item) {
        seen[item.slug] = true;
        return updates[item.slug] || item;
      });
      stored.forEach(function (item) {
        if (item && item.slug && !seen[item.slug]) {
          merged.push(item);
          seen[item.slug] = true;
        }
      });
      return merged;
    } catch (error) {
      return seed;
    }
  }

  var grants = loadGrants();
  var params = new URLSearchParams(window.location.search);
  var requestedSlug = params.get('slug') || (grants[0] ? grants[0].slug : '');
  var grant = null;
  for (var i = 0; i < grants.length; i += 1) {
    if (grants[i].slug === requestedSlug) {
      grant = grants[i];
      break;
    }
  }

  var detailContent = document.getElementById('grant-detail-content');
  var notFound = document.getElementById('grant-not-found');

  if (!grant) {
    if (detailContent) detailContent.hidden = true;
    if (notFound) notFound.hidden = false;
    document.title = 'Hibah Tidak Ditemukan — LPPM';
    setupStaticDocumentButtons();
    return;
  }

  document.title = 'Detail Hibah — ' + grant.title + ' | LPPM';

  // ------------------------------------------------------------
  // Populate header
  // ------------------------------------------------------------
  var schemeClasses = {
    penelitian: 'bg-primary-container text-on-primary-container',
    pengabdian: 'bg-accent-container text-on-accent-container',
    kolaborasi: 'bg-primary-container text-on-primary-container',
  };
  var statusClasses = {
    open: 'bg-success-container text-on-success-container',
    review: 'bg-warning-container text-on-warning-container',
    closed: 'bg-surface-subtle text-on-surface-variant',
  };

  function setBadge(id, text, extraClasses) {
    var el = document.getElementById(id);
    if (!el) return;
    el.textContent = text;
    el.className = 'inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm ' + extraClasses;
  }

  setBadge('grant-scheme-badge', schemeLabel(grant.scheme_type), schemeClasses[grant.scheme_type] || schemeClasses.penelitian);
  setBadge('grant-status-badge', statusLabel(grant.status), statusClasses[grant.status] || statusClasses.closed);
  setBadge('grant-funding-badge', fundingLabel(grant.funding_source), 'bg-surface-subtle text-on-surface-variant');

  var codeEl = document.getElementById('grant-code');
  if (codeEl) codeEl.textContent = 'KODE: ' + (grant.code || grant.slug || '-');

  var titleEl = document.getElementById('grant-title');
  if (titleEl) titleEl.textContent = grant.title || 'Tanpa Judul';

  var summaryEl = document.getElementById('grant-summary');
  if (summaryEl) summaryEl.textContent = grant.summary || '';

  var budgetEl = document.getElementById('grant-budget');
  if (budgetEl) budgetEl.textContent = formatRupiah(grant.budget_max);

  var deadlineEl = document.getElementById('grant-deadline');
  if (deadlineEl) deadlineEl.textContent = formatDate(grant.close_date);

  var openNoteEl = document.getElementById('grant-open-note');
  if (openNoteEl) openNoteEl.textContent = 'Dibuka ' + formatDate(grant.open_date);

  var durationEl = document.getElementById('grant-duration');
  if (durationEl) durationEl.textContent = grant.duration_months ? grant.duration_months + ' Bulan' : '-';

  var quotaEl = document.getElementById('grant-quota');
  if (quotaEl) quotaEl.textContent = grant.quota || '-';

  // ------------------------------------------------------------
  // Primary / secondary actions
  // ------------------------------------------------------------
  var ajukanBtn = document.getElementById('btn-ajukan-proposal');
  var ajukanLabel = document.getElementById('btn-ajukan-label');
  if (ajukanBtn && ajukanLabel) {
    if (grant.status === 'open') {
      ajukanBtn.disabled = false;
      ajukanBtn.title = '';
      ajukanLabel.textContent = 'Ajukan Proposal';
      ajukanBtn.addEventListener('click', function () {
        showToast('Mengarahkan ke formulir pengajuan SIM-LPPM (simulasi prototipe)...');
      });
    } else {
      ajukanBtn.disabled = true;
      ajukanBtn.title = 'Pengajuan hanya tersedia untuk skema berstatus Buka.';
      ajukanLabel.textContent = grant.status === 'review' ? 'Sedang Dalam Review' : 'Periode Ditutup';
    }
  }

  var docLink = document.getElementById('btn-document');
  if (docLink) {
    var docUrl = grant.document_url || '#dokumen-panduan';
    docLink.setAttribute('href', docUrl);
    if (docUrl.charAt(0) !== '#') {
      docLink.setAttribute('target', '_blank');
      docLink.setAttribute('rel', 'noopener noreferrer');
    }
  }

  // ------------------------------------------------------------
  // Eligibility list
  // ------------------------------------------------------------
  var eligibilityList = document.getElementById('grant-eligibility-list');
  if (eligibilityList) {
    var eligibility = Array.isArray(grant.eligibility) ? grant.eligibility : [];
    if (!eligibility.length) {
      eligibilityList.innerHTML = '<li class="flex items-start gap-gutter-md"><span class="material-symbols-outlined text-title-md text-accent-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span><p class="font-body text-body-md text-on-surface-variant">Syarat kelayakan mengikuti buku panduan resmi LPPM tahun berjalan.</p></li>';
    } else {
      eligibilityList.innerHTML = eligibility.map(function (item) {
        var itemTitle = '';
        var itemDescription = '';
        if (typeof item === 'string') {
          itemDescription = item;
        } else if (item) {
          itemTitle = item.title || '';
          itemDescription = item.description || '';
        }
        return '<li class="flex items-start gap-gutter-md">' +
          '<span class="material-symbols-outlined text-title-md text-accent-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>' +
          '<div class="flex flex-col gap-gutter-xs min-w-0">' +
            (itemTitle ? '<span class="font-title text-title-md text-primary">' + escapeHtml(itemTitle) + '</span>' : '') +
            (itemDescription ? '<p class="font-body text-body-md text-on-surface-variant">' + escapeHtml(itemDescription) + '</p>' : '') +
          '</div>' +
        '</li>';
      }).join('');
    }
  }

  // ------------------------------------------------------------
  // Documents list
  // ------------------------------------------------------------
  var documentsContainer = document.getElementById('grant-documents');
  function renderDocuments() {
    if (!documentsContainer) return;
    var docs = Array.isArray(grant.documents) && grant.documents.length
      ? grant.documents
      : [{ name: 'Buku Panduan Resmi LPPM', meta: 'PDF • Pembaruan 2027', icon: 'picture_as_pdf' }];

    documentsContainer.innerHTML = docs.map(function (doc) {
      var name = escapeHtml(doc.name || 'Dokumen Panduan');
      var meta = escapeHtml(doc.meta || '');
      var icon = escapeHtml(doc.icon || 'description');
      return '<div class="py-gutter-md first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">' +
        '<div class="flex items-start gap-gutter-md min-w-0">' +
          '<span class="material-symbols-outlined text-headline-sm text-primary shrink-0 mt-0.5" aria-hidden="true">' + icon + '</span>' +
          '<div class="flex flex-col gap-gutter-xs min-w-0">' +
            '<span class="font-title text-title-md text-primary">' + name + '</span>' +
            '<span class="font-label text-label-sm text-on-surface-variant tabular-nums">' + meta + '</span>' +
          '</div>' +
        '</div>' +
        '<button type="button" data-doc-name="' + name + '" class="doc-download shrink-0 inline-flex items-center justify-center gap-gutter-xs rounded-md border border-outline-variant bg-surface px-gutter-md py-2 font-label text-label-lg text-primary hover:bg-primary-container">' +
          '<span class="material-symbols-outlined text-title-md" aria-hidden="true">download</span>' +
          '<span>Unduh</span>' +
        '</button>' +
      '</div>';
    }).join('');
  }
  renderDocuments();

  function setupStaticDocumentButtons() {
    document.querySelectorAll('.doc-download').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var name = btn.getAttribute('data-doc-name') || 'dokumen panduan';
        showToast('Mengunduh ' + name + ' (simulasi prototipe)...');
      });
    });
  }

  if (documentsContainer) {
    documentsContainer.addEventListener('click', function (event) {
      var button = event.target.closest ? event.target.closest('.doc-download') : null;
      if (!button) return;
      var name = button.getAttribute('data-doc-name') || 'dokumen panduan';
      showToast('Mengunduh ' + name + ' (simulasi prototipe)...');
    });
  } else {
    setupStaticDocumentButtons();
  }

  // ------------------------------------------------------------
  // Timeline
  // ------------------------------------------------------------
  var timelineList = document.getElementById('grant-timeline');
  if (timelineList) {
    var timeline = Array.isArray(grant.timeline) && grant.timeline.length ? grant.timeline : [
      {
        title: 'Penerimaan Proposal',
        date: formatDate(grant.open_date, { long: true }) + ' – ' + formatDate(grant.close_date, { long: true }),
        state: grant.status === 'open' ? 'Berlangsung' : statusLabel(grant.status),
        description: 'Periode pengajuan proposal melalui SIM-LPPM.',
      },
      {
        title: 'Seleksi Administrasi & Evaluasi Substansi',
        date: 'Setelah batas akhir pengajuan',
        state: '',
        description: 'Verifikasi kelengkapan dokumen dan penilaian oleh panel reviewer LPPM.',
      },
      {
        title: 'Penetapan Penerima & Kontrak',
        date: 'Mengikuti jadwal resmi LPPM',
        state: '',
        description: 'Pengumuman penerima dana dan penandatanganan kontrak pelaksanaan.',
      },
    ];

    function stateBadge(state) {
      if (state === 'Berlangsung') return 'bg-success-container text-on-success-container';
      if (state === 'Ditutup' || state === 'Selesai') return 'bg-surface-subtle text-on-surface-variant';
      return 'bg-primary-container text-on-primary-container';
    }

    timelineList.innerHTML = timeline.map(function (step, index) {
      var state = step.state || '';
      var isActive = state === 'Berlangsung';
      var circleClass = isActive
        ? 'bg-success-container text-on-success-container'
        : (state === 'Ditutup' || state === 'Selesai' ? 'bg-surface-subtle text-on-surface-variant' : 'bg-primary-container text-on-primary-container');
      var stateHtml = state
        ? '<span class="rounded-full px-2.5 py-0.5 font-label text-label-sm ' + stateBadge(state) + '">' + escapeHtml(state) + '</span>'
        : '';
      return '<li class="flex items-start gap-gutter-md' + (index > 0 ? ' border-t border-outline-variant pt-gutter-md' : '') + '">' +
        '<div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full ' + circleClass + ' font-label text-label-lg tabular-nums">' + (index + 1) + '</div>' +
        '<div class="flex flex-col gap-gutter-xs min-w-0">' +
          '<div class="flex flex-wrap items-center gap-gutter-sm">' +
            '<span class="font-title text-title-md text-primary">' + escapeHtml(step.title || '') + '</span>' +
            stateHtml +
          '</div>' +
          (step.date ? '<span class="font-label text-label-sm text-accent-text tabular-nums">' + escapeHtml(step.date) + '</span>' : '') +
          (step.description ? '<p class="font-body text-body-md text-on-surface-variant">' + escapeHtml(step.description) + '</p>' : '') +
        '</div>' +
      '</li>';
    }).join('');
  }

  // ------------------------------------------------------------
  // Keyboard support
  // ------------------------------------------------------------
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && drawer && !drawer.hidden) {
      setDrawer(false);
    }
  });
})();
