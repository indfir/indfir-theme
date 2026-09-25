/**
 * Indfir 2026 Theme Scripts
 * Vanilla JS — lightweight, zero frameworks.
 */
(function() {
  'use strict';

  // 1. Dark Mode Toggle
  var themeToggle = document.getElementById('if-theme-toggle');
  var compactThemeToggle = document.getElementById('if-compact-theme-toggle');

  function toggleTheme() {
    var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    if (isDark) {
      document.documentElement.removeAttribute('data-theme');
      document.documentElement.classList.remove('dark-mode');
      localStorage.setItem('indfir_theme', 'light');
    } else {
      document.documentElement.setAttribute('data-theme', 'dark');
      document.documentElement.classList.add('dark-mode');
      localStorage.setItem('indfir_theme', 'dark');
    }
  }

  if (themeToggle) {
    themeToggle.addEventListener('click', toggleTheme);
  }
  if (compactThemeToggle) {
    compactThemeToggle.addEventListener('click', toggleTheme);
  }

  // 2. ⌘K / Ctrl+K Search Focus
  document.addEventListener('keydown', function(e) {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
      var activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
      if (activeTag === 'input' || activeTag === 'textarea' || activeTag === 'select') {
        return; // Don't hijack if user is typing
      }
      e.preventDefault();
      var searchInput = document.getElementById('if-masthead-q') || document.querySelector('input[type="search"]');
      if (searchInput) {
        searchInput.focus();
        searchInput.select();
      }
    }
  });

  // 3. Mobile Navigation & Search Drawer
  var navToggle = document.getElementById('if-nav-toggle');
  var sectionNav = document.getElementById('if-section-nav');
  var searchToggle = document.getElementById('if-search-toggle');
  var mobileSearchBar = document.getElementById('if-mobile-searchbar');

  if (navToggle && sectionNav) {
    navToggle.addEventListener('click', function() {
      var expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', !expanded);
      sectionNav.classList.toggle('is-open');
    });
  }

  if (searchToggle && mobileSearchBar) {
    searchToggle.addEventListener('click', function() {
      var expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', !expanded);
      mobileSearchBar.classList.toggle('is-open');
      if (!expanded) {
        var input = mobileSearchBar.querySelector('input');
        if (input) input.focus();
      }
    });
  }

  // 4. Back to Top Button
  var topBtn = document.getElementById('if-top');
  if (topBtn) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 400) {
        topBtn.classList.add('is-visible');
      } else {
        topBtn.classList.remove('is-visible');
      }
    }, { passive: true });

    topBtn.addEventListener('click', function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // 5. Reading Progress Bar (Single Article)
  var progressBar = document.getElementById('if-read-progress-bar');
  if (progressBar) {
    window.addEventListener('scroll', function() {
      var docHeight = document.documentElement.scrollHeight - window.innerHeight;
      if (docHeight > 0) {
        var progress = Math.min(100, Math.max(0, (window.scrollY / docHeight) * 100));
        progressBar.style.width = progress + '%';
      }
    }, { passive: true });
  }

  // 6. Copy Link Helper
  var copyBtns = document.querySelectorAll('.if-copy-link');
  copyBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var url = this.getAttribute('data-url') || window.location.href;
      if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function() {
          var original = btn.getAttribute('title') || 'Salin tautan';
          btn.setAttribute('data-copied', 'true');
          btn.setAttribute('aria-label', 'Tautan disalin!');
          setTimeout(function() {
            btn.removeAttribute('data-copied');
            btn.setAttribute('aria-label', original);
          }, 2000);
        });
      }
    });
  });

  // 7. Article Font Size Controls
  var fontSizeBtns = document.querySelectorAll('[data-font-size]');
  var articleContent = document.querySelector('.if-article-content');
  if (fontSizeBtns.length && articleContent) {
    var savedSize = localStorage.getItem('indfir_font_size') || 'normal';
    articleContent.classList.add('font-size-' + savedSize);
    fontSizeBtns.forEach(function(btn) {
      if (btn.getAttribute('data-font-size') === savedSize) {
        btn.setAttribute('aria-pressed', 'true');
      } else {
        btn.setAttribute('aria-pressed', 'false');
      }
      btn.addEventListener('click', function() {
        var size = this.getAttribute('data-font-size');
        articleContent.classList.remove('font-size-small', 'font-size-normal', 'font-size-large');
        articleContent.classList.add('font-size-' + size);
        fontSizeBtns.forEach(function(b) { b.setAttribute('aria-pressed', 'false'); });
        this.setAttribute('aria-pressed', 'true');
        localStorage.setItem('indfir_font_size', size);
      });
    });
  }

  // 8. Sejak Kunjungan Terakhir & Lanjutkan Membaca
  var lastVisitBar = document.getElementById('if-last-visit-bar');
  var continueReadingBar = document.getElementById('if-continue-reading');

  // Track article progress for continue reading
  if (document.body.classList.contains('single-post')) {
    window.addEventListener('scroll', function() {
      var docHeight = document.documentElement.scrollHeight - window.innerHeight;
      if (docHeight > 0) {
        var pct = (window.scrollY / docHeight) * 100;
        if (pct > 10 && pct < 90) {
          var postData = {
            id: document.body.className.match(/postid-(\d+)/) ? document.body.className.match(/postid-(\d+)/)[1] : 0,
            title: document.title,
            url: window.location.href,
            progress: Math.round(pct),
            time: Date.now()
          };
          localStorage.setItem('indfir_reading_state', JSON.stringify(postData));
        }
      }
    }, { passive: true });
  }

  // On homepage: show continue reading if active
  if (continueReadingBar && document.body.classList.contains('home')) {
    try {
      var stateStr = localStorage.getItem('indfir_reading_state');
      var dismissed = sessionStorage.getItem('indfir_dismiss_reading');
      if (stateStr && !dismissed) {
        var state = JSON.parse(stateStr);
        // Show if read within 48h
        if (Date.now() - state.time < 48 * 3600 * 1000 && state.title) {
          var titleEl = continueReadingBar.querySelector('.if-continue-reading__title');
          var linkEl = continueReadingBar.querySelector('.if-continue-reading__link');
          var pctEl = continueReadingBar.querySelector('.if-continue-reading__pct');
          if (titleEl) titleEl.textContent = state.title.split(' — ')[0];
          if (linkEl) linkEl.href = state.url;
          if (pctEl) pctEl.textContent = state.progress + '%';
          continueReadingBar.style.display = 'block';

          var closeBtn = continueReadingBar.querySelector('.if-continue-reading__close');
          if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
              e.preventDefault();
              continueReadingBar.style.display = 'none';
              sessionStorage.setItem('indfir_dismiss_reading', 'true');
            });
          }
        }
      }
    } catch (e) {}
  }

  // Save last visit timestamp
  var nowIso = new Date().toISOString();
  localStorage.setItem('indfir_last_visit', nowIso);

})();
