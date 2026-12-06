(function () {
  'use strict';

  function closeNav(root, toggle, panel) {
    root.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    panel.setAttribute('hidden', '');
    document.body.classList.remove('cew-nav-lock');
  }

  function openNav(root, toggle, panel) {
    root.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');
    panel.removeAttribute('hidden');
    document.body.classList.add('cew-nav-lock');
  }

  function initNavbar(root) {
    if (!root || root.dataset.cewNavReady === '1') return;
    root.dataset.cewNavReady = '1';

    var toggle = root.querySelector('.cew-nav__toggle');
    var panel = root.querySelector('.cew-nav__panel');
    if (!toggle || !panel) return;

    // Desktop starts expanded; mobile uses [hidden] until opened.
    if (window.matchMedia('(max-width: 900px)').matches) {
      panel.setAttribute('hidden', '');
      toggle.setAttribute('aria-expanded', 'false');
    } else {
      panel.removeAttribute('hidden');
      toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
      var isOpen = root.classList.contains('is-open');
      if (isOpen) {
        closeNav(root, toggle, panel);
      } else {
        openNav(root, toggle, panel);
      }
    });

    panel.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        if (window.matchMedia('(max-width: 900px)').matches) {
          closeNav(root, toggle, panel);
        }
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && root.classList.contains('is-open')) {
        closeNav(root, toggle, panel);
        toggle.focus();
      }
    });

    window.addEventListener('resize', function () {
      if (!window.matchMedia('(max-width: 900px)').matches) {
        root.classList.remove('is-open');
        panel.removeAttribute('hidden');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('cew-nav-lock');
      } else if (!root.classList.contains('is-open')) {
        panel.setAttribute('hidden', '');
      }
    });
  }

  function boot() {
    document.querySelectorAll('.cew-nav').forEach(initNavbar);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }

  // Re-init after Elementor preview / frontend render
  window.addEventListener('elementor/frontend/init', function () {
    if (window.elementorFrontend && elementorFrontend.hooks) {
      elementorFrontend.hooks.addAction('frontend/element_ready/cew_navbar.default', function ($scope) {
        var root = $scope[0] ? $scope[0].querySelector('.cew-nav') : null;
        if (root) {
          delete root.dataset.cewNavReady;
          initNavbar(root);
        }
      });
    }
  });
})();
