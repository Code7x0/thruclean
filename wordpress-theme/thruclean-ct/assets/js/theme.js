(function () {
	'use strict';

	var REVEAL_SELECTOR = 'main section:not([data-hero])';

	function prefersReducedMotion() {
		return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	}

	function isInRevealViewport(el) {
		var rect = el.getBoundingClientRect();
		var bottomMargin = window.innerHeight * 0.08;
		return rect.top < window.innerHeight - bottomMargin && rect.bottom > 0;
	}

	function setupScrollReveal() {
		var sections = document.querySelectorAll(REVEAL_SELECTOR);
		if (!sections.length) {
			return function () {};
		}

		if (prefersReducedMotion()) {
			sections.forEach(function (el) {
				el.classList.add('is-visible');
			});
			return function () {};
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.01 }
		);

		sections.forEach(function (section) {
			if (section.classList.contains('is-visible')) {
				return;
			}

			if (isInRevealViewport(section)) {
				section.classList.add('is-visible');
				return;
			}

			observer.observe(section);
		});

		return function () {
			observer.disconnect();
		};
	}

	function initScrollReveal() {
		var cleanup = setupScrollReveal();
		var raf = window.requestAnimationFrame(function () {
			cleanup();
			cleanup = setupScrollReveal();
		});

		return function () {
			window.cancelAnimationFrame(raf);
			cleanup();
		};
	}

	function initStickyHeader() {
		var header = document.querySelector('[data-site-header]');
		if (!header) {
			return function () {};
		}

		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 12);
		};

		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });

		return function () {
			window.removeEventListener('scroll', onScroll);
		};
	}

	function initMobileMenu() {
		var toggle = document.querySelector('[data-mobile-menu-toggle]');
		var menu = document.querySelector('[data-mobile-menu]');
		if (!toggle || !menu) {
			return function () {};
		}

		var iconOpen = toggle.querySelector('[data-menu-icon-open]');
		var iconClose = toggle.querySelector('[data-menu-icon-close]');
		var open = false;

		function setOpen(next) {
			open = next;
			toggle.classList.toggle('is-open', open);
			menu.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
			menu.setAttribute('aria-hidden', open ? 'false' : 'true');
			document.body.style.overflow = open ? 'hidden' : '';

			if (iconOpen && iconClose) {
				iconOpen.classList.toggle('hidden', open);
				iconClose.classList.toggle('hidden', !open);
			}
		}

		toggle.addEventListener('click', function () {
			setOpen(!open);
		});

		menu.querySelectorAll('[data-mobile-menu-link]').forEach(function (link) {
			link.addEventListener('click', function () {
				setOpen(false);
			});
		});

		return function () {
			setOpen(false);
		};
	}

	function initBackToTop() {
		var button = document.querySelector('[data-back-to-top]');
		if (!button) {
			return function () {};
		}

		var onScroll = function () {
			button.classList.toggle('is-visible', window.scrollY > 480);
		};

		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });

		button.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
		});

		return function () {
			window.removeEventListener('scroll', onScroll);
		};
	}

	function initFaqAccordions() {
		var sections = document.querySelectorAll('[data-faq]');
		var cleanups = [];

		sections.forEach(function (section) {
			var triggers = section.querySelectorAll('[data-faq-trigger]');
			var openIndex = -1;

			triggers.forEach(function (trigger, index) {
				var panel = section.querySelector('#' + trigger.getAttribute('aria-controls'));
				var icon = trigger.querySelector('[data-faq-icon]');

				if (trigger.getAttribute('aria-expanded') === 'true') {
					openIndex = index;
				}

				trigger.addEventListener('click', function () {
					var isOpen = openIndex === index;

					if (isOpen) {
						openIndex = -1;
						trigger.setAttribute('aria-expanded', 'false');
						if (panel) {
							panel.classList.remove('is-open');
						}
						if (icon) {
							icon.classList.remove('scale-y-0');
						}
						return;
					}

					triggers.forEach(function (otherTrigger, otherIndex) {
						var otherPanel = section.querySelector('#' + otherTrigger.getAttribute('aria-controls'));
						var otherIcon = otherTrigger.querySelector('[data-faq-icon]');
						var shouldOpen = otherIndex === index;

						otherTrigger.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
						if (otherPanel) {
							otherPanel.classList.toggle('is-open', shouldOpen);
						}
						if (otherIcon) {
							otherIcon.classList.toggle('scale-y-0', shouldOpen);
						}
					});

					openIndex = index;
				});
			});
		});

		return function () {
			cleanups.forEach(function (fn) {
				fn();
			});
		};
	}

	function getCarouselStep(track) {
		var first = track.firstElementChild;
		if (!first) {
			return track.clientWidth;
		}
		return first.getBoundingClientRect().width || track.clientWidth;
	}

	function isCarouselActive(track) {
		return track.scrollWidth > track.clientWidth + 1;
	}

	function updateDotStyles(dotsContainer, activePage) {
		if (!dotsContainer) {
			return;
		}

		dotsContainer.querySelectorAll('[data-carousel-dot]').forEach(function (dot, index) {
			var active = index === activePage;
			dot.setAttribute('aria-current', active ? 'true' : 'false');
			dot.classList.toggle('w-7', active);
			dot.classList.toggle('bg-navy', active);
			dot.classList.toggle('w-2.5', !active);
			dot.classList.toggle('bg-navy/25', !active);
			dot.classList.toggle('hover:bg-navy/40', !active);
		});
	}

	function rebuildDots(dotsContainer, pageCount, activePage, onSelect) {
		if (!dotsContainer) {
			return;
		}

		dotsContainer.innerHTML = '';

		if (pageCount <= 1) {
			dotsContainer.classList.add('hidden');
			return;
		}

		dotsContainer.classList.remove('hidden');

		for (var page = 0; page < pageCount; page += 1) {
			var dot = document.createElement('button');
			dot.type = 'button';
			dot.setAttribute('data-carousel-dot', String(page));
			dot.setAttribute('aria-label', 'Go to slide ' + (page + 1));
			dot.className =
				'h-2.5 min-h-[10px] min-w-[10px] rounded-full transition-all ' +
				(page === activePage ? 'w-7 bg-navy' : 'w-2.5 bg-navy/25 hover:bg-navy/40');

			dot.addEventListener('click', function () {
				onSelect(Number(this.getAttribute('data-carousel-dot')));
			});

			dotsContainer.appendChild(dot);
		}
	}

	function initCarousel(root) {
		var track = root.querySelector('[data-carousel-track]');
		var prevBtn = root.querySelector('[data-carousel-prev]');
		var nextBtn = root.querySelector('[data-carousel-next]');
		var dotsContainer = root.querySelector('[data-carousel-dots]');
		var mode = root.getAttribute('data-carousel') || 'step';
		var activePage = 0;
		var pageCount = 1;

		if (!track) {
			return function () {};
		}

		function measure() {
			var active = isCarouselActive(track);

			root.classList.toggle('carousel-active', active);

			if (!active) {
				if (prevBtn) {
					prevBtn.disabled = true;
				}
				if (nextBtn) {
					nextBtn.disabled = true;
				}
				if (dotsContainer) {
					dotsContainer.classList.add('hidden');
				}
				return;
			}

			if (mode === 'before-after') {
				pageCount = track.children.length;
				activePage = Math.round(track.scrollLeft / track.clientWidth);
			} else {
				var step = getCarouselStep(track);
				var itemCount = track.children.length;
				var perView = Math.max(1, Math.round(track.clientWidth / step));
				pageCount = Math.max(1, itemCount - perView + 1);
				activePage = Math.min(Math.round(track.scrollLeft / step), pageCount - 1);
			}

			if (prevBtn) {
				prevBtn.disabled = activePage <= 0;
			}
			if (nextBtn) {
				nextBtn.disabled = activePage >= pageCount - 1;
			}

			rebuildDots(dotsContainer, pageCount, activePage, scrollToPage);
		}

		function scrollToPage(page) {
			if (!isCarouselActive(track)) {
				return;
			}

			var clamped;
			if (mode === 'before-after') {
				clamped = Math.max(0, Math.min(page, track.children.length - 1));
				track.scrollTo({
					left: clamped * track.clientWidth,
					behavior: prefersReducedMotion() ? 'auto' : 'smooth',
				});
			} else {
				var step = getCarouselStep(track);
				clamped = Math.max(0, Math.min(page, pageCount - 1));
				track.scrollTo({
					left: clamped * step,
					behavior: prefersReducedMotion() ? 'auto' : 'smooth',
				});
			}

			activePage = clamped;
			if (prevBtn) {
				prevBtn.disabled = activePage <= 0;
			}
			if (nextBtn) {
				nextBtn.disabled = activePage >= pageCount - 1;
			}
			updateDotStyles(dotsContainer, activePage);
		}

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				scrollToPage(activePage - 1);
			});
		}

		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				scrollToPage(activePage + 1);
			});
		}

		track.addEventListener('scroll', measure, { passive: true });
		window.addEventListener('resize', measure);

		measure();

		return function () {
			track.removeEventListener('scroll', measure);
			window.removeEventListener('resize', measure);
		};
	}

	function initCarousels() {
		var cleanups = [];
		document.querySelectorAll('[data-carousel]').forEach(function (root) {
			cleanups.push(initCarousel(root));
		});

		return function () {
			cleanups.forEach(function (cleanup) {
				cleanup();
			});
		};
	}

	function init() {
		var cleanups = [
			initScrollReveal(),
			initStickyHeader(),
			initMobileMenu(),
			initBackToTop(),
			initFaqAccordions(),
			initCarousels(),
		];

		return function () {
			cleanups.forEach(function (cleanup) {
				cleanup();
			});
		};
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
