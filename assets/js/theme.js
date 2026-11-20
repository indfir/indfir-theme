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

  // ==========================================
  // Google Finance Charts Interactive Engine
  // ==========================================
  function initGoogleFinanceCharts() {
    var cards = document.querySelectorAll('.js-gf-card');
    if (!cards.length) return;

    function formatMarketVal(val, isIhsg) {
      var num = parseFloat(val);
      if (isNaN(num)) return val;
      if (isIhsg) {
        var parts = num.toFixed(2).split('.');
        var intPart = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return intPart + ',' + parts[1];
      } else {
        var parts = num.toFixed(0).split('.');
        return parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
      }
    }

    function getBezierPath(pts) {
      if (!pts || pts.length < 2) return '';
      var path = 'M ' + pts[0][0] + ',' + pts[0][1];
      var k = 0.2;
      for (var i = 0; i < pts.length - 1; i++) {
        var p0 = pts[Math.max(0, i - 1)];
        var p1 = pts[i];
        var p2 = pts[i + 1];
        var p3 = pts[Math.min(pts.length - 1, i + 2)];
        var cp1x = (p1[0] + (p2[0] - p0[0]) * k).toFixed(1);
        var cp1y = (p1[1] + (p2[1] - p0[1]) * k).toFixed(1);
        var cp2x = (p2[0] - (p3[0] - p1[0]) * k).toFixed(1);
        var cp2y = (p2[1] - (p3[1] - p1[1]) * k).toFixed(1);
        path += ' C ' + cp1x + ',' + cp1y + ' ' + cp2x + ',' + cp2y + ' ' + p2[0] + ',' + p2[1];
      }
      return path;
    }

    cards.forEach(function(card) {
      var dataEl = card.querySelector('.js-gf-data');
      if (!dataEl) return;
      var timeframesData = null;
      try {
        timeframesData = JSON.parse(dataEl.textContent);
      } catch (e) {
        return;
      }
      if (!timeframesData) return;

      var symbol = card.getAttribute('data-symbol') || '';
      var decAttr = card.getAttribute('data-decimals');
      var isIhsg = decAttr !== null ? (decAttr === '2') : (symbol === 'ihsg');

      var priceEl = card.querySelector('.js-gf-price');
      var pillEl = card.querySelector('.js-gf-pill');
      var pctEl = card.querySelector('.js-gf-pct');
      var deltaEl = card.querySelector('.js-gf-delta');
      var chartWrap = card.querySelector('.js-gf-chart-wrap');
      var svg = card.querySelector('.js-gf-svg');
      var areaPath = card.querySelector('.js-gf-area');
      var linePath = card.querySelector('.js-gf-line');
      var dotPulse = card.querySelector('.js-gf-dot-pulse');
      var dot = card.querySelector('.js-gf-dot');
      var cursorLine = card.querySelector('.js-gf-cursor-line');
      var cursorDot = card.querySelector('.js-gf-cursor-dot');
      var tooltip = card.querySelector('.js-gf-tooltip');
      var tooltipVal = card.querySelector('.js-gf-tooltip-val');
      var tooltipTime = card.querySelector('.js-gf-tooltip-time');
      var prevLine = card.querySelector('.if-gf-card__prev-line');
      var prevTexts = card.querySelectorAll('.if-gf-card__prev-text, .if-gf-card__prev-val');
      var tabBtns = card.querySelectorAll('.if-gf-card__tab');

      var currentTfKey = '1D';
      var currentCoords = [];
      var currentPoints = [];

      var W = 540;
      var H = 200;
      var padLeft = 46;
      var padRight = 14;
      var padTop = 20;
      var padBot = 35;
      var chartW = W - padLeft - padRight;
      var chartH = H - padTop - padBot;
      var baselineY = padTop + chartH;

      function renderTimeframe(tfKey) {
        var tf = timeframesData[tfKey];
        if (!tf || !tf.points || !tf.points.length) return;
        currentTfKey = tfKey;
        currentPoints = tf.points;

        var isUp = !!tf.up;
        var color = isUp ? '#15803d' : '#b91c1c';
        var lastPt = tf.points[tf.points.length - 1];

        // 1. Update Header text
        if (priceEl) priceEl.textContent = formatMarketVal(lastPt.v, isIhsg);
        if (pillEl) {
          pillEl.classList.remove('is-up', 'is-down');
          pillEl.classList.add(isUp ? 'is-up' : 'is-down');
          var arrowHtml = isUp
            ? '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>'
            : '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>';
          pillEl.innerHTML = arrowHtml + '<span class="js-gf-pct">' + (tf.change ? tf.change.replace(/^[+-]/, '') : '0,00%') + '</span>';
        }
        if (deltaEl) {
          deltaEl.classList.remove('is-up', 'is-down');
          deltaEl.classList.add(isUp ? 'is-up' : 'is-down');
          deltaEl.textContent = tf.delta || '';
        }

        // 2. Compute bounds
        var vals = tf.points.map(function(p) { return p.v; });
        if (tf.has_prev && tf.prev_close) {
          vals.push(tf.prev_close);
        }
        var minVal = Math.min.apply(null, vals);
        var maxVal = Math.max.apply(null, vals);
        var span = maxVal - minVal;
        if (span <= 0) span = 10;

        var rawStep = (span * 1.25) / 4;
        var mag = Math.pow(10, Math.max(0, Math.floor(Math.log10(rawStep))));
        var res = rawStep / mag;
        var step = mag;
        if (res > 5) step = 10 * mag;
        else if (res > 2) step = 5 * mag;
        else if (res > 1) step = 2 * mag;

        var topTick = Math.ceil((maxVal + span * 0.12) / step) * step;
        var ticks = [];
        for (var t = 0; t < 5; t++) {
          ticks.push(topTick - t * step);
        }
        var yMax = ticks[0];
        var yMin = ticks[ticks.length - 1];
        var ySpan = yMax - yMin;
        if (ySpan <= 0) ySpan = 1;

        // Update Y axis labels
        var yLabels = card.querySelectorAll('.if-gf-card__y-text');
        yLabels.forEach(function(lbl, lIdx) {
          if (ticks[lIdx] !== undefined) {
            lbl.textContent = formatMarketVal(ticks[lIdx], false);
          }
        });

        // 3. Compute Coordinates (time-based for 1D, index-based for historical)
        currentCoords = [];
        var numPoints = tf.points.length;
        var is1D = (currentTfKey === '1D' && !tf.index_x);

        tf.points.forEach(function(pt, pIdx) {
          var px;
          if (is1D && pt.t && (pt.t.indexOf('.') !== -1 || pt.t.indexOf(':') !== -1)) {
            var parts = pt.t.replace(':', '.').split('.');
            var h = parseInt(parts[0], 10);
            var m = parseInt(parts[1] || '0', 10);
            var mins = (h - 9) * 60 + m;
            var ratio = Math.max(0, Math.min(1, mins / 420));
            px = padLeft + (ratio * chartW);
          } else {
            px = padLeft + (pIdx / Math.max(1, numPoints - 1)) * chartW;
          }
          var py = padTop + (1 - ((pt.v - yMin) / ySpan)) * chartH;
          currentCoords.push([parseFloat(px.toFixed(1)), parseFloat(py.toFixed(1)), pt]);
        });

        // 4. Update SVG Curves & Gradients
        var lineD = getBezierPath(currentCoords);
        var lastCoord = currentCoords[currentCoords.length - 1];
        var firstCoord = currentCoords[0];
        var areaD = lineD + ' L ' + lastCoord[0] + ',' + baselineY + ' L ' + firstCoord[0] + ',' + baselineY + ' Z';

        if (linePath) {
          linePath.setAttribute('d', lineD);
          linePath.setAttribute('stroke', color);
        }
        if (areaPath) {
          areaPath.setAttribute('d', areaD);
        }
        if (dot) {
          dot.setAttribute('cx', lastCoord[0]);
          dot.setAttribute('cy', lastCoord[1]);
          dot.setAttribute('fill', color);
        }
        if (dotPulse) {
          dotPulse.setAttribute('cx', lastCoord[0]);
          dotPulse.setAttribute('cy', lastCoord[1]);
          dotPulse.setAttribute('fill', color);
        }

        // Gradient color stops
        var gradStops = card.querySelectorAll('#gfGrad_' + symbol + ' stop');
        gradStops.forEach(function(stop) {
          stop.setAttribute('stop-color', color);
        });

        // 5. Previous Close reference line
        if (tf.has_prev && tf.prev_close && prevLine) {
          var prevY = padTop + (1 - ((tf.prev_close - yMin) / ySpan)) * chartH;
          prevY = Math.max(padTop, Math.min(H - padBot, prevY)).toFixed(1);
          prevLine.style.display = '';
          prevLine.setAttribute('y1', prevY);
          prevLine.setAttribute('y2', prevY);
          prevTexts.forEach(function(ptEl) {
            ptEl.style.display = '';
            if (ptEl.classList.contains('if-gf-card__prev-val')) {
              ptEl.setAttribute('y', (parseFloat(prevY) + 13).toString());
              ptEl.textContent = formatMarketVal(tf.prev_close, isIhsg);
            } else if (ptEl.textContent.trim().toLowerCase() === 'previous') {
              ptEl.setAttribute('y', (parseFloat(prevY) - 10).toString());
            } else {
              ptEl.setAttribute('y', (parseFloat(prevY) + 1).toString());
            }
          });
        } else {
          if (prevLine) prevLine.style.display = 'none';
          prevTexts.forEach(function(ptEl) { ptEl.style.display = 'none'; });
        }

        // 6. X-axis tick labels
        var xTickEls = card.querySelectorAll('.if-gf-card__x-text');
        if (tf.x_ticks && tf.x_ticks.length) {
          var xCount = tf.x_ticks.length;
          xTickEls.forEach(function(xtEl, xIdx) {
            if (tf.x_ticks[xIdx]) {
              xtEl.style.display = '';
              xtEl.textContent = tf.x_ticks[xIdx];
              var tickX;
              if (is1D && (tf.x_ticks[xIdx].indexOf('.') !== -1 || tf.x_ticks[xIdx].indexOf(':') !== -1)) {
                var parts = tf.x_ticks[xIdx].replace(':', '.').split('.');
                var h = parseInt(parts[0], 10);
                var m = parseInt(parts[1] || '0', 10);
                var mins = (h - 9) * 60 + m;
                var ratio = Math.max(0, Math.min(1, mins / 420));
                tickX = padLeft + (ratio * chartW);
              } else {
                tickX = padLeft + (xIdx / Math.max(1, xCount - 1)) * chartW;
              }
              var anchor = (xIdx === 0) ? 'start' : ((xIdx === xCount - 1) ? 'end' : 'middle');
              xtEl.setAttribute('x', tickX.toFixed(1));
              xtEl.setAttribute('text-anchor', anchor);
            } else {
              xtEl.style.display = 'none';
            }
          });
        }
      }

      // Tab Click Listeners
      tabBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          tabBtns.forEach(function(b) {
            b.classList.remove('is-active');
            b.setAttribute('aria-selected', 'false');
          });
          btn.classList.add('is-active');
          btn.setAttribute('aria-selected', 'true');
          var rangeKey = btn.getAttribute('data-range') || '1D';
          renderTimeframe(rangeKey);
        });
      });

      // Hover Crosshair & Tooltip
      if (chartWrap) {
        chartWrap.addEventListener('mousemove', function(e) {
          if (!currentCoords.length) return;
          var rect = chartWrap.getBoundingClientRect();
          var mouseX = e.clientX - rect.left;
          var svgX = (mouseX / rect.width) * W;

          // If hovering beyond the last plotted point (unfilled future session), hide cursor & tooltip
          var lastCoord = currentCoords[currentCoords.length - 1];
          if (svgX > lastCoord[0] + 12) {
            if (cursorLine) cursorLine.style.opacity = '0';
            if (cursorDot) cursorDot.style.opacity = '0';
            if (tooltip) tooltip.style.opacity = '0';
            return;
          }

          // Find closest coordinate point
          var closest = currentCoords[0];
          var minDiff = Math.abs(svgX - closest[0]);
          for (var i = 1; i < currentCoords.length; i++) {
            var diff = Math.abs(svgX - currentCoords[i][0]);
            if (diff < minDiff) {
              minDiff = diff;
              closest = currentCoords[i];
            }
          }

          if (cursorLine) {
            cursorLine.setAttribute('x1', closest[0]);
            cursorLine.setAttribute('x2', closest[0]);
            cursorLine.style.opacity = '1';
          }
          if (cursorDot) {
            cursorDot.setAttribute('cx', closest[0]);
            cursorDot.setAttribute('cy', closest[1]);
            cursorDot.style.opacity = '1';
          }

          if (tooltip && tooltipVal && tooltipTime) {
            tooltipVal.textContent = formatMarketVal(closest[2].v, isIhsg);
            tooltipTime.textContent = closest[2].t + (currentTfKey === '1D' ? ' WIB' : '');
            var pctLeft = (closest[0] / W) * 100;
            var pctTop = (closest[1] / H) * 100;
            tooltip.style.left = pctLeft + '%';
            tooltip.style.top = pctTop + '%';
            tooltip.style.opacity = '1';
          }

          if (priceEl) {
            priceEl.textContent = formatMarketVal(closest[2].v, isIhsg);
          }
        });

        chartWrap.addEventListener('mouseleave', function() {
          if (cursorLine) cursorLine.style.opacity = '0';
          if (cursorDot) cursorDot.style.opacity = '0';
          if (tooltip) tooltip.style.opacity = '0';
          var tf = timeframesData[currentTfKey];
          if (tf && tf.points && tf.points.length && priceEl) {
            var lastPt = tf.points[tf.points.length - 1];
            priceEl.textContent = formatMarketVal(lastPt.v, isIhsg);
          }
        });
      }

      // Initialize with 1D
      renderTimeframe('1D');
    });
  }

  // Initialize Google Finance charts when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGoogleFinanceCharts);
  } else {
    initGoogleFinanceCharts();
  }

  // Save last visit timestamp (store previous visit first)
  var currentLastVisit = localStorage.getItem('indfir_last_visit');
  if (currentLastVisit) {
    localStorage.setItem('indfir_prev_visit', currentLastVisit);
  }
  var nowIso = new Date().toISOString();
  localStorage.setItem('indfir_last_visit', nowIso);

})();
