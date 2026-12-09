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

  /* ── Navbar (event delegation) ── */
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

    if (isMobile() && !event.target.closest('.cew-nav')) {
      closeAll();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    var openNav = document.querySelector('.cew-nav.is-open');
    if (openNav) {
      setOpen(openNav, false);
      var navToggle = openNav.querySelector('.cew-nav__toggle');
      if (navToggle) navToggle.focus();
    }
    closeVideoLightbox();
  });

  window.addEventListener('resize', function () {
    if (!isMobile()) {
      closeAll();
      document.body.classList.remove('cew-nav-lock');
    }
  });

  /* ── Video lightbox ── */
  var lightboxEl = null;

  function youtubeEmbed(url) {
    var m = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([\w-]{6,})/i);
    return m ? 'https://www.youtube.com/embed/' + m[1] + '?autoplay=1&rel=0' : '';
  }

  function vimeoEmbed(url) {
    var m = url.match(/vimeo\.com\/(?:video\/)?(\d+)/i);
    return m ? 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1' : '';
  }

  function ensureLightbox() {
    if (lightboxEl) return lightboxEl;
    lightboxEl = document.createElement('div');
    lightboxEl.className = 'cew-video-lightbox';
    lightboxEl.hidden = true;
    lightboxEl.setAttribute('role', 'dialog');
    lightboxEl.setAttribute('aria-modal', 'true');
    lightboxEl.innerHTML =
      '<div class="cew-video-lightbox__dialog">' +
      '<button type="button" class="cew-video-lightbox__close" aria-label="بستن">&times;</button>' +
      '<div class="cew-video-lightbox__stage"></div>' +
      '</div>';
    document.body.appendChild(lightboxEl);

    lightboxEl.addEventListener('click', function (event) {
      if (
        event.target === lightboxEl ||
        event.target.closest('.cew-video-lightbox__close')
      ) {
        closeVideoLightbox();
      }
    });

    return lightboxEl;
  }

  function openVideoLightbox(url) {
    if (!url) return;
    var box = ensureLightbox();
    var stage = box.querySelector('.cew-video-lightbox__stage');
    if (!stage) return;

    var yt = youtubeEmbed(url);
    var vim = vimeoEmbed(url);
    stage.innerHTML = '';

    if (yt || vim) {
      var iframe = document.createElement('iframe');
      iframe.className = 'cew-video-lightbox__frame';
      iframe.src = yt || vim;
      iframe.allow =
        'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      iframe.allowFullscreen = true;
      iframe.title = 'ویدیو';
      stage.appendChild(iframe);
    } else {
      var video = document.createElement('video');
      video.className = 'cew-video-lightbox__video';
      video.src = url;
      video.controls = true;
      video.autoplay = true;
      stage.appendChild(video);
    }

    box.hidden = false;
    document.body.style.overflow = 'hidden';
    var closeBtn = box.querySelector('.cew-video-lightbox__close');
    if (closeBtn) closeBtn.focus();
  }

  function closeVideoLightbox() {
    if (!lightboxEl || lightboxEl.hidden) return;
    var stage = lightboxEl.querySelector('.cew-video-lightbox__stage');
    if (stage) stage.innerHTML = '';
    lightboxEl.hidden = true;
    document.body.style.overflow = '';
  }

  document.addEventListener('click', function (event) {
    var play = event.target.closest('[data-cew-video]');
    if (!play) return;
    event.preventDefault();
    openVideoLightbox(play.getAttribute('data-cew-video'));
  });

  /* ── Product slider ── */
  function scrollSlider(root, dir) {
    var track = root.querySelector('[data-cew-pslider-track]');
    if (!track) return;
    var card = track.querySelector('.cew-pslider__card');
    var amount = card ? card.getBoundingClientRect().width + 16 : track.clientWidth * 0.8;
    var rtl = getComputedStyle(track).direction === 'rtl';
    // "next" reveals cards toward inline-end; invert delta under RTL scrollLeft
    var sign = dir === 'next' ? 1 : -1;
    if (rtl) sign = -sign;
    track.scrollBy({ left: sign * amount, behavior: 'smooth' });
  }

  document.addEventListener('click', function (event) {
    var prev = event.target.closest('[data-cew-pslider-prev]');
    var next = event.target.closest('[data-cew-pslider-next]');
    if (!prev && !next) return;
    var root = (prev || next).closest('[data-cew-pslider]');
    if (!root) return;
    event.preventDefault();
    scrollSlider(root, next ? 'next' : 'prev');
  });

  /* ── FAQ accordion (event delegation) ── */
  function setFaqOpen(item, open) {
    var trigger = item.querySelector('[data-cew-faq-trigger]');
    var panel = item.querySelector('.cew-faq__panel');
    if (!trigger || !panel) return;

    item.classList.toggle('is-open', open);
    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      panel.removeAttribute('hidden');
    } else {
      panel.setAttribute('hidden', '');
    }
  }

  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-cew-faq-trigger]');
    if (!trigger) return;

    var root = trigger.closest('[data-cew-faq]');
    var item = trigger.closest('.cew-faq__item');
    if (!root || !item) return;

    event.preventDefault();
    var willOpen = !item.classList.contains('is-open');
    var multiple = root.getAttribute('data-cew-faq-multiple') === 'true';

    if (!multiple) {
      root.querySelectorAll('.cew-faq__item.is-open').forEach(function (openItem) {
        if (openItem !== item) setFaqOpen(openItem, false);
      });
    }

    setFaqOpen(item, willOpen);
  });

  /* ── Testimonials snap scroll ── */
  function scrollTestimonials(root, dir) {
    var track = root.querySelector('[data-cew-tmon-track]');
    if (!track) return;
    var card = track.querySelector('.cew-tmon__card');
    var amount = card ? card.getBoundingClientRect().width + 16 : track.clientWidth * 0.85;
    var rtl = getComputedStyle(track).direction === 'rtl';
    var sign = dir === 'next' ? 1 : -1;
    if (rtl) sign = -sign;
    track.scrollBy({ left: sign * amount, behavior: 'smooth' });
  }

  document.addEventListener('click', function (event) {
    var prev = event.target.closest('[data-cew-tmon-prev]');
    var next = event.target.closest('[data-cew-tmon-next]');
    if (!prev && !next) return;
    var root = (prev || next).closest('[data-cew-tmon]');
    if (!root) return;
    event.preventDefault();
    scrollTestimonials(root, next ? 'next' : 'prev');
  });

  /* ── Elementor hooks ── */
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
