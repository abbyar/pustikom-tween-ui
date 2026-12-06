/**
 * PUSTIKOM Tween — GSAP & Tween UI Interactive Motion Engine
 *
 * Implements 11 Tween UI components in pure vanilla JS + GSAP + ScrollTrigger:
 * 1. Navbar Pill Glide (gliding highlight, scroll progress hairline, orbital dot, auto-hide, wipe menu)
 * 2. Theme Toggle Reveal (View Transitions API radial clip-path reveal)
 * 3. Morphing Text (gooey SVG alpha-threshold liquid blur morph)
 * 4. Magnetic Button (GSAP quickTo cursor pull + label parallax)
 * 5. Number Counter (ScrollTrigger digit spin-up)
 * 6. Integration Hub (dynamic Bezier SVG spokes + draw-on-scroll + traveling light beams)
 * 7. Sliding Tabs (GSAP sliding lime indicator + staggered card filter)
 * 8. Card Spotlight Grid (3D pointer tilt + radial spotlight + sibling scale/dim)
 * 9. FAQ Accordion (single-open GSAP height + content reveal)
 * 10. CTA Starfall (drifting starfield canvas pausing off-screen & in background tabs)
 * 11. Footer Wordmark Rise (masked per-letter rise on ScrollTrigger)
 */
