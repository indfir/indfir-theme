/**
 * Indfir 2026 Theme Scripts
 * Vanilla JS — lightweight, zero frameworks.
 */
(function() {
  'use strict';

  // 1. Dark Mode Toggle & Initialization
  var themeToggle = document.getElementById('if-theme-toggle');
  var compactThemeToggle = document.getElementById('if-compact-theme-toggle');

  function initTheme() {
    var savedTheme = localStorage.getItem('indfir_theme');
    if (!savedTheme && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      document.documentElement.setAttribute('data-theme', 'dark');
      document.documentElement.classList.add('dark-mode');
    } else if (savedTheme === 'dark') {
      document.documentElement.setAttribute('data-theme', 'dark');
      document.documentElement.classList.add('dark-mode');
    }
  }
  initTheme();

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

  // 9. Category: Kronologi Unread Marker
  var kronologiContainer = document.getElementById('if-kronologi-container');
  var kronologiFilter = document.getElementById('if-kronologi-unread-filter');
  var prevVisitStr = localStorage.getItem('indfir_prev_visit') || localStorage.getItem('indfir_last_visit');
  var prevVisitTime = prevVisitStr ? new Date(prevVisitStr).getTime() : 0;

  if (kronologiContainer) {
    var kronRows = kronologiContainer.querySelectorAll('.if-kronologi-row');
    function applyKronologiStatus() {
      var markUnread = kronologiFilter ? kronologiFilter.checked : true;
      kronRows.forEach(function(row) {
        var rowTs = parseInt(row.getAttribute('data-timestamp'), 10) * 1000;
        if (markUnread && prevVisitTime && rowTs > prevVisitTime) {
          row.classList.add('is-unread');
          row.classList.remove('is-read');
        } else {
          row.classList.add('is-read');
          row.classList.remove('is-unread');
        }
      });
    }
    applyKronologiStatus();
    if (kronologiFilter) {
      kronologiFilter.addEventListener('change', applyKronologiStatus);
    }
  }

  // 10. Category: Data & AI Level Filter
  var levelBtns = document.querySelectorAll('.if-level-btn');
  var tutCards = document.querySelectorAll('.if-tutorial-card');
  if (levelBtns.length && tutCards.length) {
    levelBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        var targetLevel = this.getAttribute('data-level');
        levelBtns.forEach(function(b) {
          b.setAttribute('aria-pressed', 'false');
          b.classList.remove('is-active');
        });
        this.setAttribute('aria-pressed', 'true');
        this.classList.add('is-active');

        tutCards.forEach(function(card) {
          var cardLevel = card.getAttribute('data-level');
          if (targetLevel === 'all' || cardLevel === targetLevel) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  }

  // 11. Category: Olahraga Tab Switcher
  var sportTabs = document.querySelectorAll('.if-tab-btn');
  sportTabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      var group = this.closest('.if-tab-group');
      if (group) {
        group.querySelectorAll('.if-tab-btn').forEach(function(t) {
          t.setAttribute('aria-selected', 'false');
          t.classList.remove('is-active');
        });
        this.setAttribute('aria-selected', 'true');
        this.classList.add('is-active');
      }
    });
  });

  // 12. Category: Gaya Hidup Calendar (.ics) Export
  function generateAndDownloadICS(title, dateStr) {
    var d = dateStr ? new Date(dateStr) : new Date();
    var y = d.getUTCFullYear();
    var m = String(d.getUTCMonth() + 1).padStart(2, '0');
    var dt = String(d.getUTCDate()).padStart(2, '0');
    var icsDate = y + m + dt;

    var icsContent = [
      'BEGIN:VCALENDAR',
      'VERSION:2.0',
      'PRODID:-//indfir.com//Agenda 2026//ID',
      'BEGIN:VEVENT',
      'SUMMARY:' + title.replace(/,/g, '\\,'),
      'DTSTART;VALUE=DATE:' + icsDate,
      'DTEND;VALUE=DATE:' + icsDate,
      'DESCRIPTION:Acara agenda dari indfir.com',
      'END:VEVENT',
      'END:VCALENDAR'
    ].join('\r\n');

    var blob = new Blob([icsContent], { type: 'text/calendar;charset=utf-8' });
    var link = document.createElement('a');
    link.href = window.URL.createObjectURL(blob);
    link.setAttribute('download', (title.substring(0, 20).replace(/[^a-z0-9]/gi, '_')) + '.ics');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  }

  document.querySelectorAll('.if-btn-icon-ics').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var title = this.getAttribute('data-title') || 'Agenda indfir';
      var dateStr = this.getAttribute('data-date');
      generateAndDownloadICS(title, dateStr);
    });
  });

  var exportAllBtn = document.getElementById('if-export-all-ics-btn');
  if (exportAllBtn) {
    exportAllBtn.addEventListener('click', function() {
      var firstItem = document.querySelector('.if-btn-icon-ics');
      if (firstItem) {
        firstItem.click();
      }
    });
  }

  // 13. Homepage: "5 Hal Hari Ini" Audio Player
  var briefAudioBtn = document.querySelector('.if-home-brief__audio-btn');
  var briefAudioObj = null;
  if (briefAudioBtn) {
    briefAudioBtn.addEventListener('click', function() {
      var audioSrc = this.getAttribute('data-audio-src');
      if (!audioSrc) return;
      if (!briefAudioObj) {
        briefAudioObj = new Audio(audioSrc);
        briefAudioObj.addEventListener('ended', function() {
          briefAudioBtn.classList.remove('is-playing');
          briefAudioBtn.querySelector('span').textContent = 'Dengar · 3 mnt';
        });
      }
      if (briefAudioObj.paused) {
        briefAudioObj.play();
        briefAudioBtn.classList.add('is-playing');
        briefAudioBtn.querySelector('span').textContent = 'Jeda Audio';
      } else {
        briefAudioObj.pause();
        briefAudioBtn.classList.remove('is-playing');
        briefAudioBtn.querySelector('span').textContent = 'Lanjut Putar';
      }
    });
  }

  // 14. Homepage: Reading Duration Tabs (B11)
  var durasiTabs = document.querySelectorAll('.if-durasi-tab');
  var durasiPanels = document.querySelectorAll('[data-duration-panel]');
  if (durasiTabs.length && durasiPanels.length) {
    durasiTabs.forEach(function(tab) {
      tab.addEventListener('click', function() {
        var duration = this.getAttribute('data-duration');
        durasiTabs.forEach(function(t) {
          t.setAttribute('aria-selected', 'false');
          t.classList.remove('is-active');
        });
        this.setAttribute('aria-selected', 'true');
        this.classList.add('is-active');

        durasiPanels.forEach(function(panel) {
          if (panel.getAttribute('data-duration-panel') === duration) {
            panel.style.display = 'grid';
            panel.classList.add('is-active');
          } else {
            panel.style.display = 'none';
            panel.classList.remove('is-active');
          }
        });
      });
    });
  }

  // 15. Homepage: Weekly Quiz Stepper (B13)
  var quizContainer = document.getElementById('if-weekly-quiz-container');
  if (quizContainer) {
    try {
      var quizData = JSON.parse(quizContainer.getAttribute('data-quiz'));
      if (quizData && quizData.questions && quizData.questions.length) {
        var currentQIdx = 0;
        var score = 0;
        var stepLabel = document.getElementById('if-quiz-step-label');
        var questionText = document.getElementById('if-quiz-question-text');
        var optionsGroup = document.getElementById('if-quiz-options-group');
        var actionBtn = document.getElementById('if-quiz-action-btn');
        var progBars = document.getElementById('if-quiz-progress-bars');
        var cardContent = document.getElementById('if-quiz-card-content');

        actionBtn.addEventListener('click', function() {
          var selectedRadio = optionsGroup.querySelector('input[type="radio"]:checked');
          if (!selectedRadio && currentQIdx < quizData.questions.length) {
            alert('Silakan pilih salah satu jawaban terlebih dahulu.');
            return;
          }

          var selectedVal = parseInt(selectedRadio.value, 10);
          if (selectedVal === quizData.questions[currentQIdx].answer) {
            score++;
          }

          currentQIdx++;
          if (currentQIdx < quizData.questions.length) {
            // Render next question
            stepLabel.textContent = 'KUIS MINGGUAN · ' + (currentQIdx + 1) + '/' + quizData.questions.length;
            var nextQ = quizData.questions[currentQIdx];
            questionText.textContent = nextQ.q;

            // Render options
            var optionsHtml = '';
            nextQ.options.forEach(function(opt, optIdx) {
              optionsHtml += '<label class="if-quiz-option">' +
                '<input type="radio" name="if_quiz_radio" value="' + optIdx + '" class="if-quiz-radio">' +
                '<span>' + opt + '</span>' +
                '</label>';
            });
            optionsGroup.innerHTML = optionsHtml;

            // Update progress segments
            var segs = progBars.querySelectorAll('.if-quiz-seg');
            segs.forEach(function(seg, sIdx) {
              if (sIdx <= currentQIdx) {
                seg.classList.add('is-active');
              } else {
                seg.classList.remove('is-active');
              }
            });
          } else {
            // Quiz Complete
            stepLabel.textContent = 'KUIS SELESAI';
            cardContent.innerHTML = '<div class="if-quiz-result">' +
              '<h3 style="font-family: var(--if-font-head); font-size: 32px; margin: 12px 0 8px;">Skor Anda: ' + score + '/' + quizData.questions.length + '</h3>' +
              '<p style="font-size: 16px; color: var(--if-body); line-height: 1.5; margin-bottom: 20px;">' +
              (score >= 4 ? 'Luar biasa! Anda mengikuti berita minggu ini dengan sangat cermat.' : 'Bagus! Tetap pantau berita terbaru di indfir.com untuk kuis pekan depan.') +
              '</p>' +
              '<button type="button" class="if-btn if-btn--ink" onclick="window.location.reload();">Ulangi Kuis</button>' +
              '</div>';
            localStorage.setItem('if_quiz_done', quizData.week || 'done');
          }
        });
      }
    } catch (e) {}
  }

  // Save last visit timestamp (store previous visit first)
  var currentLastVisit = localStorage.getItem('indfir_last_visit');
  if (currentLastVisit) {
    localStorage.setItem('indfir_prev_visit', currentLastVisit);
  }
  var nowIso = new Date().toISOString();
  localStorage.setItem('indfir_last_visit', nowIso);

})();
