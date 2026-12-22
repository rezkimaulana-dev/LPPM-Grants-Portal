(function () {
  'use strict';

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
    if (openDrawerBtn) {
      openDrawerBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    document.body.classList.toggle('overflow-hidden', open);
  }

  if (openDrawerBtn) {
    openDrawerBtn.addEventListener('click', function () {
      setDrawer(true);
    });
  }
  if (closeDrawerBtn) {
    closeDrawerBtn.addEventListener('click', function () {
      setDrawer(false);
    });
  }
  if (drawerBackdrop) {
    drawerBackdrop.addEventListener('click', function () {
      setDrawer(false);
    });
  }
  mobileLinks.forEach(function (link) {
    link.addEventListener('click', function () {
      setDrawer(false);
    });
  });

  // ------------------------------------------------------------
  // Grant filters: jenis hibah, sumber dana, status, periode, search
  // ------------------------------------------------------------
  var activeScheme = 'all';
  var schemeChips = document.querySelectorAll('.filter-chip');
  var fundingSelect = document.getElementById('grant-funding-select');
  var statusSelect = document.getElementById('grant-status-select');
  var periodSelect = document.getElementById('grant-period-select');
  var searchInput = document.getElementById('grant-search');
  var grantCards = document.querySelectorAll('.grant-card');
  var grantsGrid = document.getElementById('grants-grid');
  var grantsEmpty = document.getElementById('grants-empty');
  var countLabel = document.getElementById('grant-count-label');
  var resetBtn = document.getElementById('reset-grant-filters');

  function updateSchemeChips() {
    schemeChips.forEach(function (chip) {
      var isActive = chip.getAttribute('data-scheme') === activeScheme;
      chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
  }

  function applyFilters() {
    if (!grantCards.length) return;

    var query = searchInput ? (searchInput.value || '').trim().toLowerCase() : '';
    var funding = fundingSelect ? fundingSelect.value : 'all';
    var status = statusSelect ? statusSelect.value : 'all';
    var period = periodSelect ? periodSelect.value : 'all';
    var visibleCount = 0;

    grantCards.forEach(function (card) {
      var scheme = card.getAttribute('data-scheme') || '';
      var cardFunding = card.getAttribute('data-funding') || '';
      var cardStatus = card.getAttribute('data-status') || '';
      var cardPeriod = card.getAttribute('data-period') || '';
      var haystack = (card.getAttribute('data-search') || card.textContent || '').toLowerCase();

      var matchScheme = activeScheme === 'all' || scheme === activeScheme;
      var matchFunding = funding === 'all' || cardFunding === funding;
      var matchStatus = status === 'all' || cardStatus === status;
      var matchPeriod = period === 'all' || cardPeriod === period;
      var matchQuery = !query || haystack.indexOf(query) !== -1;
      var show = matchScheme && matchFunding && matchStatus && matchPeriod && matchQuery;

      card.hidden = !show;
      if (show) visibleCount += 1;
    });

    if (grantsGrid) grantsGrid.hidden = visibleCount === 0;
    if (grantsEmpty) grantsEmpty.hidden = visibleCount > 0;
    if (countLabel) {
      countLabel.textContent = 'Menampilkan ' + visibleCount + ' dari ' + grantCards.length + ' skema';
    }
  }

  function resetFilters() {
    activeScheme = 'all';
    if (fundingSelect) fundingSelect.value = 'all';
    if (statusSelect) statusSelect.value = 'all';
    if (periodSelect) periodSelect.value = 'all';
    if (searchInput) searchInput.value = '';
    updateSchemeChips();
    applyFilters();
    if (searchInput) searchInput.focus();
  }

  schemeChips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      activeScheme = chip.getAttribute('data-scheme') || 'all';
      updateSchemeChips();
      applyFilters();
    });
  });

  if (fundingSelect) fundingSelect.addEventListener('change', applyFilters);
  if (statusSelect) statusSelect.addEventListener('change', applyFilters);
  if (periodSelect) periodSelect.addEventListener('change', applyFilters);
  if (searchInput) searchInput.addEventListener('input', applyFilters);
  if (resetBtn) resetBtn.addEventListener('click', resetFilters);

  // ------------------------------------------------------------
  // Panduan pengajuan modal
  // ------------------------------------------------------------
  var panduanModal = document.getElementById('panduan-modal');
  var openPanduanBtn = document.getElementById('open-panduan-btn');
  var panduanBackdrop = document.getElementById('panduan-modal-backdrop');
  var panduanClose = document.getElementById('panduan-modal-close');
  var panduanDismiss = document.getElementById('panduan-modal-dismiss');
  var lastFocusedElement = null;

  function setPanduanModal(open) {
    if (!panduanModal) return;
    panduanModal.hidden = !open;
    document.body.classList.toggle('overflow-hidden', open || (drawer && !drawer.hidden));
    if (open) {
      lastFocusedElement = document.activeElement;
      if (panduanClose) panduanClose.focus();
    } else if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
      lastFocusedElement.focus();
    }
  }

  if (openPanduanBtn) {
    openPanduanBtn.addEventListener('click', function () {
      setPanduanModal(true);
    });
  }
  if (panduanBackdrop) panduanBackdrop.addEventListener('click', function () { setPanduanModal(false); });
  if (panduanClose) panduanClose.addEventListener('click', function () { setPanduanModal(false); });
  if (panduanDismiss) panduanDismiss.addEventListener('click', function () { setPanduanModal(false); });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    if (panduanModal && !panduanModal.hidden) {
      setPanduanModal(false);
      return;
    }
    if (drawer && !drawer.hidden) {
      setDrawer(false);
    }
  });

  // Initialize counter & filter state from markup
  updateSchemeChips();
  applyFilters();
})();
