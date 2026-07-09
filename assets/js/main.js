/* =============================================
   ZAURA HOMES — Main Application
   ============================================= */

(function() {
  'use strict';

  // =============================================
  // DATA
  // =============================================
  var apartments = [];
  var currentSlide = 0;
  var isAnimating = false;
  var autoplayTimer = null;

  // =============================================
  // DOM REFS
  // =============================================
  var $ = function(id) { return document.getElementById(id); };
  var heroBg = $('heroBg');
  var heroCarousel = $('heroCarousel');
  var heroDots = $('heroDots');
  var heroTitle = $('heroTitle');
  var heroLocation = $('heroLocation');
  var heroRating = $('heroRating');
  var heroPrice = $('heroPrice');
  var heroBookBtn = $('heroBookBtn');
  var loadingScreen = $('loadingScreen');
  var cursorGlow = $('cursorGlow');

  // =============================================
  // FETCH APARTMENTS
  // =============================================
  function init() {
    loadApartments();
    startParticles();
    // Fallback: hide loading screen after 4s regardless
    setTimeout(hideLoading, 4000);
  }

  function loadApartments() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'data/apartments.json', true);
    xhr.onload = function() {
      if (xhr.status === 200) {
        try {
          apartments = JSON.parse(xhr.responseText);
          if (apartments.length) {
            buildCarousel();
            hideLoading();
            return;
          }
        } catch(e) { console.error('JSON parse error', e); }
      }
      hideLoading();
    };
    xhr.onerror = hideLoading;
    xhr.send();
  }

  function hideLoading() {
    var el = loadingScreen;
    if (el && !el.classList.contains('hidden')) {
      el.classList.add('hidden');
      setTimeout(function() {
        var center = document.querySelector('.carousel-card.pos-center .carousel-card-img');
        if (center) {
          center.classList.add('active-zoom');
          setTimeout(function() { center.classList.add('zooming'); }, 100);
        }
      }, 300);
    }
  }

  // =============================================
  // BUILD 3D CAROUSEL
  // =============================================
  function buildCarousel() {
    if (!apartments.length) return;

    // Set initial background
    setBackground(0);

    // Build cards
    apartments.forEach(function(apt, i) {
      var card = document.createElement('div');
      card.className = 'carousel-card';
      card.dataset.index = i;

      var inner = document.createElement('div');
      inner.className = 'carousel-card-inner';

      var img = document.createElement('img');
      img.className = 'carousel-card-img' + (i === 0 ? ' active-zoom' : '');
      img.src = apt.images[0].url;
      img.alt = apt.name;
      img.loading = 'lazy';

      var overlay = document.createElement('div');
      overlay.className = 'carousel-card-overlay';

      var glass = document.createElement('div');
      glass.className = 'carousel-card-glass';

      var reflection = document.createElement('div');
      reflection.className = 'carousel-card-reflection';

      var price = document.createElement('div');
      price.className = 'carousel-card-price';
      price.textContent = '$' + apt.pricePerNight.toLocaleString();

      var label = document.createElement('div');
      label.className = 'carousel-card-label';
      var h3 = document.createElement('h3');
      h3.textContent = apt.name;
      var p = document.createElement('p');
      p.textContent = apt.location;
      label.appendChild(h3);
      label.appendChild(p);

      inner.appendChild(img);
      inner.appendChild(overlay);
      inner.appendChild(glass);
      inner.appendChild(reflection);
      inner.appendChild(price);
      inner.appendChild(label);
      card.appendChild(inner);

      card.addEventListener('click', function() {
        var idx = parseInt(this.dataset.index);
        if (idx !== currentSlide) goToSlide(idx);
      });

      heroCarousel.appendChild(card);
    });

    // Build dots
    apartments.forEach(function(_, i) {
      var dot = document.createElement('button');
      dot.className = 'hero-dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', 'Slide ' + (i + 1));
      dot.addEventListener('click', function() { goToSlide(i); });
      heroDots.appendChild(dot);
    });

    // Position cards
    positionCards();

    // Update info
    updateInfo(0);

    // Start autoplay
    startAutoplay();
  }

  // =============================================
  // POSITION CARDS
  // =============================================
  function positionCards() {
    var cards = heroCarousel.querySelectorAll('.carousel-card');
    var count = cards.length;

    cards.forEach(function(card, i) {
      card.className = 'carousel-card';
      var pos = getPosition(i, currentSlide, count);
      card.classList.add('pos-' + pos);
    });
  }

  function getPosition(i, active, count) {
    var diff = i - active;
    // Normalize to handle wrap-around
    if (diff > 2) diff -= count;
    if (diff < -2) diff += count;

    if (diff === 0) return 'center';
    if (diff === 1 || diff === -count + 1) return 'right-1';
    if (diff === -1 || diff === count - 1) return 'left-1';
    if (diff === 2 || diff === -count + 2) return 'right-2';
    if (diff === -2 || diff === count - 2) return 'left-2';
    return 'hidden';
  }

  // =============================================
  // GO TO SLIDE
  // =============================================
  function goToSlide(index) {
    if (isAnimating || index === currentSlide) return;
    isAnimating = true;

    currentSlide = index;
    positionCards();
    setBackground(index);
    updateInfo(index);
    updateDots(index);

    // Zoom effect on new center
    var imgs = heroCarousel.querySelectorAll('.carousel-card-img');
    imgs.forEach(function(img) { img.classList.remove('zooming', 'active-zoom'); });
    setTimeout(function() {
      var centerCard = heroCarousel.querySelector('.carousel-card.pos-center');
      if (centerCard) {
        var img = centerCard.querySelector('.carousel-card-img');
        if (img) {
          img.classList.add('active-zoom');
          setTimeout(function() { img.classList.add('zooming'); }, 100);
        }
      }
    }, 100);

    setTimeout(function() { isAnimating = false; }, 700);
    resetAutoplay();
  }

  // =============================================
  // SET BACKGROUND
  // =============================================
  function setBackground(index) {
    var apt = apartments[index];
    if (!apt) return;
    heroBg.style.backgroundImage = 'url(' + apt.images[0].url + ')';
    heroBg.classList.remove('zooming');
    // Trigger reflow
    void heroBg.offsetWidth;
    heroBg.classList.add('zooming');
  }

  // =============================================
  // UPDATE INFO
  // =============================================
  function updateInfo(index) {
    var apt = apartments[index];
    if (!apt) return;

    heroTitle.textContent = apt.name;
    heroLocation.textContent = apt.location;
    heroRating.textContent = '\u2605 ' + apt.rating;
    heroPrice.innerHTML = '$' + apt.pricePerNight.toLocaleString() + ' <small>/night</small>';
    heroBookBtn.href = 'booking.php?apartment=' + apt.slug;
  }

  // =============================================
  // UPDATE DOTS
  // =============================================
  function updateDots(index) {
    var dots = heroDots.querySelectorAll('.hero-dot');
    dots.forEach(function(dot, i) {
      dot.classList.toggle('active', i === index);
    });
  }

  // =============================================
  // AUTOPLAY
  // =============================================
  function startAutoplay() {
    autoplayTimer = setInterval(function() {
      var next = (currentSlide + 1) % apartments.length;
      goToSlide(next);
    }, 5000);
  }

  function resetAutoplay() {
    clearInterval(autoplayTimer);
    startAutoplay();
  }

  // =============================================
  // PARTICLES
  // =============================================
  function startParticles() {
    var container = document.getElementById('particles');
    if (!container) return;

    for (var i = 0; i < 30; i++) {
      var p = document.createElement('div');
      p.className = 'particle';
      p.style.left = Math.random() * 100 + '%';
      p.style.animationDuration = (10 + Math.random() * 20) + 's';
      p.style.animationDelay = Math.random() * 15 + 's';
      p.style.width = p.style.height = (2 + Math.random() * 4) + 'px';
      container.appendChild(p);
    }
  }

  // =============================================
  // CURSOR GLOW
  // =============================================
  function initCursorGlow() {
    if (!cursorGlow) return;
    document.addEventListener('mousemove', function(e) {
      cursorGlow.style.transform = 'translate(' + e.clientX + 'px, ' + e.clientY + 'px) translate(-50%,-50%)';
    });
    document.addEventListener('mouseleave', function() {
      cursorGlow.style.opacity = '0';
    });
    document.addEventListener('mouseenter', function() {
      cursorGlow.style.opacity = '1';
    });
  }

  // =============================================
  // SCROLL REVEAL
  // =============================================
  function initScrollReveal() {
    var els = document.querySelectorAll('.scroll-reveal');
    if (!els.length) return;

    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          var delay = entry.target.getAttribute('data-delay') || 0;
          setTimeout(function() {
            entry.target.classList.add('visible');
          }, parseInt(delay));
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    els.forEach(function(el) { observer.observe(el); });
  }

  // =============================================
  // COUNTER ANIMATION
  // =============================================
  function initCounters() {
    var counters = document.querySelectorAll('.why-stat-num');
    if (!counters.length) return;

    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(function(c) { observer.observe(c); });
  }

  function animateCounter(el) {
    var target = parseFloat(el.getAttribute('data-target'));
    var duration = 2000;
    var start = performance.now();

    function update(now) {
      var elapsed = now - start;
      var progress = Math.min(elapsed / duration, 1);
      // Ease out cubic
      var eased = 1 - Math.pow(1 - progress, 3);
      var current = eased * target;

      if (Number.isInteger(target)) {
        el.textContent = Math.round(current);
      } else {
        el.textContent = current.toFixed(1);
      }

      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        el.textContent = Number.isInteger(target) ? target : target.toFixed(1);
      }
    }

    requestAnimationFrame(update);
  }

  // =============================================
  // TESTIMONIAL CAROUSEL
  // =============================================
  function initTestimonials() {
    var track = document.getElementById('testimonialTrack');
    var prevBtn = document.getElementById('testPrev');
    var nextBtn = document.getElementById('testNext');
    var dotsContainer = document.getElementById('testDots');
    if (!track || !prevBtn || !nextBtn || !dotsContainer) return;

    var cards = track.querySelectorAll('.testimonial-card');
    if (!cards.length) return;

    var current = 0;
    var total = cards.length;

    // Create dots
    for (var i = 0; i < total; i++) {
      var dot = document.createElement('button');
      dot.className = 'dot' + (i === 0 ? ' active' : '');
      dot.addEventListener('click', function() {
        goToTestimonial(parseInt(this.dataset.index));
      });
      dot.dataset.index = i;
      dotsContainer.appendChild(dot);
    }

    function goToTestimonial(index) {
      current = index;
      track.style.transform = 'translateX(-' + (current * 100) + '%)';
      dotsContainer.querySelectorAll('.dot').forEach(function(d, i) {
        d.classList.toggle('active', i === current);
      });
    }

    prevBtn.addEventListener('click', function() {
      var next = (current - 1 + total) % total;
      goToTestimonial(next);
    });

    nextBtn.addEventListener('click', function() {
      var next = (current + 1) % total;
      goToTestimonial(next);
    });
  }

  // =============================================
  // FAQ ACCORDION
  // =============================================
  function initFAQ() {
    var questions = document.querySelectorAll('.faq-question');
    questions.forEach(function(q) {
      q.addEventListener('click', function() {
        var item = this.parentElement;
        var isOpen = item.classList.contains('open');

        // Close all
        document.querySelectorAll('.faq-item.open').forEach(function(el) {
          el.classList.remove('open');
        });

        // Toggle this one
        if (!isOpen) item.classList.add('open');
      });
    });
  }

  // =============================================
  // NAVBAR SCROLL
  // =============================================
  function initNavbar() {
    var navbar = document.getElementById('navbar');
    if (!navbar) return;

    window.addEventListener('scroll', function() {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
  }

  // =============================================
  // MOBILE MENU
  // =============================================
  function initMobileMenu() {
    var hamburger = document.getElementById('navHamburger');
    var menu = document.getElementById('mobileMenu');
    var overlay = document.getElementById('mobileOverlay');
    var close = document.getElementById('mobileClose');
    if (!hamburger || !menu || !overlay || !close) return;

    function openMenu() {
      menu.classList.add('open');
      overlay.classList.add('open');
      hamburger.classList.add('active');
    }

    function closeMenu() {
      menu.classList.remove('open');
      overlay.classList.remove('open');
      hamburger.classList.remove('active');
    }

    hamburger.addEventListener('click', openMenu);
    close.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);

    // Close on link click
    menu.querySelectorAll('a').forEach(function(a) {
      a.addEventListener('click', closeMenu);
    });
  }

  // =============================================
  // RIPPLE EFFECT ON BUTTONS
  // =============================================
  function initRipple() {
    document.querySelectorAll('.btn-luxury').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        var rect = this.getBoundingClientRect();
        var ripple = document.createElement('span');
        ripple.className = 'ripple';
        var size = Math.max(rect.width, rect.height);
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
        ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
        this.appendChild(ripple);
        setTimeout(function() { ripple.remove(); }, 600);
      });
    });
  }

  // =============================================
  // SWIPE SUPPORT FOR MOBILE
  // =============================================
  function initSwipe() {
    var startX = 0;
    var startY = 0;
    var isSwiping = false;

    document.addEventListener('touchstart', function(e) {
      var touch = e.touches[0];
      startX = touch.clientX;
      startY = touch.clientY;
      isSwiping = true;
    }, { passive: true });

    document.addEventListener('touchmove', function(e) {
      if (!isSwiping) return;
      // Prevent only if horizontal swipe is significant
      var touch = e.touches[0];
      var diffX = Math.abs(touch.clientX - startX);
      var diffY = Math.abs(touch.clientY - startY);
      if (diffX > diffY && diffX > 10) {
        e.preventDefault();
      }
    }, { passive: false });

    document.addEventListener('touchend', function(e) {
      if (!isSwiping || !apartments.length) return;
      isSwiping = false;
      var endX = e.changedTouches[0].clientX;
      var diff = endX - startX;

      if (Math.abs(diff) > 50) {
        if (diff < 0) {
          var next = (currentSlide + 1) % apartments.length;
          goToSlide(next);
        } else {
          var prev = (currentSlide - 1 + apartments.length) % apartments.length;
          goToSlide(prev);
        }
      }
    }, { passive: true });
  }

  // =============================================
  // SMOOTH SCROLL FOR ANCHOR LINKS
  // =============================================
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function(a) {
      a.addEventListener('click', function(e) {
        var target = document.querySelector(this.getAttribute('href'));
        if (target) {
          e.preventDefault();
          var offset = 80;
          var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
          window.scrollTo({ top: top, behavior: 'smooth' });
        }
      });
    });
  }

  // =============================================
  // DATE INPUT DEFAULTS
  // =============================================
  function initDates() {
    var checkIn = document.getElementById('bookCheckIn');
    var checkOut = document.getElementById('bookCheckOut');
    if (checkIn && checkOut) {
      var today = new Date();
      var tomorrow = new Date(today);
      tomorrow.setDate(tomorrow.getDate() + 1);

      var fmt = function(d) {
        return d.getFullYear() + '-' +
          String(d.getMonth() + 1).padStart(2, '0') + '-' +
          String(d.getDate()).padStart(2, '0');
      };

      checkIn.value = fmt(today);
      checkOut.value = fmt(tomorrow);
      checkIn.min = fmt(today);
      checkOut.min = fmt(tomorrow);

      checkIn.addEventListener('change', function() {
        checkOut.min = this.value;
        if (checkOut.value < this.value) checkOut.value = this.value;
      });
    }
  }

  // =============================================
  // NAVBAR BLUR ON HERO HOVER (desktop only)
  // =============================================
  function initHeroHover() {
    // Already handled by scroll listener
  }

  // =============================================
  // KEYBOARD NAVIGATION
  // =============================================
  function initKeyboard() {
    document.addEventListener('keydown', function(e) {
      if (!apartments.length) return;
      if (e.key === 'ArrowLeft') {
        var prev = (currentSlide - 1 + apartments.length) % apartments.length;
        goToSlide(prev);
      } else if (e.key === 'ArrowRight') {
        var next = (currentSlide + 1) % apartments.length;
        goToSlide(next);
      }
    });
  }

  // =============================================
  // INIT
  // =============================================
  function initAll() {
    initNavbar();
    initMobileMenu();
    initSmoothScroll();
    initRipple();
    initCursorGlow();
    initScrollReveal();
    initCounters();
    initTestimonials();
    initFAQ();
    initDates();
    initSwipe();
    initKeyboard();
    init(); // fetches apartments and builds carousel
  }

  // Run on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