(function () {
	'use strict';

	var prefersReducedMotion =
		window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hasGSAP = typeof window.gsap !== 'undefined';
	var hasScrollTrigger = typeof window.ScrollTrigger !== 'undefined';

	if (hasGSAP && hasScrollTrigger) {
		window.gsap.registerPlugin(window.ScrollTrigger);
	}

	/* =========================================================================
	   1. NAVBAR PILL GLIDE
	   ========================================================================= */
	function initNavbarPillGlide() {
		var wrap = document.querySelector('[data-tw-navbar]');
		var nav = document.querySelector('[data-tw-nav]');
		var glide = document.querySelector('[data-tw-nav-glide]');
		var progress = document.querySelector('[data-tw-pill-progress]');
		var orbitRing = document.querySelector('[data-tw-orbit-ring]');

		if (nav && glide) {
			var links = nav.querySelectorAll('a');
			var moveGlide = function (el) {
				var navRect = nav.getBoundingClientRect();
				var rect = el.getBoundingClientRect();
				var x = rect.left - navRect.left;
				var w = rect.width;
				if (hasGSAP && !prefersReducedMotion) {
					window.gsap.to(glide, {
						x: x,
						width: w,
						opacity: 1,
						duration: 0.32,
						ease: 'power3.out',
						overwrite: 'auto',
					});
				} else {
					glide.style.transform = 'translateX(' + x + 'px)';
					glide.style.width = w + 'px';
					glide.style.opacity = '1';
				}
			};

			links.forEach(function (link) {
				link.addEventListener('mouseenter', function () {
					moveGlide(link);
				});
				link.addEventListener('focus', function () {
					moveGlide(link);
				});
			});

			nav.addEventListener('mouseleave', function () {
				if (hasGSAP && !prefersReducedMotion) {
					window.gsap.to(glide, { opacity: 0, duration: 0.25, overwrite: 'auto' });
				} else {
					glide.style.opacity = '0';
				}
			});
		}

		// Scroll progress hairline, orbital dot & auto-hide on scroll down.
		var lastY = window.scrollY || 0;
		var ticking = false;
		var onScroll = function () {
			if (ticking) return;
			ticking = true;
			window.requestAnimationFrame(function () {
				var y = window.scrollY || 0;
				var maxScroll = Math.max(
					1,
					document.documentElement.scrollHeight - window.innerHeight
				);
				var ratio = Math.min(1, Math.max(0, y / maxScroll));

				if (progress) {
					progress.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
				}
				if (orbitRing && !prefersReducedMotion) {
					orbitRing.style.transform = 'rotate(' + (ratio * 720).toFixed(1) + 'deg)';
				}
				if (wrap) {
					if (y > 180 && y > lastY + 8) {
						wrap.classList.add('is-hidden');
					} else if (y < lastY - 6 || y <= 80) {
						wrap.classList.remove('is-hidden');
					}
				}
				lastY = y;
				ticking = false;
			});
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();

		// Mobile circular wipe menu.
		var openBtn = document.querySelector('[data-tw-mobile-open]');
		var closeBtn = document.querySelector('[data-tw-mobile-close]');
		var overlay = document.querySelector('[data-tw-mobile-overlay]');

		if (openBtn && overlay) {
			var openMenu = function () {
				overlay.classList.add('is-open');
				openBtn.setAttribute('aria-expanded', 'true');
				document.body.style.overflow = 'hidden';
				if (hasGSAP && !prefersReducedMotion) {
					window.gsap.fromTo(
						overlay,
						{ clipPath: 'circle(0% at calc(100% - 2.5rem) 2.5rem)' },
						{
							clipPath: 'circle(150% at calc(100% - 2.5rem) 2.5rem)',
							duration: 0.65,
							ease: 'power4.inOut',
						}
					);
					window.gsap.fromTo(
						overlay.querySelectorAll('.tw-nav-list li'),
						{ y: 36, opacity: 0 },
						{ y: 0, opacity: 1, stagger: 0.06, duration: 0.45, delay: 0.18, ease: 'power3.out' }
					);
				} else {
					overlay.style.clipPath = 'none';
				}
			};

			var closeMenu = function () {
				openBtn.setAttribute('aria-expanded', 'false');
				document.body.style.overflow = '';
				if (hasGSAP && !prefersReducedMotion) {
					window.gsap.to(overlay, {
						clipPath: 'circle(0% at calc(100% - 2.5rem) 2.5rem)',
						duration: 0.45,
						ease: 'power3.inOut',
						onComplete: function () {
							overlay.classList.remove('is-open');
						},
					});
				} else {
					overlay.classList.remove('is-open');
				}
			};

			openBtn.addEventListener('click', openMenu);
			if (closeBtn) closeBtn.addEventListener('click', closeMenu);
			overlay.querySelectorAll('a').forEach(function (a) {
				a.addEventListener('click', closeMenu);
			});
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
					closeMenu();
				}
			});
		}
	}

	/* =========================================================================
	   2. THEME TOGGLE REVEAL (VIEW TRANSITIONS RADIAL WIPE)
	   ========================================================================= */
	function initThemeToggleReveal() {
		var toggleBtn = document.querySelector('[data-tw-theme-toggle]');
		if (!toggleBtn) return;

		var labelEl = toggleBtn.querySelector('[data-tw-theme-label]');
		var syncLabel = function (theme) {
			if (labelEl) {
				labelEl.textContent = theme === 'dark' ? 'Dark' : 'Light';
			}
		};

		syncLabel(document.documentElement.getAttribute('data-theme') || 'dark');

		toggleBtn.addEventListener('click', function () {
			var current = document.documentElement.getAttribute('data-theme') || 'dark';
			var next = current === 'dark' ? 'light' : 'dark';

			var applyTheme = function () {
				document.documentElement.setAttribute('data-theme', next);
				try {
					localStorage.setItem('pktw-theme', next);
				} catch (e) {}
				syncLabel(next);
			};

			if (!document.startViewTransition || prefersReducedMotion) {
				applyTheme();
				return;
			}

			var rect = toggleBtn.getBoundingClientRect();
			var x = rect.left + rect.width / 2;
			var y = rect.top + rect.height / 2;
			var endRadius = Math.hypot(
				Math.max(x, window.innerWidth - x),
				Math.max(y, window.innerHeight - y)
			);

			var transition = document.startViewTransition(applyTheme);
			transition.ready.then(function () {
				document.documentElement.animate(
					{
						clipPath: [
							'circle(0px at ' + x + 'px ' + y + 'px)',
							'circle(' + endRadius + 'px at ' + x + 'px ' + y + 'px)',
						],
					},
					{
						duration: 580,
						easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
						pseudoElement: '::view-transition-new(root)',
					}
				);
			});
		});
	}

	/* =========================================================================
	   3. MORPHING TEXT (GOOEY BLUR ALPHA THRESHOLD)
	   ========================================================================= */
	function initMorphingText() {
		var container = document.querySelector('[data-tw-morph-words]');
		if (!container) return;

		var raw = container.getAttribute('data-tw-morph-words') || '';
		var words = raw
			.split(',')
			.map(function (w) {
				return w.trim();
			})
			.filter(Boolean);
		if (words.length < 2) return;

		var text1 = container.querySelector('[data-tw-morph-1]');
		var text2 = container.querySelector('[data-tw-morph-2]');
		if (!text1 || !text2) return;

		if (prefersReducedMotion) {
			text1.textContent = words[0];
			text2.style.display = 'none';
			return;
		}

		var index = 0;
		var morphTime = 1.15;
		var cooldownTime = 2.4;
		var morph = 0;
		var cooldown = cooldownTime;
		var lastTime = performance.now();

		text1.textContent = words[0];
		text2.textContent = words[1];

		var setStyles = function (fraction) {
			var f = Math.max(0.001, Math.min(1, fraction));
			text2.style.filter = 'blur(' + Math.min(8 / f - 8, 100).toFixed(2) + 'px)';
			text2.style.opacity = Math.pow(f, 0.4).toFixed(3);

			var inv = Math.max(0.001, 1 - f);
			text1.style.filter = 'blur(' + Math.min(8 / inv - 8, 100).toFixed(2) + 'px)';
			text1.style.opacity = Math.pow(inv, 0.4).toFixed(3);
		};

		var doCooldown = function () {
			morph = 0;
			text2.style.filter = '';
			text2.style.opacity = '1';
			text1.style.filter = '';
			text1.style.opacity = '0';
		};

		doCooldown();

		var animate = function (now) {
			var dt = (now - lastTime) / 1000;
			lastTime = now;

			if (document.hidden) {
				window.requestAnimationFrame(animate);
				return;
			}

			var wasCooling = cooldown > 0;
			cooldown -= dt;

			if (cooldown <= 0) {
				if (wasCooling) {
					index = (index + 1) % words.length;
					text1.textContent = words[index % words.length];
					text2.textContent = words[(index + 1) % words.length];
				}
				morph -= cooldown;
				cooldown = 0;

				var fraction = morph / morphTime;
				if (fraction > 1) {
					cooldown = cooldownTime;
					fraction = 1;
				}
				setStyles(fraction);
			} else {
				doCooldown();
			}

			window.requestAnimationFrame(animate);
		};

		window.requestAnimationFrame(animate);
	}

	/* =========================================================================
	   4. TWEEN UI BUTTONS (10 PRESETS + MAGNETIC + POST BUTTON INTEGRATION)
	   ========================================================================= */
	function initTweenButtons() {
		var cfg = window.pktweenButtonConfig || {
			style: 'shiny',
			shape: 'pill',
			magnetic: true,
			applyPosts: true,
		};

		var ARROW_RIGHT_SVG =
			'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
		var CHEVRON_RIGHT_SVG =
			'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>';
		var ARROW_UP_RIGHT_SVG =
			'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>';

		// 4a. Optionally upgrade WordPress Block Editor & Elementor buttons inside posts/pages.
		if (cfg.applyPosts) {
			var postBtns = document.querySelectorAll(
				'.tw-prose a.wp-block-button__link, .tw-prose a.wp-element-button, .tw-prose a.elementor-button'
			);
			postBtns.forEach(function (el) {
				if (el.classList.contains('tw-btn')) return;
				el.classList.add('tw-btn');
				var isOutline = el.closest('.is-style-outline');
				el.classList.add(isOutline ? 'tw-btn-ghost' : 'tw-btn-primary');
			});
		}

		// 4b. Enhance every .tw-btn with its resolved Tween UI style.
		var allBtns = document.querySelectorAll('.tw-btn');
		var pointerFine = window.matchMedia && window.matchMedia('(pointer: fine)').matches;

		allBtns.forEach(function (btn) {
			if (btn.getAttribute('data-tw-btn-resolved') === '1') return;

			var style = btn.getAttribute('data-tw-btn-style') || cfg.style || 'shiny';
			var shapeOverride = btn.getAttribute('data-tw-btn-shape');
			var inner = btn.querySelector('.tw-btn-inner');

			if (!inner) {
				inner = document.createElement('span');
				inner.className = 'tw-btn-inner';
				while (btn.firstChild) {
					inner.appendChild(btn.firstChild);
				}
				btn.appendChild(inner);
			}

			btn.classList.add('tw-bstyle-' + style);
			if (shapeOverride) {
				btn.classList.add('tw-bshape-' + shapeOverride);
			}
			btn.setAttribute('data-tw-btn-resolved', '1');

			var existingTrack = inner.querySelector('.tw-arrow-track');

			if (style === 'slide-arrow') {
				if (!existingTrack) {
					var track = document.createElement('span');
					track.className = 'tw-arrow-track';
					track.setAttribute('aria-hidden', 'true');
					track.innerHTML = ARROW_RIGHT_SVG + ARROW_RIGHT_SVG;
					inner.appendChild(track);
				}
			} else if (style === 'dot-bloom') {
				if (!inner.querySelector('.tw-dot-bloom-orb')) {
					var orb = document.createElement('span');
					orb.className = 'tw-dot-bloom-orb';
					orb.setAttribute('aria-hidden', 'true');
					inner.insertBefore(orb, inner.firstChild);
				}
			} else if (style === 'glow') {
				if (pointerFine && !prefersReducedMotion) {
					btn.addEventListener('mousemove', function (e) {
						var rect = btn.getBoundingClientRect();
						btn.style.setProperty('--tw-glow-x', (e.clientX - rect.left) + 'px');
						btn.style.setProperty('--tw-glow-y', (e.clientY - rect.top) + 'px');
					});
				}
			} else if (style === 'text-roll') {
				if (!inner.querySelector('.tw-roll-slot')) {
					var labelNode = null;
					for (var i = 0; i < inner.childNodes.length; i++) {
						var node = inner.childNodes[i];
						if (node.nodeType === 1 && node.tagName === 'SPAN' && !node.classList.contains('tw-arrow-track') && node.textContent.trim()) {
							labelNode = node;
							break;
						}
						if (node.nodeType === 3 && node.textContent.trim()) {
							var wrapped = document.createElement('span');
							wrapped.textContent = node.textContent.trim();
							inner.replaceChild(wrapped, node);
							labelNode = wrapped;
							break;
						}
					}
					if (labelNode) {
						var text = labelNode.textContent;
						var slot = document.createElement('span');
						slot.className = 'tw-roll-slot';
						var l1 = document.createElement('span');
						l1.className = 'tw-roll-line';
						l1.textContent = text;
						var l2 = document.createElement('span');
						l2.className = 'tw-roll-line';
						l2.setAttribute('aria-hidden', 'true');
						l2.textContent = text;
						slot.appendChild(l1);
						slot.appendChild(l2);
						labelNode.parentNode.replaceChild(slot, labelNode);
					}
				}
			} else if (style === 'icon-trail') {
				if (existingTrack) existingTrack.style.display = 'none';
				if (!inner.querySelector('.tw-trail-pill')) {
					var trail = document.createElement('span');
					trail.className = 'tw-trail-pill';
					trail.setAttribute('aria-hidden', 'true');
					trail.innerHTML = CHEVRON_RIGHT_SVG + CHEVRON_RIGHT_SVG + CHEVRON_RIGHT_SVG;
					inner.appendChild(trail);
				}
			} else if (style === 'arrow-tile') {
				if (existingTrack) existingTrack.style.display = 'none';
				if (!inner.querySelector('.tw-arrow-tile-box')) {
					var tile = document.createElement('span');
					tile.className = 'tw-arrow-tile-box';
					tile.setAttribute('aria-hidden', 'true');
					tile.innerHTML = ARROW_UP_RIGHT_SVG + ARROW_UP_RIGHT_SVG;
					inner.appendChild(tile);
				}
			} else if (style === 'focus-frame') {
				if (!btn.querySelector('.tw-ff-c')) {
					['tl', 'tr', 'bl', 'br'].forEach(function (pos) {
						var c = document.createElement('span');
						c.className = 'tw-ff-c tw-ff-' + pos;
						c.setAttribute('aria-hidden', 'true');
						btn.appendChild(c);
					});
				}
			}

			// 4c. Magnetic cursor pull (GSAP quickTo).
			var magAttr = btn.getAttribute('data-tw-magnetic');
			var enableMagnetic =
				style === 'magnetic' ||
				(magAttr === 'true') ||
				(Boolean(cfg.magnetic) && magAttr !== 'false');

			if (enableMagnetic && !prefersReducedMotion && hasGSAP && pointerFine) {
				var pullStrength = style === 'magnetic' ? 0.34 : 0.24;
				var innerStrength = style === 'magnetic' ? 0.16 : 0.12;
				var xTo = window.gsap.quickTo(btn, 'x', { duration: 0.45, ease: 'power3.out' });
				var yTo = window.gsap.quickTo(btn, 'y', { duration: 0.45, ease: 'power3.out' });
				var ixTo = window.gsap.quickTo(inner, 'x', { duration: 0.45, ease: 'power3.out' });
				var iyTo = window.gsap.quickTo(inner, 'y', { duration: 0.45, ease: 'power3.out' });

				btn.addEventListener('mousemove', function (e) {
					var rect = btn.getBoundingClientRect();
					var dx = e.clientX - (rect.left + rect.width / 2);
					var dy = e.clientY - (rect.top + rect.height / 2);
					xTo(dx * pullStrength);
					yTo(dy * pullStrength);
					ixTo(dx * innerStrength);
					iyTo(dy * innerStrength);
				});

				btn.addEventListener('mouseleave', function () {
					window.gsap.to(btn, { x: 0, y: 0, duration: 0.65, ease: 'elastic.out(1, 0.4)' });
					window.gsap.to(inner, { x: 0, y: 0, duration: 0.65, ease: 'elastic.out(1, 0.4)' });
				});
			}
		});
	}

	/* =========================================================================
	   5. NUMBER COUNTER (GSAP SCROLLTRIGGER)
	   ========================================================================= */
	function initNumberCounters() {
		var counters = document.querySelectorAll('[data-tw-counter]');
		if (!counters.length) return;

		counters.forEach(function (el) {
			var target = parseFloat(el.getAttribute('data-tw-counter') || '0');
			var decimals = parseInt(el.getAttribute('data-tw-decimals') || '0', 10);

			if (prefersReducedMotion || !hasGSAP) {
				el.textContent = target.toFixed(decimals);
				return;
			}

			var obj = { val: 0 };
			window.gsap.to(obj, {
				val: target,
				duration: 1.6,
				ease: 'power3.out',
				scrollTrigger: hasScrollTrigger
					? {
							trigger: el,
							start: 'top 88%',
							once: true,
					  }
					: undefined,
				onUpdate: function () {
					el.textContent = obj.val.toFixed(decimals);
				},
			});
		});
	}

	/* =========================================================================
	   6. INTEGRATION HUB (DYNAMIC SVG SPOKES + TRAVELING BEAMS)
	   ========================================================================= */
	function initIntegrationHub() {
		var stage = document.querySelector('[data-tw-hub]');
		if (!stage) return;

		var svg = stage.querySelector('[data-tw-hub-svg]');
		var core = stage.querySelector('[data-tw-hub-core]');
		var nodes = stage.querySelectorAll('[data-tw-hub-node]');
		if (!svg || !core || !nodes.length) return;

		var beamTweens = [];

		var drawSpokes = function () {
			beamTweens.forEach(function (t) {
				t.kill();
			});
			beamTweens = [];
			svg.innerHTML = '';

			if (window.innerWidth <= 1024) return;

			var stageRect = stage.getBoundingClientRect();
			var coreRect = core.getBoundingClientRect();
			var cx = coreRect.left - stageRect.left + coreRect.width / 2;
			var cy = coreRect.top - stageRect.top + coreRect.height / 2;

			svg.setAttribute('viewBox', '0 0 ' + stageRect.width + ' ' + stageRect.height);

			nodes.forEach(function (node, idx) {
				var r = node.getBoundingClientRect();
				var side = node.getAttribute('data-tw-hub-side');
				var nx =
					side === 'left'
						? r.right - stageRect.left
						: r.left - stageRect.left;
				var ny = r.top - stageRect.top + r.height / 2;

				var startX = side === 'left' ? coreRect.left - stageRect.left : coreRect.right - stageRect.left;
				var midX = (startX + nx) / 2;
				var d =
					'M ' +
					startX.toFixed(1) +
					' ' +
					cy.toFixed(1) +
					' C ' +
					midX.toFixed(1) +
					' ' +
					cy.toFixed(1) +
					', ' +
					midX.toFixed(1) +
					' ' +
					ny.toFixed(1) +
					', ' +
					nx.toFixed(1) +
					' ' +
					ny.toFixed(1);

				var basePath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
				basePath.setAttribute('d', d);
				basePath.setAttribute('class', 'tw-hub-path-base');
				svg.appendChild(basePath);

				var beamPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
				beamPath.setAttribute('d', d);
				beamPath.setAttribute('class', 'tw-hub-path-beam');
				svg.appendChild(beamPath);

				var len = beamPath.getTotalLength();
				var seg = Math.max(26, len * 0.22);
				beamPath.style.strokeDasharray = seg + ' ' + (len + seg);
				beamPath.style.strokeDashoffset = len + seg;

				if (hasGSAP && !prefersReducedMotion) {
					var tw = window.gsap.to(beamPath, {
						strokeDashoffset: -seg,
						duration: 2.2 + (idx % 3) * 0.35,
						delay: idx * 0.28,
						repeat: -1,
						repeatDelay: 0.7,
						ease: 'power1.inOut',
					});
					beamTweens.push(tw);
				} else {
					beamPath.style.strokeDasharray = 'none';
					beamPath.style.opacity = '0.35';
				}
			});
		};

		drawSpokes();

		var resizeTimer;
		window.addEventListener('resize', function () {
			clearTimeout(resizeTimer);
			resizeTimer = setTimeout(drawSpokes, 160);
		});

		if (hasGSAP && hasScrollTrigger && !prefersReducedMotion) {
			window.gsap.from(core, {
				scale: 0.75,
				opacity: 0,
				duration: 0.75,
				ease: 'back.out(1.6)',
				scrollTrigger: {
					trigger: stage,
					start: 'top 80%',
					once: true,
				},
			});
		}
	}

	/* =========================================================================
	   7. SLIDING TABS + SERVICE FILTER
	   ========================================================================= */
	function initSlidingTabs() {
		var tabBar = document.querySelector('[data-tw-sliding-tabs]');
		if (!tabBar) return;

		var indicator = tabBar.querySelector('[data-tw-tab-indicator]');
		var tabs = tabBar.querySelectorAll('[data-tw-tab]');
		var cards = document.querySelectorAll('[data-tw-service-cat]');
		var activeTab = tabBar.querySelector('.is-active') || tabs[0];

		var moveIndicator = function (el, instant) {
			if (!indicator || !el) return;
			var barRect = tabBar.getBoundingClientRect();
			var rect = el.getBoundingClientRect();
			var x = rect.left - barRect.left;
			var y = rect.top - barRect.top;
			var w = rect.width;
			var h = rect.height;

			if (hasGSAP && !prefersReducedMotion && !instant) {
				window.gsap.to(indicator, {
					x: x - 5.6,
					y: y - 5.6,
					width: w,
					height: h,
					duration: 0.36,
					ease: 'power3.out',
					overwrite: 'auto',
				});
			} else {
				indicator.style.transform =
					'translate(' + (x - 5.6) + 'px, ' + (y - 5.6) + 'px)';
				indicator.style.width = w + 'px';
				indicator.style.height = h + 'px';
			}
		};

		moveIndicator(activeTab, true);
		window.addEventListener('resize', function () {
			moveIndicator(activeTab, true);
		});

		tabs.forEach(function (tab) {
			tab.addEventListener('mouseenter', function () {
				moveIndicator(tab, false);
			});

			tab.addEventListener('click', function () {
				tabs.forEach(function (t) {
					t.classList.remove('is-active');
					t.setAttribute('aria-selected', 'false');
				});
				tab.classList.add('is-active');
				tab.setAttribute('aria-selected', 'true');
				activeTab = tab;
				moveIndicator(tab, false);

				var filter = tab.getAttribute('data-tw-tab');
				var visibleCards = [];

				cards.forEach(function (card) {
					var cat = card.getAttribute('data-tw-service-cat');
					var show = filter === 'all' || cat === filter;
					card.classList.toggle('is-hidden-filter', !show);
					if (show) visibleCards.push(card);
				});

				if (hasGSAP && !prefersReducedMotion && visibleCards.length) {
					window.gsap.fromTo(
						visibleCards,
						{ y: 18, opacity: 0 },
						{
							y: 0,
							opacity: 1,
							duration: 0.4,
							stagger: 0.05,
							ease: 'power3.out',
							overwrite: 'auto',
						}
					);
				}
			});
		});

		tabBar.addEventListener('mouseleave', function () {
			moveIndicator(activeTab, false);
		});
	}

	/* =========================================================================
	   8. CARD SPOTLIGHT GRID (3D TILT + RADIAL GLOW + SIBLING DIM)
	   ========================================================================= */
	function initCardSpotlightGrid() {
		if (prefersReducedMotion) return;
		if (window.matchMedia && !window.matchMedia('(pointer: fine)').matches) return;

		var grids = document.querySelectorAll('[data-tw-spotlight-grid]');
		grids.forEach(function (grid) {
			var cards = grid.querySelectorAll('.tw-spot-card');
			cards.forEach(function (card) {
				card.addEventListener('mouseenter', function () {
					grid.classList.add('has-hover');
					card.classList.add('is-hovered');
				});

				card.addEventListener('mousemove', function (e) {
					var rect = card.getBoundingClientRect();
					var x = e.clientX - rect.left;
					var y = e.clientY - rect.top;
					card.style.setProperty('--spot-x', x.toFixed(1) + 'px');
					card.style.setProperty('--spot-y', y.toFixed(1) + 'px');

					var rx = ((y / rect.height) - 0.5) * -7;
					var ry = ((x / rect.width) - 0.5) * 7;
					card.style.transform =
						'rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(-4px)';
				});

				card.addEventListener('mouseleave', function () {
					grid.classList.remove('has-hover');
					card.classList.remove('is-hovered');
					card.style.transform = '';
				});
			});
		});
	}

	/* =========================================================================
	   9. FAQ ACCORDION (SINGLE-OPEN GSAP)
	   ========================================================================= */
	function initFaqAccordion() {
		var list = document.querySelector('[data-tw-faq]');
		if (!list) return;

		var items = list.querySelectorAll('.tw-faq-item');

		var closeItem = function (item) {
			var panel = item.querySelector('.tw-faq-panel');
			var btn = item.querySelector('.tw-faq-trigger');
			item.classList.remove('is-open');
			if (btn) btn.setAttribute('aria-expanded', 'false');
			if (!panel) return;

			if (hasGSAP && !prefersReducedMotion) {
				window.gsap.to(panel, { height: 0, duration: 0.35, ease: 'power3.inOut', overwrite: 'auto' });
			} else {
				panel.style.height = '0px';
			}
		};

		var openItem = function (item) {
			var panel = item.querySelector('.tw-faq-panel');
			var answer = item.querySelector('.tw-faq-answer');
			var btn = item.querySelector('.tw-faq-trigger');
			item.classList.add('is-open');
			if (btn) btn.setAttribute('aria-expanded', 'true');
			if (!panel) return;

			if (hasGSAP && !prefersReducedMotion) {
				window.gsap.to(panel, {
					height: 'auto',
					duration: 0.42,
					ease: 'power3.out',
					overwrite: 'auto',
				});
				if (answer) {
					window.gsap.fromTo(
						answer,
						{ y: 10, opacity: 0 },
						{ y: 0, opacity: 1, duration: 0.35, delay: 0.08, ease: 'power2.out' }
					);
				}
			} else {
				panel.style.height = 'auto';
			}
		};

		items.forEach(function (item, idx) {
			var btn = item.querySelector('.tw-faq-trigger');
			if (!btn) return;
			if (idx === 0) {
				openItem(item);
			}
			btn.addEventListener('click', function () {
				var wasOpen = item.classList.contains('is-open');
				items.forEach(function (other) {
					if (other !== item && other.classList.contains('is-open')) {
						closeItem(other);
					}
				});
				if (wasOpen) {
					closeItem(item);
				} else {
					openItem(item);
				}
			});
		});
	}

	/* =========================================================================
	   10. CTA STARFALL (CANVAS DRIFTING STARFIELD)
	   ========================================================================= */
	function initCtaStarfall() {
		var canvas = document.querySelector('[data-tw-starfall]');
		if (!canvas) return;

		var ctx = canvas.getContext('2d');
		if (!ctx) return;

		var stars = [];
		var running = false;
		var rafId = null;
		var width = 0;
		var height = 0;

		var resize = function () {
			var rect = canvas.parentElement.getBoundingClientRect();
			var dpr = Math.min(window.devicePixelRatio || 1, 2);
			width = rect.width;
			height = rect.height;
			canvas.width = Math.floor(width * dpr);
			canvas.height = Math.floor(height * dpr);
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

			stars = [];
			var count = Math.min(95, Math.max(40, Math.floor((width * height) / 7500)));
			for (var i = 0; i < count; i++) {
				stars.push({
					x: Math.random() * width,
					y: Math.random() * height,
					r: Math.random() * 1.45 + 0.4,
					vy: Math.random() * 0.35 + 0.12,
					vx: (Math.random() - 0.5) * 0.12,
					a: Math.random() * 0.65 + 0.25,
					hue: Math.random() > 0.78 ? (getComputedStyle(document.documentElement).getPropertyValue('--tw-lime').trim() || '#a3e635') : '#ffffff',
				});
			}
		};

		var drawFrame = function () {
			ctx.clearRect(0, 0, width, height);
			for (var i = 0; i < stars.length; i++) {
				var s = stars[i];
				if (!prefersReducedMotion) {
					s.y += s.vy;
					s.x += s.vx;
					if (s.y > height + 4) {
						s.y = -4;
						s.x = Math.random() * width;
					}
					if (s.x < -4) s.x = width + 4;
					if (s.x > width + 4) s.x = -4;
				}
				ctx.globalAlpha = s.a;
				ctx.fillStyle = s.hue;
				ctx.beginPath();
				ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
				ctx.fill();
			}
			ctx.globalAlpha = 1;
		};

		var loop = function () {
			if (!running || document.hidden) return;
			drawFrame();
			if (!prefersReducedMotion) {
				rafId = window.requestAnimationFrame(loop);
			}
		};

		resize();
		drawFrame();

		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							if (!running) {
								running = true;
								loop();
							}
						} else {
							running = false;
							if (rafId) cancelAnimationFrame(rafId);
						}
					});
				},
				{ threshold: 0.05 }
			);
			io.observe(canvas);
		} else {
			running = true;
			loop();
		}

		document.addEventListener('visibilitychange', function () {
			if (!document.hidden && running && !prefersReducedMotion) {
				loop();
			}
		});

		window.addEventListener('resize', function () {
			resize();
			drawFrame();
		});
	}

	/* =========================================================================
	   11. FOOTER WORDMARK RISE (PER-LETTER MASKED CLIMB)
	   ========================================================================= */
	function initFooterWordmarkRise() {
		var el = document.querySelector('[data-tw-wordmark]');
		if (!el) return;

		var text = (el.textContent || '').trim();
		if (!text) return;

		el.setAttribute('aria-label', text);
		el.innerHTML = '';

		var chars = [];
		for (var i = 0; i < text.length; i++) {
			var mask = document.createElement('span');
			mask.className = 'tw-wordmark-char-mask';
			mask.setAttribute('aria-hidden', 'true');

			var ch = document.createElement('span');
			ch.className = 'tw-wordmark-char';
			ch.textContent = text[i] === ' ' ? '\u00A0' : text[i];

			mask.appendChild(ch);
			el.appendChild(mask);
			chars.push(ch);
		}

		if (prefersReducedMotion || !hasGSAP || !hasScrollTrigger) return;

		window.gsap.fromTo(
			chars,
			{ yPercent: 115, opacity: 0.2 },
			{
				yPercent: 0,
				opacity: 1,
				duration: 0.9,
				stagger: 0.045,
				ease: 'power4.out',
				scrollTrigger: {
					trigger: el,
					start: 'top 92%',
					once: true,
				},
			}
		);
	}

	/* =========================================================================
	   12. SEARCH MODAL (CTRL+K) & BACK TO TOP
	   ========================================================================= */
	function initUtilities() {
		var modal = document.querySelector('[data-tw-search-modal]');
		var openBtns = document.querySelectorAll('[data-tw-search-open]');
		var closeBtn = document.querySelector('[data-tw-search-close]');

		if (modal) {
			var openModal = function () {
				modal.classList.add('is-open');
				var input = modal.querySelector('input[type="search"]');
				if (input) setTimeout(function () { input.focus(); }, 60);
			};
			var closeModal = function () {
				modal.classList.remove('is-open');
			};

			openBtns.forEach(function (b) {
				b.addEventListener('click', openModal);
			});
			if (closeBtn) closeBtn.addEventListener('click', closeModal);
			modal.addEventListener('click', function (e) {
				if (e.target === modal) closeModal();
			});

			document.addEventListener('keydown', function (e) {
				if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
					e.preventDefault();
					if (modal.classList.contains('is-open')) closeModal();
					else openModal();
				} else if (e.key === 'Escape' && modal.classList.contains('is-open')) {
					closeModal();
				}
			});
		}

		var backTop = document.querySelector('[data-tw-back-top]');
		if (backTop) {
			window.addEventListener(
				'scroll',
				function () {
					backTop.classList.toggle('is-visible', (window.scrollY || 0) > 420);
				},
				{ passive: true }
			);
			backTop.addEventListener('click', function () {
				window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
			});
		}
	}

	/* =========================================================================
	   1B. NAVBAR GOOEY BLOOM (METABALL SPRING PILL + GOOEY DROPDOWN PANEL)
	   ========================================================================= */
	function initNavbarGooeyBloom() {
		var bar = document.querySelector('[data-tw-goo-bar]');
		var shell = document.querySelector('[data-tw-goo-shell]');
		if (!bar || !shell) return;

		var pill = shell.querySelector('[data-tw-goo-pill]');
		var core = shell.querySelector('[data-tw-goo-core]');
		var drop = shell.querySelector('[data-tw-goo-drop]');
		var triggers = Array.prototype.slice.call(shell.querySelectorAll('[data-tw-goo-index]'));
		var inks = Array.prototype.slice.call(shell.querySelectorAll('[data-tw-goo-ink]'));
		var panel = bar.querySelector('[data-tw-goo-panel]');
		var shape = bar.querySelector('[data-tw-goo-shape]');
		var bump = bar.querySelector('[data-tw-goo-bump]');
		var sections = {};

		bar.querySelectorAll('[data-tw-goo-section]').forEach(function (sec) {
			sections[sec.getAttribute('data-tw-goo-section')] = sec;
		});

		var EDGE_LEAD = 520;
		var EDGE_TRAIL = 170;
		var TAIL_PULL = 110;
		var PANEL_LEAD = 300;
		var PANEL_TRAIL = 140;
		var PANEL_PULL = 260;
		var BUMP_PULL = 150;
		var BUMP_RADIUS = 14;
		var BUMP_RISE = 6;
		var PANEL_GAP = 12;
		var PANEL_RADIUS = 26;

		var mkSpring = function () { return { x: 0, v: 0, t: 0 }; };
		var place = function (s, val) { s.x = val; s.v = 0; s.t = val; };
		var stepSpring = function (s, k, dt) {
			var f = k * (s.t - s.x) - 2 * Math.sqrt(k) * s.v;
			s.v += f * dt;
			s.x += s.v * dt;
		};
		var atRest = function (s) {
			return Math.abs(s.t - s.x) < 0.05 && Math.abs(s.v) < 0.05;
		};

		var m = {
			left: mkSpring(),
			right: mkSpring(),
			tail: mkSpring(),
			panelLeft: mkSpring(),
			panelRight: mkSpring(),
			panelHeight: mkSpring(),
			bump: mkSpring(),
			pillShown: false,
			panelShown: false,
			barBottom: 60,
			awake: false,
		};

		var openKey = null;
		var activeEl = null;
		var closeTimer = null;
		var inkBoxes = [];

		var measureInks = function () {
			var base = bar.getBoundingClientRect();
			inkBoxes = inks.map(function (el) {
				var r = el.getBoundingClientRect();
				return { el: el, left: r.left - base.left, width: r.width };
			});
		};

		var roundedRectPath = function (l, r, top, h) {
			var rad = Math.max(0, Math.min(PANEL_RADIUS, (r - l) / 2, h / 2));
			var b = top + h;
			return 'M' + (l + rad) + ',' + top + 'H' + (r - rad) + 'A' + rad + ',' + rad + ' 0 0 1 ' + r + ',' + (top + rad) + 'V' + (b - rad) + 'A' + rad + ',' + rad + ' 0 0 1 ' + (r - rad) + ',' + b + 'H' + (l + rad) + 'A' + rad + ',' + rad + ' 0 0 1 ' + l + ',' + (b - rad) + 'V' + (top + rad) + 'A' + rad + ',' + rad + ' 0 0 1 ' + (l + rad) + ',' + top + 'Z';
		};

		var draw = function () {
			var w = Math.max(0, m.right.x - m.left.x);
			if (pill) {
				pill.style.transform = 'translate3d(' + m.left.x + 'px, -50%, 0)';
				pill.style.width = w + 'px';
				pill.style.opacity = m.pillShown ? '1' : '0';
			}
			if (drop) {
				drop.style.transform = 'translate3d(' + m.tail.x + 'px, -50%, 0)';
				drop.style.opacity = m.pillShown ? '1' : '0';
			}

			// Clip-path dark ink inversion on nav labels where lime pill overlaps
			for (var i = 0; i < inkBoxes.length; i++) {
				var box = inkBoxes[i];
				if (!m.pillShown || box.width <= 0) {
					box.el.style.opacity = '0';
					continue;
				}
				var ovL = Math.max(box.left, m.left.x);
				var ovR = Math.min(box.left + box.width, m.right.x);
				if (ovR <= ovL) {
					box.el.style.opacity = '0';
				} else {
					var clipL = ((ovL - box.left) / box.width) * 100;
					var clipR = ((box.left + box.width - ovR) / box.width) * 100;
					box.el.style.clipPath = 'inset(0 ' + clipR.toFixed(2) + '% 0 ' + clipL.toFixed(2) + '%)';
					box.el.style.opacity = '1';
				}
			}

			// Gooey dropdown SVG path & bump circle
			if (shape && bump) {
				if (m.panelShown && m.panelHeight.x > 1) {
					var top = m.barBottom + PANEL_GAP;
					shape.setAttribute('d', roundedRectPath(m.panelLeft.x, m.panelRight.x, top, m.panelHeight.x));
					bump.setAttribute('cx', String(m.bump.x));
					bump.setAttribute('cy', String(top - BUMP_RISE));
					bump.setAttribute('r', String(BUMP_RADIUS));
				} else {
					shape.setAttribute('d', '');
					bump.setAttribute('r', '0');
				}
			}
		};

		var lastTime = 0;
		var tick = function (now) {
			if (!m.awake) return;
			var dt = lastTime ? Math.min(0.032, (now - lastTime) / 1000) : 0.016;
			lastTime = now;

			var heading = (m.left.t + m.right.t) - (m.left.x + m.right.x);
			stepSpring(m.left, heading > 1 ? EDGE_TRAIL : EDGE_LEAD, dt);
			stepSpring(m.right, heading < -1 ? EDGE_TRAIL : EDGE_LEAD, dt);
			m.tail.t = (m.left.x + m.right.x) / 2;
			stepSpring(m.tail, TAIL_PULL, dt);

			var pHead = (m.panelLeft.t + m.panelRight.t) - (m.panelLeft.x + m.panelRight.x);
			stepSpring(m.panelLeft, pHead > 1 ? PANEL_TRAIL : PANEL_LEAD, dt);
			stepSpring(m.panelRight, pHead < -1 ? PANEL_TRAIL : PANEL_LEAD, dt);
			stepSpring(m.panelHeight, PANEL_PULL, dt);
			stepSpring(m.bump, BUMP_PULL, dt);

			draw();

			var done = atRest(m.left) && atRest(m.right) && atRest(m.tail) &&
				atRest(m.panelLeft) && atRest(m.panelRight) && atRest(m.panelHeight) && atRest(m.bump);

			if (done) {
				m.awake = false;
				lastTime = 0;
			} else {
				window.requestAnimationFrame(tick);
			}
		};

		var wake = function () {
			if (prefersReducedMotion) {
				m.left.x = m.left.t; m.right.x = m.right.t;
				m.tail.x = (m.left.t + m.right.t) / 2;
				m.panelLeft.x = m.panelLeft.t; m.panelRight.x = m.panelRight.t;
				m.panelHeight.x = m.panelHeight.t; m.bump.x = m.bump.t;
				draw();
				return;
			}
			if (!m.awake) {
				m.awake = true;
				lastTime = 0;
				window.requestAnimationFrame(tick);
			}
		};

		var moveBlob = function (el) {
			measureInks();
			var base = bar.getBoundingClientRect();
			var box = el.getBoundingClientRect();
			var l = box.left - base.left;
			var r = l + box.width;
			activeEl = el;

			if (!m.pillShown) {
				place(m.left, l);
				place(m.right, r);
				place(m.tail, (l + r) / 2);
				m.pillShown = true;
				if (hasGSAP && !prefersReducedMotion && core) {
					window.gsap.fromTo(core, { scale: 0.72 }, { scale: 1, duration: 0.35, ease: 'back.out(1.8)' });
				}
			} else {
				m.left.t = l;
				m.right.t = r;
			}
			wake();
		};

		var hideBlob = function () {
			m.pillShown = false;
			activeEl = null;
			draw();
		};

		var openPanel = function (key, triggerEl) {
			var sec = sections[key];
			if (!sec || !panel) return;
			if (closeTimer) { clearTimeout(closeTimer); closeTimer = null; }

			var base = bar.getBoundingClientRect();
			var trigBox = triggerEl.getBoundingClientRect();
			var secW = sec.offsetWidth || 340;
			var secH = sec.offsetHeight || 220;
			var center = (trigBox.left - base.left) + trigBox.width / 2;
			var left = Math.max(0, Math.min(base.width - secW, center - secW / 2));

			m.barBottom = shell.offsetHeight;
			sec.style.left = left + 'px';
			sec.style.top = (m.barBottom + PANEL_GAP) + 'px';

			Object.keys(sections).forEach(function (k) {
				sections[k].classList.toggle('is-active', k === key);
			});
			triggers.forEach(function (t) {
				if (t.hasAttribute('data-tw-goo-trigger')) {
					t.setAttribute('aria-expanded', t.getAttribute('data-tw-goo-trigger') === key ? 'true' : 'false');
				}
			});

			if (!m.panelShown) {
				place(m.panelLeft, left);
				place(m.panelRight, left + secW);
				place(m.panelHeight, 0);
				place(m.bump, center);
				m.panelHeight.t = secH;
				m.panelShown = true;
			} else {
				m.panelLeft.t = left;
				m.panelRight.t = left + secW;
				m.panelHeight.t = secH;
				m.bump.t = center;
			}

			openKey = key;
			panel.classList.add('is-open');
			panel.setAttribute('aria-hidden', 'false');
			wake();
		};

		var closePanel = function (clearPill) {
			openKey = null;
			m.panelShown = false;
			m.panelHeight.t = 0;
			if (panel) {
				panel.classList.remove('is-open');
				panel.setAttribute('aria-hidden', 'true');
			}
			Object.keys(sections).forEach(function (k) {
				sections[k].classList.remove('is-active');
			});
			triggers.forEach(function (t) {
				if (t.hasAttribute('data-tw-goo-trigger')) {
					t.setAttribute('aria-expanded', 'false');
				}
			});
			if (clearPill) hideBlob();
			draw();
		};

		var scheduleClose = function () {
			if (closeTimer) clearTimeout(closeTimer);
			closeTimer = setTimeout(function () {
				closePanel(true);
			}, 170);
		};

		var cancelClose = function () {
			if (closeTimer) {
				clearTimeout(closeTimer);
				closeTimer = null;
			}
		};

		triggers.forEach(function (el) {
			var key = el.getAttribute('data-tw-goo-trigger');
			el.addEventListener('pointerenter', function () {
				cancelClose();
				moveBlob(el);
				if (key) openPanel(key, el);
				else closePanel(false);
			});
			el.addEventListener('focus', function () {
				cancelClose();
				moveBlob(el);
				if (key) openPanel(key, el);
			});
			if (key) {
				el.addEventListener('click', function () {
					if (openKey === key) closePanel(false);
					else openPanel(key, el);
				});
			}
		});

		shell.addEventListener('pointerenter', cancelClose);
		shell.addEventListener('pointerleave', function () {
			if (openKey) scheduleClose();
			else hideBlob();
		});
		if (panel) {
			panel.addEventListener('pointerenter', cancelClose);
			panel.addEventListener('pointerleave', scheduleClose);
		}

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && openKey) closePanel(true);
		});
		document.addEventListener('pointerdown', function (e) {
			if (openKey && !bar.contains(e.target)) closePanel(true);
		});

		// Smooth GPU cross-transition between Full Navbar and Compact Sticky Pill
		var stickyPill = document.querySelector('[data-tw-sticky-pill]');
		var stickyExpand = document.querySelector('[data-tw-sticky-expand]');
		var lastY = window.scrollY || 0;
		var isCompact = false;

		var setCompact = function (next) {
			if (next === isCompact) return;
			isCompact = next;

			if (isCompact && openKey) {
				closePanel(true);
			}

			if (stickyPill) {
				stickyPill.classList.toggle('is-visible', isCompact);
				stickyPill.setAttribute('aria-hidden', isCompact ? 'false' : 'true');
			}

			if (hasGSAP && !prefersReducedMotion) {
				if (isCompact) {
					window.gsap.to(bar, {
						y: -22,
						scale: 0.96,
						autoAlpha: 0,
						duration: 0.3,
						ease: 'power2.in',
						overwrite: 'auto',
						onComplete: function () {
							bar.style.pointerEvents = 'none';
						},
					});
					if (stickyPill) {
						window.gsap.fromTo(
							stickyPill,
							{ xPercent: -50, x: 0, y: -18, scale: 0.92, autoAlpha: 0 },
							{
								xPercent: -50,
								x: 0,
								y: 0,
								scale: 1,
								autoAlpha: 1,
								duration: 0.42,
								delay: 0.08,
								ease: 'power3.out',
								overwrite: 'auto',
							}
						);
					}
				} else {
					if (stickyPill) {
						window.gsap.to(stickyPill, {
							xPercent: -50,
							x: 0,
							y: -16,
							scale: 0.93,
							autoAlpha: 0,
							duration: 0.24,
							ease: 'power2.in',
							overwrite: 'auto',
						});
					}
					bar.style.pointerEvents = 'auto';
					window.gsap.fromTo(
						bar,
						{ y: -18, scale: 0.97, autoAlpha: 0 },
						{
							y: 0,
							scale: 1,
							autoAlpha: 1,
							duration: 0.4,
							delay: 0.06,
							ease: 'power3.out',
							overwrite: 'auto',
							onComplete: measureInks,
						}
					);
				}
			} else {
				bar.style.opacity = isCompact ? '0' : '1';
				bar.style.pointerEvents = isCompact ? 'none' : 'auto';
				if (stickyPill) {
					stickyPill.style.opacity = isCompact ? '1' : '0';
					stickyPill.style.transform = isCompact ? 'translate3d(-50%, 0, 0)' : 'translate3d(-50%, -18px, 0)';
				}
			}
		};

		if (stickyExpand) {
			stickyExpand.addEventListener('click', function () {
				setCompact(false);
			});
		}

		window.addEventListener('scroll', function () {
			var y = window.scrollY || 0;
			var delta = y - lastY;
			if (Math.abs(delta) < 6) return;
			lastY = y;

			if (y <= 100) {
				setCompact(false);
				return;
			}
			if (delta > 0 && y > 160 && !openKey) {
				setCompact(true);
			} else if (delta < -14) {
				setCompact(false);
			}
		}, { passive: true });

		// Mobile Overlay & Accordion Submenus
		var mobileOpen = document.querySelector('[data-tw-mobile-open]');
		var mobileClose = document.querySelector('[data-tw-mobile-close]');
		var mobileOverlay = document.querySelector('[data-tw-mobile-overlay]');

		if (mobileOpen && mobileOverlay) {
			var openMobile = function () {
				mobileOverlay.classList.add('is-open');
				mobileOpen.setAttribute('aria-expanded', 'true');
				document.body.style.overflow = 'hidden';
				if (hasGSAP && !prefersReducedMotion) {
					window.gsap.fromTo(
						mobileOverlay.querySelectorAll('.tw-mobile-goo-item'),
						{ y: 20, opacity: 0 },
						{ y: 0, opacity: 1, duration: 0.42, stagger: 0.04, delay: 0.08, ease: 'power3.out' }
					);
				}
			};
			var closeMobile = function () {
				mobileOverlay.classList.remove('is-open');
				mobileOpen.setAttribute('aria-expanded', 'false');
				document.body.style.overflow = '';
			};

			mobileOpen.addEventListener('click', openMobile);
			if (mobileClose) mobileClose.addEventListener('click', closeMobile);
			mobileOverlay.querySelectorAll('a').forEach(function (a) {
				a.addEventListener('click', closeMobile);
			});
			mobileOverlay.querySelectorAll('[data-tw-mobile-acc]').forEach(function (btn) {
				btn.addEventListener('click', function () {
					var isOpen = btn.getAttribute('aria-expanded') === 'true';
					btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
					var p = btn.nextElementSibling;
					if (p) p.classList.toggle('is-open', !isOpen);
				});
			});
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && mobileOverlay.classList.contains('is-open')) closeMobile();
			});
		}

		window.addEventListener('resize', function () {
			measureInks();
			if (openKey) closePanel(true);
		});
		measureInks();
	}

	/* =========================================================================
	   13. TEAM SCATTER FOCUS + 3D FLIP CARD (HOVER/TAP FLIP + BLUR SIBLINGS)
	   ========================================================================= */
	function initTeamScatterFocus() {
		var canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches && !prefersReducedMotion;

		// Helper: initialize Tween UI 3D Flip Card state & animator on any card
		var setupFlipCard = function (card) {
			var inner = card.querySelector('[data-tw-flip-inner]');
			var front = card.querySelector('[data-tw-flip-front]');
			var back = card.querySelector('[data-tw-flip-back]');
			if (!inner || !front || !back) return function () {};

			var items = Array.prototype.slice.call(back.querySelectorAll('[data-tw-flip-item]'));

			if (hasGSAP) {
				window.gsap.set(inner, { transformStyle: 'preserve-3d' });
				window.gsap.set([front, back], { backfaceVisibility: 'hidden' });
				window.gsap.set(front, { rotateY: 0 });
				window.gsap.set(back, { rotateY: 180 });
				window.gsap.set(items, { opacity: 0, x: -20 });
			}

			return function setFlipped(flipped) {
				card.setAttribute('data-flipped', flipped ? 'true' : 'false');
				if (!hasGSAP) {
					front.style.transform = flipped ? 'rotateY(180deg)' : 'rotateY(0deg)';
					back.style.transform = flipped ? 'rotateY(0deg)' : 'rotateY(180deg)';
					return;
				}
				if (prefersReducedMotion) {
					window.gsap.set(front, { rotateY: flipped ? 180 : 0 });
					window.gsap.set(back, { rotateY: flipped ? 0 : 180 });
					window.gsap.set(items, flipped ? { opacity: 1, x: 0 } : { opacity: 0, x: -20 });
					return;
				}

				window.gsap.to(front, {
					rotateY: flipped ? 180 : 0,
					duration: 0.62,
					ease: 'power2.out',
					overwrite: 'auto',
				});
				window.gsap.to(back, {
					rotateY: flipped ? 0 : 180,
					duration: 0.62,
					ease: 'power2.out',
					overwrite: 'auto',
				});

				if (!items.length) return;
				if (flipped) {
					window.gsap.fromTo(
						items,
						{ opacity: 0, x: -22 },
						{
							opacity: 1,
							x: 0,
							duration: 0.42,
							stagger: 0.065,
							delay: 0.16,
							ease: 'power2.out',
							overwrite: 'auto',
						}
					);
				} else {
					window.gsap.to(items, {
						opacity: 0,
						x: -14,
						duration: 0.18,
						stagger: 0.025,
						ease: 'power2.in',
						overwrite: 'auto',
					});
				}
			};
		};

		// 1. Desktop Scatter Focus Stages (Scatter Reveal + Blur Siblings + 3D Flip)
		var stages = document.querySelectorAll('[data-tw-team-scatter]');
		var REVEAL_OFFSET = 80;
		var DIR_FROM = {
			left: { x: -REVEAL_OFFSET, y: 0 },
			right: { x: REVEAL_OFFSET, y: 0 },
			up: { x: 0, y: -REVEAL_OFFSET },
			down: { x: 0, y: REVEAL_OFFSET },
		};

		stages.forEach(function (root) {
			var slots = Array.prototype.slice.call(root.querySelectorAll('[data-tw-scatter-slot]'));
			var cards = Array.prototype.slice.call(root.querySelectorAll('[data-tw-scatter-card]'));
			if (!slots.length || !cards.length) return;

			var flippers = cards.map(setupFlipCard);

			if (hasGSAP && !prefersReducedMotion) {
				slots.forEach(function (slot, idx) {
					var dir = slot.getAttribute('data-direction') || 'up';
					var from = DIR_FROM[dir] || DIR_FROM.up;
					var vars = {
						x: 0,
						y: 0,
						opacity: 1,
						duration: 0.9,
						ease: 'power3.out',
						delay: 0.09 * (idx + 1),
					};
					if (hasScrollTrigger) {
						vars.scrollTrigger = {
							trigger: root,
							start: 'top 86%',
							once: true,
						};
					}
					window.gsap.fromTo(slot, { x: from.x, y: from.y, opacity: 0 }, vars);
				});
			}

			var focusAndFlip = function (activeIdx) {
				var activeSlot = slots[activeIdx];
				if (activeSlot && hasGSAP) window.gsap.set(activeSlot, { zIndex: 25 });

				flippers.forEach(function (fn, idx) {
					fn(idx === activeIdx);
				});

				if (canHover && hasGSAP) {
					cards.forEach(function (card, idx) {
						window.gsap.to(card, {
							scale: idx === activeIdx ? 1.04 : 0.95,
							filter: idx === activeIdx ? 'blur(0px)' : 'blur(3.5px)',
							opacity: idx === activeIdx ? 1 : 0.72,
							duration: 0.65,
							ease: 'power2.out',
							overwrite: 'auto',
						});
					});
				}
			};

			var resetStage = function () {
				slots.forEach(function (slot) {
					if (hasGSAP) window.gsap.set(slot, { clearProps: 'zIndex' });
				});
				flippers.forEach(function (fn) { fn(false); });
				if (canHover && hasGSAP) {
					window.gsap.to(cards, {
						scale: 1,
						filter: 'blur(0px)',
						opacity: 1,
						duration: 0.5,
						ease: 'power2.out',
						overwrite: 'auto',
					});
				}
			};

			slots.forEach(function (slot, idx) {
				var card = cards[idx];
				if (canHover) {
					slot.addEventListener('mouseenter', function () { focusAndFlip(idx); });
					slot.addEventListener('mouseleave', resetStage);
					if (card) {
						card.addEventListener('focus', function () { focusAndFlip(idx); });
						card.addEventListener('blur', function (e) {
							if (!card.contains(e.relatedTarget)) resetStage();
						});
					}
				} else if (card) {
					card.addEventListener('click', function (e) {
						if (e.target.closest('a')) return;
						var isFlipped = card.getAttribute('data-flipped') === 'true';
						if (isFlipped) resetStage();
						else focusAndFlip(idx);
					});
				}
			});
		});

		// 2. Mobile / Tablet Stacked Flip Cards (Tap to Flip)
		document.querySelectorAll('.tw-scatter-stacked [data-tw-flip-card]').forEach(function (card) {
			var setFlipped = setupFlipCard(card);
			card.addEventListener('click', function (e) {
				if (e.target.closest('a')) return;
				var next = card.getAttribute('data-flipped') !== 'true';
				setFlipped(next);
			});
		});
	}

	/* =========================================================================
	   14. TWEEN UI: SHUTTER SLIDER (6-SLAT GSAP VERTICAL SHUTTER WIPE)
	   ========================================================================= */
	function initShutterSlider() {
		var slider = document.querySelector('[data-tw-shutter-slider]');
		if (!slider) return;

		var slides = Array.prototype.slice.call(slider.querySelectorAll('[data-tw-shutter-slide]'));
		var slatsWrap = slider.querySelector('[data-tw-shutter-slats]');
		var prevBtn = slider.querySelector('[data-tw-shutter-prev]');
		var nextBtn = slider.querySelector('[data-tw-shutter-next]');
		var dots = Array.prototype.slice.call(slider.querySelectorAll('[data-tw-shutter-dot]'));
		var counterEl = slider.querySelector('[data-tw-shutter-current]');
		var autoplayMs = parseInt(slider.getAttribute('data-autoplay') || '6000', 10);

		if (slides.length < 2) return;

		var SLATS = 6;
		var current = 0;
		var busy = false;
		var paused = false;
		var timer = null;
		var progressTween = null;

		var pad2 = function (n) { return (n < 9 ? '0' : '') + (n + 1); };

		var syncProgress = function () {
			if (progressTween) { progressTween.kill(); progressTween = null; }
			if (timer) { clearTimeout(timer); timer = null; }

			dots.forEach(function (dot, i) {
				var fill = dot.querySelector('[data-tw-shutter-progress]');
				var isAct = i === current;
				dot.classList.toggle('is-active', isAct);
				dot.setAttribute('aria-selected', isAct ? 'true' : 'false');
				if (fill) {
					fill.style.transform = i < current ? 'scaleX(1)' : 'scaleX(0)';
				}
			});

			if (autoplayMs <= 0 || paused || document.hidden) return;

			var activeFill = dots[current] ? dots[current].querySelector('[data-tw-shutter-progress]') : null;
			if (hasGSAP && !prefersReducedMotion && activeFill) {
				progressTween = window.gsap.fromTo(
					activeFill,
					{ scaleX: 0 },
					{
						scaleX: 1,
						duration: autoplayMs / 1000,
						ease: 'none',
						onComplete: function () {
							goTo((current + 1) % slides.length, 1);
						},
					}
				);
			} else {
				timer = setTimeout(function () {
					goTo((current + 1) % slides.length, 1);
				}, autoplayMs);
			}
		};

		var goTo = function (nextIdx, dir) {
			if (busy || nextIdx === current) return;
			busy = true;
			if (progressTween) { progressTween.kill(); progressTween = null; }
			if (timer) { clearTimeout(timer); timer = null; }

			var incoming = slides[nextIdx];
			var outgoing = slides[current];
			var imgUrl = incoming.getAttribute('data-image') || '';

			if (counterEl) counterEl.textContent = pad2(nextIdx);

			if (!hasGSAP || prefersReducedMotion || !slatsWrap || !imgUrl) {
				outgoing.classList.remove('is-active');
				outgoing.setAttribute('aria-hidden', 'true');
				incoming.classList.add('is-active');
				incoming.setAttribute('aria-hidden', 'false');
				current = nextIdx;
				busy = false;
				syncProgress();
				return;
			}

			// Build 6 vertical shutter slats showing slices of the incoming banner
			slatsWrap.innerHTML = '';
			var slatEls = [];
			for (var i = 0; i < SLATS; i++) {
				var slat = document.createElement('div');
				slat.className = 'tw-shutter-slat';
				var inner = document.createElement('div');
				inner.className = 'tw-shutter-slat-img';
				inner.style.width = (SLATS * 100) + '%';
				inner.style.left = (-i * 100) + '%';
				inner.style.backgroundImage = 'url("' + imgUrl.replace(/"/g, '\\"') + '")';
				slat.appendChild(inner);
				slatsWrap.appendChild(slat);
				slatEls.push(slat);
			}

			var tl = window.gsap.timeline({
				onComplete: function () {
					outgoing.classList.remove('is-active');
					outgoing.setAttribute('aria-hidden', 'true');
					incoming.classList.add('is-active');
					incoming.setAttribute('aria-hidden', 'false');
					slatsWrap.innerHTML = '';
					current = nextIdx;
					busy = false;
					syncProgress();
				},
			});

			slatEls.forEach(function (slat, idx) {
				var fromTop = (idx % 2 === 0) ? (dir >= 0) : (dir < 0);
				var startClip = fromTop ? 'inset(0% 0% 100% 0%)' : 'inset(100% 0% 0% 0%)';
				tl.fromTo(
					slat,
					{ clipPath: startClip },
					{
						clipPath: 'inset(0% 0% 0% 0%)',
						duration: 0.78,
						ease: 'power4.out',
					},
					idx * 0.045
				);
			});
		};

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				goTo((current - 1 + slides.length) % slides.length, -1);
			});
		}
		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				goTo((current + 1) % slides.length, 1);
			});
		}
		dots.forEach(function (dot, i) {
			dot.addEventListener('click', function () {
				goTo(i, i > current ? 1 : -1);
			});
		});

		slider.addEventListener('mouseenter', function () {
			paused = true;
			if (progressTween) progressTween.pause();
			if (timer) { clearTimeout(timer); timer = null; }
		});
		slider.addEventListener('mouseleave', function () {
			paused = false;
			if (progressTween) progressTween.resume();
			else syncProgress();
		});

		// Touch swipe support
		var touchStartX = 0;
		slider.addEventListener('touchstart', function (e) {
			touchStartX = e.changedTouches[0].clientX;
		}, { passive: true });
		slider.addEventListener('touchend', function (e) {
			var dx = e.changedTouches[0].clientX - touchStartX;
			if (Math.abs(dx) > 45) {
				if (dx < 0) goTo((current + 1) % slides.length, 1);
				else goTo((current - 1 + slides.length) % slides.length, -1);
			}
		}, { passive: true });

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				if (progressTween) progressTween.pause();
			} else if (!paused) {
				if (progressTween) progressTween.resume();
				else syncProgress();
			}
		});

		syncProgress();
	}

	/* =========================================================================
	   15. TWEEN UI: LOADER LINE FOLD (PRELOADER WITH CENTER CUTOUT FOLD)
	   ========================================================================= */
	function initLoaderLineFold() {
		var el = document.querySelector('[data-tw-loader-fold]');
		if (!el) return;
		if (el.getAttribute('data-tw-llf-skip') === '1' || prefersReducedMotion) {
			el.remove();
			return;
		}

		var panel = el.querySelector('[data-tw-llf-panel]');
		var wordEl = el.querySelector('[data-tw-llf-word]');
		var lineEl = el.querySelector('[data-tw-llf-line]');
		var trackEl = el.querySelector('[data-tw-llf-track]');
		var fillEl = el.querySelector('[data-tw-llf-fill]');
		var countEl = el.querySelector('[data-tw-llf-count]');
		var metaEl = el.querySelector('[data-tw-llf-meta]');
		var clockEl = el.querySelector('[data-tw-llf-clock]');
		var freq = el.getAttribute('data-frequency') || 'session';

		if (clockEl) {
			try {
				var fmt = new Intl.DateTimeFormat('en-GB', {
					timeZone: 'Asia/Jakarta',
					hour: '2-digit',
					minute: '2-digit',
					hourCycle: 'h23',
				});
				clockEl.textContent = fmt.format(new Date());
			} catch (e) {}
		}

		if (!hasGSAP || !panel || !wordEl || !lineEl || !fillEl) {
			el.remove();
			return;
		}

		// Lock body scroll while preloader runs
		document.documentElement.style.overflow = 'hidden';

		// Split wordmark into masked character spans
		var rawText = (wordEl.textContent || 'PUSTIKOM').trim();
		wordEl.innerHTML = '';
		var chars = [];
		for (var i = 0; i < rawText.length; i++) {
			var mask = document.createElement('span');
			mask.className = 'tw-llf-char-mask';
			var ch = document.createElement('span');
			ch.className = 'tw-llf-char';
			ch.textContent = rawText[i] === ' ' ? '\u00A0' : rawText[i];
			mask.appendChild(ch);
			wordEl.appendChild(mask);
			chars.push(ch);
		}
		wordEl.style.opacity = '1';

		var progress = { value: 0 };
		var renderProgress = function () {
			var pct = Math.min(100, Math.max(0, progress.value));
			fillEl.style.transform = 'scaleX(' + (pct / 100) + ')';
			if (countEl) {
				var lineW = lineEl.offsetWidth || window.innerWidth;
				var tipX = Math.max(countEl.offsetWidth || 36, (pct / 100) * lineW);
				countEl.style.left = tipX + 'px';
				countEl.textContent = String(Math.round(pct)).padStart(3, '0') + '%';
			}
		};

		// Intro: letters climb out of masks + meta/counter fade in
		window.gsap.fromTo(
			chars,
			{ yPercent: 112 },
			{ yPercent: 0, duration: 0.85, stagger: 0.04, ease: 'power4.out' }
		);
		if (metaEl) {
			window.gsap.to(metaEl, { opacity: 1, duration: 0.5, delay: 0.15, ease: 'power2.out' });
		}
		if (countEl) {
			window.gsap.to(countEl, { opacity: 1, duration: 0.4, delay: 0.15, ease: 'power2.out' });
		}

		var exitAnim = function () {
			var lineRect = lineEl.getBoundingClientRect();
			var toMiddle = (window.innerHeight / 2) - (lineRect.top + lineRect.height / 2);
			var hole = { w: 0, h: 0 };

			var applyCutout = function () {
				var l = (50 - hole.w * 50).toFixed(3) + '%';
				var r = (50 + hole.w * 50).toFixed(3) + '%';
				var t = (50 - hole.h * 50).toFixed(3) + '%';
				var b = (50 + hole.h * 50).toFixed(3) + '%';
				panel.style.clipPath =
					'polygon(evenodd, 0% 0%, 100% 0%, 100% 100%, 0% 100%, 0% 0%, ' +
					l + ' ' + t + ', ' + r + ' ' + t + ', ' + r + ' ' + b + ', ' + l + ' ' + b + ', ' + l + ' ' + t + ')';
			};

			var tl = window.gsap.timeline({
				onComplete: function () {
					document.documentElement.style.overflow = '';
					if (freq === 'session') {
						try { sessionStorage.setItem('pktw-llf-seen', '1'); } catch (e) {}
					}
					el.remove();
				},
			});

			tl.to(chars, { yPercent: -115, duration: 0.6, stagger: 0.032, ease: 'power3.inOut' }, 0)
				.to([metaEl, countEl], { opacity: 0, y: 10, duration: 0.35, ease: 'power2.in' }, 0)
				.to(trackEl, { opacity: 0, duration: 0.35 }, 0.08)
				.to(lineEl, { y: toMiddle, duration: 0.72, ease: 'power3.inOut' }, 0.12)
				.to(fillEl, { scaleX: 0, transformOrigin: '50% 50%', duration: 0.48, ease: 'power3.inOut' }, 0.82)
				.add('open', 1.05)
				.to(hole, { w: 1, duration: 0.95, ease: 'power3.inOut', onUpdate: applyCutout }, 'open')
				.to(hole, { h: 1, duration: 0.95, ease: 'power3.inOut', onUpdate: applyCutout }, 'open+=0.08');
		};

		// Count smoothly to 90%, then finish to 100% once fonts/window are ready
		var counting = window.gsap.to(progress, {
			value: 90,
			duration: 1.15,
			ease: 'power2.out',
			onUpdate: renderProgress,
		});

		var readyPromise = new Promise(function (resolve) {
			if (document.readyState === 'complete') resolve();
			else window.addEventListener('load', resolve, { once: true });
			setTimeout(resolve, 2500);
		});

		Promise.all([readyPromise, counting.then()]).then(function () {
			window.gsap.to(progress, {
				value: 100,
				duration: 0.38,
				ease: 'power2.out',
				onUpdate: renderProgress,
				onComplete: exitAnim,
			});
		});
	}

	/* Boot all Tween UI modules */
	document.addEventListener('DOMContentLoaded', function () {
		initLoaderLineFold();
		initNavbarPillGlide();
		initNavbarGooeyBloom();
		initThemeToggleReveal();
		initMorphingText();
		initTweenButtons();
		initNumberCounters();
		initIntegrationHub();
		initSlidingTabs();
		initCardSpotlightGrid();
		initFaqAccordion();
		initCtaStarfall();
		initFooterWordmarkRise();
		initTeamScatterFocus();
		initShutterSlider();
		initUtilities();
	});
})();
