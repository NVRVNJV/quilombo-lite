(function () {
	'use strict';

	var root = document.documentElement;
	var savedTheme = localStorage.getItem('ndb-theme') || 'light';
	var savedLanguage = localStorage.getItem('ndb-language') || 'es';

	root.dataset.theme = savedTheme;
	root.dataset.lang = savedLanguage;
	root.lang = savedLanguage;

	function updateLanguageAttributes() {
		['aria-label', 'placeholder', 'data-replyto', 'value'].forEach(function (attribute) {
			document.querySelectorAll('[data-en-' + attribute + ']').forEach(function (element) {
				var value = element.getAttribute('data-' + root.dataset.lang + '-' + attribute);
				if (value !== null) {
					element.setAttribute(attribute, value);
				}
			});
		});
	}

	function updateControls() {
		var themeButton = document.querySelector('[data-theme-toggle]');
		var languageButton = document.querySelector('[data-language-toggle]');

		if (themeButton) {
			themeButton.setAttribute('aria-pressed', root.dataset.theme === 'dark' ? 'true' : 'false');
			var lightLabel = root.dataset.lang === 'en' ? 'Switch to light mode' : 'Activar modo claro';
			var darkLabel = root.dataset.lang === 'en' ? 'Switch to dark mode' : 'Activar modo oscuro';
			themeButton.setAttribute('aria-label', root.dataset.theme === 'dark' ? lightLabel : darkLabel);
			themeButton.textContent = root.dataset.theme === 'dark' ? '☀' : '◐';
		}

		if (languageButton) {
			languageButton.setAttribute('aria-label', root.dataset.lang === 'es' ? 'Switch to English' : 'Cambiar a español');
		}
	}

	function setupRotatingTitle() {
		var title = document.querySelector('[data-rotating-title]');
		var titles;
		var currentIndex = 0;
		var intervalId = null;
		var swapTimeoutId = null;
		var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		if (!title) {
			return;
		}

		try {
			titles = JSON.parse(title.dataset.titles || '[]');
		} catch (error) {
			return;
		}

		if (!Array.isArray(titles) || titles.length < 2 || reduceMotion) {
			return;
		}

		function showNextTitle() {
			title.classList.add('is-changing');
			window.clearTimeout(swapTimeoutId);
			swapTimeoutId = window.setTimeout(function () {
				currentIndex = (currentIndex + 1) % titles.length;
				title.textContent = titles[currentIndex];
				title.classList.remove('is-changing');
			}, 220);
		}

		function startRotation() {
			if (!intervalId) {
				intervalId = window.setInterval(showNextTitle, 4000);
			}
		}

		function stopRotation() {
			window.clearInterval(intervalId);
			intervalId = null;
		}

		title.addEventListener('mouseenter', stopRotation);
		title.addEventListener('mouseleave', startRotation);
		title.addEventListener('focus', stopRotation);
		title.addEventListener('blur', startRotation);
		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stopRotation();
			} else {
				startRotation();
			}
		});

		startRotation();
	}

	function setupStickyHeader() {
		var header = document.querySelector('.site-header');

		if (!header) {
			return;
		}

		function updateHeader() {
			header.classList.toggle('is-scrolled', window.scrollY > 24);
		}

		updateHeader();
		window.addEventListener('scroll', updateHeader, { passive: true });
	}

	function setupCommentReplyHeading() {
		var parent = document.querySelector('#comment_parent');
		var heading = document.querySelector('#reply-title[data-es-default]');

		if (!parent || !heading) {
			return;
		}

		// WordPress changes the hidden parent field when moving or resetting the form.
		new MutationObserver(function () {
			var reply = document.querySelector('.comment-reply-link[data-commentid="' + Number(parent.value) + '"]');
			['es', 'en'].forEach(function (language) {
				var label = heading.querySelector('.lang-' + language);
				var replyTo = reply && reply.getAttribute('data-' + language + '-data-replyto');
				label.textContent = replyTo || heading.getAttribute('data-' + language + '-default');
			});
		}).observe(parent, { attributes: true, attributeFilter: ['value'] });
	}

	document.addEventListener('DOMContentLoaded', function () {
		var themeButton = document.querySelector('[data-theme-toggle]');
		var languageButton = document.querySelector('[data-language-toggle]');

		updateControls();
		updateLanguageAttributes();
		setupRotatingTitle();
		setupStickyHeader();
		setupCommentReplyHeading();

		if (themeButton) {
			themeButton.addEventListener('click', function () {
				root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
				localStorage.setItem('ndb-theme', root.dataset.theme);
				updateControls();
			});
		}

		if (languageButton) {
			languageButton.addEventListener('click', function () {
				root.dataset.lang = root.dataset.lang === 'es' ? 'en' : 'es';
				root.lang = root.dataset.lang;
				localStorage.setItem('ndb-language', root.dataset.lang);
				updateControls();
				updateLanguageAttributes();
			});
		}
	});
})();
