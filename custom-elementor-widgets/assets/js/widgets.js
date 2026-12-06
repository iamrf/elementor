(function () {
  'use strict';

  var MQ = '(max-width: 900px)';

  function isMobile() {
    return window.matchMedia(MQ).matches;
  }

  function getParts(root) {
    return {
      toggle: root.querySelector('.cew-nav__toggle'),
      panel: root.querySelector('.cew-nav__panel'),
    };
  }

  function setOpen(root, open) {
    var parts = getParts(root);
    if (!parts.toggle || !parts.panel) return;

    root.classList.toggle('is-open', open);
    parts.toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('cew-nav-lock', open && isMobile());
  }

  function closeAll() {
    document.querySelectorAll('.cew-nav.is-open').forEach(function (root) {
      setOpen(root, false);
    });
  }

  // Event delegation — works even if Elementor re-renders the widget
  document.addEventListener('click', function (event) {
    var toggle = event.target.closest('.cew-nav__toggle');
    if (toggle) {
      event.preventDefault();
      event.stopPropagation();
      var root = toggle.closest('.cew-nav');
      if (!root) return;
      setOpen(root, !root.classList.contains('is-open'));
      return;
    }

    var link = event.target.closest('.cew-nav__panel a');
    if (link && isMobile()) {
      var nav = link.closest('.cew-nav');
      if (nav) setOpen(nav, false);
      return;
    }

    // Tap outside closes
    if (isMobile() && !event.target.closest('.cew-nav')) {
      closeAll();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    var openNav = document.querySelector('.cew-nav.is-open');
    if (!openNav) return;
    setOpen(openNav, false);
    var toggle = openNav.querySelector('.cew-nav__toggle');
    if (toggle) toggle.focus();
  });

  window.addEventListener('resize', function () {
    if (!isMobile()) {
      closeAll();
      document.body.classList.remove('cew-nav-lock');
    }
  });

  // Elementor frontend handler (preview + live)
  function bindElementor() {
    if (!window.elementorFrontend || !elementorFrontend.hooks) return;
    elementorFrontend.hooks.addAction(
      'frontend/element_ready/cew_navbar.default',
      function ($scope) {
        var root = $scope[0] && $scope[0].querySelector
          ? $scope[0].querySelector('.cew-nav')
          : null;
        if (root) setOpen(root, false);
      }
    );
  }

  if (window.elementorFrontend && elementorFrontend.hooks) {
    bindElementor();
  } else {
    window.addEventListener('elementor/frontend/init', bindElementor);
  }
})();
