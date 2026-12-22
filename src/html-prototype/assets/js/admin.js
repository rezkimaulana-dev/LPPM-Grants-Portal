(function () {
  'use strict';

  var helpers = window.LPPM || {};
  var data = window.LPPM_DATA || { grants: [] };
  var escapeHtml = helpers.escapeHtml || function (value) { return String(value == null ? '' : value); };
  var formatDate = helpers.formatDate || function (value) { return value || '-'; };
  var formatRupiah = helpers.formatRupiah || function (value) { return 'Rp ' + String(value || 0); };
  var slugify = helpers.slugify || function (value) { return String(value || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); };
  var statusLabel = helpers.statusLabel || function (value) { return value || '-'; };
  var schemeLabel = helpers.schemeLabel || function (value) { return value || '-'; };
  var fundingLabel = helpers.fundingLabel || function (value) { return value || '-'; };

  // Working copy so the seed data in data.js stays untouched.
  var grants = JSON.parse(JSON.stringify(data.grants || []));

  // ------------------------------------------------------------
  // DOM references
  // ------------------------------------------------------------
  var tbody = document.getElementById('grants-table-body');
  var tableWrap = document.getElementById('admin-table-wrap');
  var cardList = document.getElementById('admin-card-list');
  var emptyState = document.getElementById('admin-empty-state');
  var countBadge = document.getElementById('admin-count-badge');

  var statTotal = document.getElementById('stat-total');
  var statOpen = document.getElementById('stat-open');
  var statReview = document.getElementById('stat-review');
  var statClosed = document.getElementById('stat-closed');

  var filterScheme = document.getElementById('admin-filter-scheme');
  var filterFunding = document.getElementById('admin-filter-funding');
  var filterStatus = document.getElementById('admin-filter-status');
  var searchInput = document.getElementById('admin-search');
  var resetFiltersBtn = document.getElementById('admin-reset-filters');
  var emptyResetBtn = document.getElementById('admin-empty-reset');

  var addGrantBtn = document.getElementById('btn-add-grant');
  var crudModal = document.getElementById('crud-modal');
  var crudBackdrop = document.getElementById('crud-backdrop');
  var crudClose = document.getElementById('crud-close');
  var crudCancel = document.getElementById('crud-cancel');
  var crudForm = document.getElementById('crud-form');
  var crudModalTitle = document.getElementById('crud-modal-title');
  var crudSubmitLabel = document.getElementById('crud-submit-label');
  var formError = document.getElementById('form-error');
  var formErrorText = document.getElementById('form-error-text');

  var formIndex = document.getElementById('form-index');
  var formCode = document.getElementById('form-code');
  var formSlug = document.getElementById('form-slug');
  var formTitle = document.getElementById('form-title');
  var formScheme = document.getElementById('form-scheme');
  var formFunding = document.getElementById('form-funding');
  var formStatus = document.getElementById('form-status');
  var formBudget = document.getElementById('form-budget');
  var formOpenDate = document.getElementById('form-open-date');
  var formCloseDate = document.getElementById('form-close-date');
  var formSummary = document.getElementById('form-summary');
  var formEligibility = document.getElementById('form-eligibility');
  var formDocumentUrl = document.getElementById('form-document-url');

  var deleteModal = document.getElementById('delete-modal');
  var deleteBackdrop = document.getElementById('delete-backdrop');
  var deleteCancel = document.getElementById('delete-cancel');
  var deleteConfirm = document.getElementById('delete-confirm');
  var deleteModalText = document.getElementById('delete-modal-text');

  var toast = document.getElementById('admin-toast');
  var toastMessage = document.getElementById('admin-toast-message');
  var toastTimer = null;
  var pendingDeleteIndex = -1;
  var lastFocusedElement = null;

  // ------------------------------------------------------------
  // Utility helpers
  // ------------------------------------------------------------
  function showToast(message) {
    if (!toast || !toastMessage) return;
    toastMessage.textContent = message;
    toast.hidden = false;
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () {
      toast.hidden = true;
    }, 3000);
  }

  function statusBadgeClass(status) {
    if (status === 'open') return 'bg-success-container text-on-success-container';
    if (status === 'review') return 'bg-warning-container text-on-warning-container';
    return 'bg-surface-subtle text-on-surface-variant';
  }

  function schemeBadgeClass(scheme) {
    if (scheme === 'pengabdian') return 'bg-accent-container text-on-accent-container';
    return 'bg-primary-container text-on-primary-container';
  }

  function syncBodyLock() {
    var anyOpen = (crudModal && !crudModal.hidden) || (deleteModal && !deleteModal.hidden);
    document.body.classList.toggle('overflow-hidden', anyOpen);
  }

  function persistPreview() {
    try {
      window.sessionStorage.setItem('lppm_prototype_grants', JSON.stringify(grants));
    } catch (error) {
      // sessionStorage can be unavailable (private mode / file protocol restrictions).
    }
  }

  function eligibilityToText(items) {
    if (!Array.isArray(items)) return '';
    return items.map(function (item) {
      if (typeof item === 'string') return item;
      if (!item) return '';
      if (item.title && item.description) return item.title + ': ' + item.description;
      return item.title || item.description || '';
    }).filter(Boolean).join('\n');
  }

  function parseEligibility(text) {
    return String(text || '')
      .split(/\r?\n/)
      .map(function (line) { return line.trim(); })
      .filter(Boolean)
      .map(function (line) {
        var separator = line.indexOf(':');
        if (separator > 0) {
          return {
            title: line.slice(0, separator).trim(),
            description: line.slice(separator + 1).trim(),
          };
        }
        return { title: line, description: '' };
      });
  }

  // ------------------------------------------------------------
  // Rendering
  // ------------------------------------------------------------
  function getFilteredEntries() {
    var scheme = filterScheme ? filterScheme.value : 'all';
    var funding = filterFunding ? filterFunding.value : 'all';
    var status = filterStatus ? filterStatus.value : 'all';
    var query = searchInput ? (searchInput.value || '').trim().toLowerCase() : '';

    return grants.map(function (grant, index) {
      return { grant: grant, index: index };
    }).filter(function (entry) {
      var grant = entry.grant;
      var matchScheme = scheme === 'all' || grant.scheme_type === scheme;
      var matchFunding = funding === 'all' || grant.funding_source === funding;
      var matchStatus = status === 'all' || grant.status === status;
      var haystack = [
        grant.code,
        grant.slug,
        grant.title,
        schemeLabel(grant.scheme_type),
        fundingLabel(grant.funding_source),
        statusLabel(grant.status),
        grant.summary,
      ].join(' ').toLowerCase();
      var matchQuery = !query || haystack.indexOf(query) !== -1;
      return matchScheme && matchFunding && matchStatus && matchQuery;
    });
  }

  function updateStats() {
    var openCount = 0;
    var reviewCount = 0;
    var closedCount = 0;
    grants.forEach(function (grant) {
      if (grant.status === 'open') openCount += 1;
      else if (grant.status === 'review') reviewCount += 1;
      else closedCount += 1;
    });
    if (statTotal) statTotal.textContent = String(grants.length);
    if (statOpen) statOpen.textContent = String(openCount);
    if (statReview) statReview.textContent = String(reviewCount);
    if (statClosed) statClosed.textContent = String(closedCount);
  }

  function buildTableRow(grant, index) {
    var safeTitle = escapeHtml(grant.title);
    var detailUrl = 'detail-hibah.html?slug=' + encodeURIComponent(grant.slug || '');
    return '<tr class="hover:bg-surface transition-colors duration-state-change ease-state-change">' +
      '<td class="px-3 py-3.5 whitespace-nowrap font-mono text-mono-sm text-accent-text">' + escapeHtml(grant.code || '-') + '</td>' +
      '<td class="px-3 py-3.5">' +
        '<div class="flex flex-col gap-0.5 min-w-0">' +
          '<span class="font-title text-title-md text-primary break-words">' + safeTitle + '</span>' +
          '<span class="font-label text-label-sm text-on-surface-variant break-all">' + escapeHtml(grant.slug || '-') + '</span>' +
        '</div>' +
      '</td>' +
      '<td class="px-3 py-3.5 whitespace-nowrap">' +
        '<span class="inline-flex rounded-full px-2.5 py-0.5 font-label text-label-sm ' + schemeBadgeClass(grant.scheme_type) + '">' + escapeHtml(schemeLabel(grant.scheme_type)) + '</span>' +
      '</td>' +
      '<td class="px-3 py-3.5 whitespace-nowrap font-body text-body-md text-on-surface-variant">' + escapeHtml(fundingLabel(grant.funding_source)) + '</td>' +
      '<td class="px-3 py-3.5 whitespace-nowrap font-label text-label-lg text-primary tabular-nums">' + escapeHtml(formatRupiah(grant.budget_max)) + '</td>' +
      '<td class="px-3 py-3.5 whitespace-nowrap font-body text-body-md text-on-surface-variant tabular-nums">' + escapeHtml(formatDate(grant.close_date)) + '</td>' +
      '<td class="px-3 py-3.5 whitespace-nowrap">' +
        '<span class="inline-flex rounded-full px-2.5 py-0.5 font-label text-label-sm ' + statusBadgeClass(grant.status) + '">' + escapeHtml(statusLabel(grant.status)) + '</span>' +
      '</td>' +
      '<td class="px-3 py-3.5 whitespace-nowrap text-right">' +
        '<div class="inline-flex items-center justify-end gap-gutter-xs">' +
          '<a href="' + detailUrl + '" aria-label="Lihat detail ' + safeTitle + '" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-primary hover:bg-primary-container">' +
            '<span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>' +
          '</a>' +
          '<button type="button" data-action="edit" data-index="' + index + '" aria-label="Edit ' + safeTitle + '" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-primary hover:bg-primary-container">' +
            '<span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>' +
          '</button>' +
          '<button type="button" data-action="delete" data-index="' + index + '" aria-label="Hapus ' + safeTitle + '" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-outline-variant bg-surface-card text-error hover:bg-error-container">' +
            '<span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>' +
          '</button>' +
        '</div>' +
      '</td>' +
    '</tr>';
  }

  function buildMobileCard(grant, index) {
    var safeTitle = escapeHtml(grant.title);
    var detailUrl = 'detail-hibah.html?slug=' + encodeURIComponent(grant.slug || '');
    return '<article class="rounded-lg border border-outline-variant bg-surface-card p-gutter-md flex flex-col gap-gutter-md">' +
      '<div class="flex items-start justify-between gap-gutter-sm">' +
        '<div class="flex flex-col gap-1 min-w-0">' +
          '<span class="font-mono text-mono-sm text-accent-text break-all">' + escapeHtml(grant.code || '-') + '</span>' +
          '<h3 class="font-title text-title-md text-primary">' + safeTitle + '</h3>' +
        '</div>' +
        '<span class="shrink-0 inline-flex rounded-full px-2.5 py-0.5 font-label text-label-sm ' + statusBadgeClass(grant.status) + '">' + escapeHtml(statusLabel(grant.status)) + '</span>' +
      '</div>' +
      '<div class="flex flex-wrap items-center gap-gutter-sm">' +
        '<span class="inline-flex rounded-full px-2.5 py-0.5 font-label text-label-sm ' + schemeBadgeClass(grant.scheme_type) + '">' + escapeHtml(schemeLabel(grant.scheme_type)) + '</span>' +
        '<span class="font-label text-label-sm text-on-surface-variant">Sumber: ' + escapeHtml(fundingLabel(grant.funding_source)) + '</span>' +
      '</div>' +
      '<dl class="grid grid-cols-2 gap-gutter-sm border-t border-outline-variant pt-gutter-sm">' +
        '<div class="min-w-0">' +
          '<dt class="font-label text-label-sm text-on-surface-variant">Plafon Dana</dt>' +
          '<dd class="font-label text-label-lg text-primary tabular-nums break-words">' + escapeHtml(formatRupiah(grant.budget_max)) + '</dd>' +
        '</div>' +
        '<div class="min-w-0">' +
          '<dt class="font-label text-label-sm text-on-surface-variant">Batas Akhir</dt>' +
          '<dd class="font-label text-label-lg text-primary tabular-nums">' + escapeHtml(formatDate(grant.close_date)) + '</dd>' +
        '</div>' +
      '</dl>' +
      '<div class="flex items-center gap-gutter-sm">' +
        '<a href="' + detailUrl + '" class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-md border border-outline-variant bg-surface-card px-2 py-2 font-label text-label-sm text-primary hover:bg-primary-container">' +
          '<span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>Detail' +
        '</a>' +
        '<button type="button" data-action="edit" data-index="' + index + '" class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-md border border-outline-variant bg-surface-card px-2 py-2 font-label text-label-sm text-primary hover:bg-primary-container">' +
          '<span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>Edit' +
        '</button>' +
        '<button type="button" data-action="delete" data-index="' + index + '" class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-md border border-outline-variant bg-surface-card px-2 py-2 font-label text-label-sm text-error hover:bg-error-container">' +
          '<span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>Hapus' +
        '</button>' +
      '</div>' +
    '</article>';
  }

  function renderList() {
    var filtered = getFilteredEntries();
    var isEmpty = filtered.length === 0;

    if (countBadge) {
      countBadge.textContent = 'Menampilkan ' + filtered.length + ' dari ' + grants.length + ' skema';
    }
    if (emptyState) emptyState.hidden = !isEmpty;
    if (tableWrap) tableWrap.hidden = isEmpty;
    if (cardList) cardList.hidden = isEmpty;

    if (tbody) {
      tbody.innerHTML = filtered.map(function (entry) {
        return buildTableRow(entry.grant, entry.index);
      }).join('');
    }
    if (cardList) {
      cardList.innerHTML = filtered.map(function (entry) {
        return buildMobileCard(entry.grant, entry.index);
      }).join('');
    }
  }

  function renderAll() {
    updateStats();
    renderList();
  }

  // ------------------------------------------------------------
  // Create / edit modal
  // ------------------------------------------------------------
  function showFormError(message, focusElement) {
    if (formError && formErrorText) {
      formErrorText.textContent = message;
      formError.hidden = false;
    }
    if (focusElement && typeof focusElement.focus === 'function') {
      focusElement.focus();
    }
  }

  function hideFormError() {
    if (formError) formError.hidden = true;
    if (formErrorText) formErrorText.textContent = '';
  }

  function openCrudModal(index) {
    if (!crudModal || !crudForm) return;
    lastFocusedElement = document.activeElement;
    hideFormError();
    crudForm.reset();
    formIndex.value = String(index);
    formSlug.dataset.manuallyEdited = 'false';
    formCloseDate.removeAttribute('min');

    if (index >= 0 && grants[index]) {
      var grant = grants[index];
      crudModalTitle.textContent = 'Edit Skema Hibah';
      crudSubmitLabel.textContent = 'Simpan Perubahan';
      formCode.value = grant.code || '';
      formSlug.value = grant.slug || '';
      formSlug.dataset.manuallyEdited = 'true';
      formTitle.value = grant.title || '';
      formScheme.value = grant.scheme_type || 'penelitian';
      formFunding.value = grant.funding_source || 'internal';
      formStatus.value = grant.status || 'open';
      formBudget.value = grant.budget_max != null ? String(grant.budget_max) : '';
      formOpenDate.value = grant.open_date || '';
      formCloseDate.value = grant.close_date || '';
      if (grant.open_date) formCloseDate.min = grant.open_date;
      formSummary.value = grant.summary || '';
      formEligibility.value = eligibilityToText(grant.eligibility);
      formDocumentUrl.value = grant.document_url || '#dokumen-panduan';
    } else {
      crudModalTitle.textContent = 'Tambah Skema Hibah';
      crudSubmitLabel.textContent = 'Simpan Data';
      formScheme.value = 'penelitian';
      formFunding.value = 'internal';
      formStatus.value = 'open';
      formDocumentUrl.value = '#dokumen-panduan';
    }

    crudModal.hidden = false;
    syncBodyLock();
    window.setTimeout(function () {
      formCode.focus();
    }, 0);
  }

  function closeCrudModal() {
    if (!crudModal) return;
    crudModal.hidden = true;
    syncBodyLock();
    if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
      lastFocusedElement.focus();
    }
  }

  if (addGrantBtn) {
    addGrantBtn.addEventListener('click', function () {
      openCrudModal(-1);
    });
  }
  if (crudClose) crudClose.addEventListener('click', closeCrudModal);
  if (crudCancel) crudCancel.addEventListener('click', closeCrudModal);
  if (crudBackdrop) crudBackdrop.addEventListener('click', closeCrudModal);

  if (formTitle) {
    formTitle.addEventListener('input', function () {
      if (parseInt(formIndex.value, 10) !== -1) return;
      if (formSlug.dataset.manuallyEdited === 'true') return;
      formSlug.value = slugify(formTitle.value);
    });
  }
  if (formSlug) {
    formSlug.addEventListener('input', function () {
      formSlug.dataset.manuallyEdited = 'true';
    });
  }
  if (formOpenDate) {
    formOpenDate.addEventListener('change', function () {
      if (formOpenDate.value) {
        formCloseDate.min = formOpenDate.value;
      } else {
        formCloseDate.removeAttribute('min');
      }
    });
  }
  if (crudForm) {
    crudForm.addEventListener('input', hideFormError);
  }

  if (crudForm) {
    crudForm.addEventListener('submit', function (event) {
      event.preventDefault();
      hideFormError();

      var index = parseInt(formIndex.value, 10);
      if (isNaN(index)) index = -1;

      var code = formCode.value.trim();
      var title = formTitle.value.trim();
      var slug = slugify(formSlug.value.trim() || title);
      var openDate = formOpenDate.value;
      var closeDate = formCloseDate.value;
      var budget = parseInt(formBudget.value, 10);
      var summary = formSummary.value.trim();
      var eligibility = parseEligibility(formEligibility.value);
      var documentUrl = formDocumentUrl.value.trim() || '#dokumen-panduan';

      if (!code || !title || !summary) {
        showFormError('Kode skema, nama skema, dan ringkasan wajib diisi.');
        return;
      }
      if (!slug) {
        showFormError('Slug URL tidak valid. Gunakan huruf, angka, dan tanda hubung.', formSlug);
        return;
      }
      var duplicateSlug = grants.some(function (grant, grantIndex) {
        return grantIndex !== index && grant.slug === slug;
      });
      if (duplicateSlug) {
        showFormError('Slug "' + slug + '" sudah digunakan oleh skema lain. Gunakan slug yang unik.', formSlug);
        return;
      }
      if (!openDate || !closeDate) {
        showFormError('Tanggal buka dan tanggal tutup wajib diisi.', !openDate ? formOpenDate : formCloseDate);
        return;
      }
      if (closeDate < openDate) {
        showFormError('Tanggal tutup harus sama atau setelah tanggal buka.', formCloseDate);
        return;
      }
      if (!isFinite(budget) || budget <= 0) {
        showFormError('Plafon dana harus berupa angka lebih dari 0.', formBudget);
        return;
      }
      if (!eligibility.length) {
        showFormError('Isi minimal satu syarat kelayakan (satu poin per baris).', formEligibility);
        return;
      }

      var existing = index >= 0 ? grants[index] : null;
      var entry = {
        slug: slug,
        code: code,
        title: title,
        scheme_type: formScheme.value,
        funding_source: formFunding.value,
        budget_max: budget,
        open_date: openDate,
        close_date: closeDate,
        status: formStatus.value,
        summary: summary,
        card_summary: summary,
        eligibility: eligibility,
        document_url: documentUrl,
        duration_months: existing ? existing.duration_months : 12,
        quota: existing ? existing.quota : 'Menyesuaikan',
        documents: existing && Array.isArray(existing.documents) && existing.documents.length
          ? existing.documents
          : [
              { name: 'Buku Panduan Resmi LPPM 2027', meta: 'PDF • Pembaruan 2027', icon: 'picture_as_pdf' },
              { name: 'Template Proposal Skema Hibah', meta: 'DOCX • Versi 1.0', icon: 'description' },
            ],
      };
      if (existing && Array.isArray(existing.timeline) && existing.timeline.length) {
        entry.timeline = existing.timeline;
      }

      if (index >= 0) {
        grants[index] = entry;
      } else {
        grants.unshift(entry);
      }

      persistPreview();
      closeCrudModal();
      renderAll();
      showToast(index >= 0 ? 'Skema hibah berhasil diperbarui.' : 'Skema hibah baru berhasil ditambahkan.');
    });
  }

  // ------------------------------------------------------------
  // Delete confirmation modal
  // ------------------------------------------------------------
  function openDeleteModal(index) {
    if (!deleteModal || !grants[index]) return;
    lastFocusedElement = document.activeElement;
    pendingDeleteIndex = index;
    deleteModalText.textContent = 'Skema "' + grants[index].title + '" akan dihapus dari daftar. Tindakan ini tidak dapat dibatalkan.';
    deleteModal.hidden = false;
    syncBodyLock();
    window.setTimeout(function () {
      if (deleteCancel) deleteCancel.focus();
    }, 0);
  }

  function closeDeleteModal() {
    if (!deleteModal) return;
    pendingDeleteIndex = -1;
    deleteModal.hidden = true;
    syncBodyLock();
    if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
      lastFocusedElement.focus();
    }
  }

  if (deleteCancel) deleteCancel.addEventListener('click', closeDeleteModal);
  if (deleteBackdrop) deleteBackdrop.addEventListener('click', closeDeleteModal);
  if (deleteConfirm) {
    deleteConfirm.addEventListener('click', function () {
      if (pendingDeleteIndex < 0 || !grants[pendingDeleteIndex]) {
        closeDeleteModal();
        return;
      }
      var removed = grants.splice(pendingDeleteIndex, 1)[0];
      closeDeleteModal();
      persistPreview();
      renderAll();
      showToast(removed ? 'Skema "' + removed.title + '" telah dihapus.' : 'Skema hibah telah dihapus.');
    });
  }

  // ------------------------------------------------------------
  // List actions (delegated to both desktop table and mobile cards)
  // ------------------------------------------------------------
  function handleListClick(event) {
    var target = event.target.closest ? event.target.closest('[data-action]') : null;
    if (!target) return;
    var action = target.getAttribute('data-action');
    var index = parseInt(target.getAttribute('data-index'), 10);
    if (isNaN(index) || !grants[index]) return;
    if (action === 'edit') {
      openCrudModal(index);
    } else if (action === 'delete') {
      openDeleteModal(index);
    }
  }

  if (tbody) tbody.addEventListener('click', handleListClick);
  if (cardList) cardList.addEventListener('click', handleListClick);

  // ------------------------------------------------------------
  // Filters
  // ------------------------------------------------------------
  function resetFilters() {
    if (filterScheme) filterScheme.value = 'all';
    if (filterFunding) filterFunding.value = 'all';
    if (filterStatus) filterStatus.value = 'all';
    if (searchInput) searchInput.value = '';
    renderList();
  }

  if (filterScheme) filterScheme.addEventListener('change', renderList);
  if (filterFunding) filterFunding.addEventListener('change', renderList);
  if (filterStatus) filterStatus.addEventListener('change', renderList);
  if (searchInput) searchInput.addEventListener('input', renderList);
  if (resetFiltersBtn) resetFiltersBtn.addEventListener('click', resetFilters);
  if (emptyResetBtn) emptyResetBtn.addEventListener('click', resetFilters);

  // ------------------------------------------------------------
  // Keyboard support
  // ------------------------------------------------------------
  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    if (deleteModal && !deleteModal.hidden) {
      closeDeleteModal();
      return;
    }
    if (crudModal && !crudModal.hidden) {
      closeCrudModal();
    }
  });

  // Initial render
  renderAll();
})();
