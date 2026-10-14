(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		/* Almanak (page-calendar.php): year tabs + ringkas/rinci view toggle.
		   Hash keeps the year linkable; the view is remembered per browser. */
		var alm = document.querySelector('.alm');
		var almTabs = document.querySelectorAll('.alm-years__tab');
		if (alm && almTabs.length) {
			var almShow = function (year) {
				var found = false;
				document.querySelectorAll('.alm-year').forEach(function (sec) {
					var on = sec.dataset.year === year;
					sec.classList.toggle('is-active', on);
					if (on) { found = true; }
				});
				if (!found) { return; }
				almTabs.forEach(function (tab) {
					tab.classList.toggle('is-active', tab.dataset.year === year);
				});
			};
			var almView = function (view, remember) {
				alm.classList.toggle('alm--ringkas', view === 'ringkas');
				alm.classList.toggle('alm--rinci', view === 'rinci');
				document.querySelectorAll('.alm-view__btn').forEach(function (b) {
					var on = b.dataset.view === view;
					b.classList.toggle('is-active', on);
					b.setAttribute('aria-pressed', on ? 'true' : 'false');
				});
				if (remember) {
					try { localStorage.setItem('indfir_alm_view', view); } catch (e) {}
				}
			};
			almTabs.forEach(function (tab) {
				tab.addEventListener('click', function (event) {
					event.preventDefault();
					almShow(tab.dataset.year);
					if (history.replaceState) {
						history.replaceState(null, '', '#tahun-' + tab.dataset.year);
					}
				});
			});
			document.querySelectorAll('.alm-view__btn').forEach(function (b) {
				b.addEventListener('click', function () { almView(b.dataset.view, true); });
			});
			/* Month name in a compact card opens that month in the detail view. */
			document.querySelectorAll('.alm-goto').forEach(function (a) {
				a.addEventListener('click', function (event) {
					event.preventDefault();
					almView('rinci', true);
					var target = document.getElementById(a.dataset.month);
					if (target) {
						target.scrollIntoView();
						if (history.replaceState) { history.replaceState(null, '', '#' + a.dataset.month); }
					}
				});
			});

			/* Sky-event notes in the detail aside are clamped; a tap opens them. */
			document.querySelectorAll('.alm-sky__btn').forEach(function (b) {
				b.addEventListener('click', function () {
					b.setAttribute('aria-expanded', b.getAttribute('aria-expanded') === 'true' ? 'false' : 'true');
				});
			});

			var saved = null;
			try { saved = localStorage.getItem('indfir_alm_view'); } catch (e) {}
			var almHash = window.location.hash.match(/^#tahun-(\d{4})$/);
			var almMonth = window.location.hash.match(/^#([a-z]+-(\d{4}))$/);
			if (almMonth) {
				/* A deep link to a month always lands on the detail view. */
				almShow(almMonth[2]);
				almView('rinci', false);
				var t = document.getElementById(almMonth[1]);
				if (t) { t.scrollIntoView(); }
			} else {
				if (almHash) { almShow(almHash[1]); }
				almView(saved === 'rinci' ? 'rinci' : 'ringkas', false);
			}
		}
	});
})();
