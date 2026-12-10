/*!
 * cb-titch2026 v1.0.0 (https://github.com/ChillibyteUK/cb-titch2026)
 * Copyright 2026 Chillibyte - DS
 * Licensed under GPL-3.0
 */
(function () {
	'use strict';

	/**
	 * Mobile nav toggle. Wires any button with aria-controls pointing at a
	 * .navbar-collapse to show/hide it and keep aria-expanded in sync — this is
	 * the entire replacement for Bootstrap's Collapse component for this use case.
	 */
	function initNavToggle() {
	  document.querySelectorAll('.navbar-toggler[aria-controls]').forEach(toggler => {
	    const target = document.getElementById(toggler.getAttribute('aria-controls'));
	    if (!target) return;
	    toggler.addEventListener('click', () => {
	      const isOpen = target.classList.toggle('is-open');
	      toggler.setAttribute('aria-expanded', String(isOpen));
	    });

	    // Close after choosing a link — expected mobile nav behaviour.
	    target.querySelectorAll('a').forEach(link => {
	      link.addEventListener('click', () => {
	        target.classList.remove('is-open');
	        toggler.setAttribute('aria-expanded', 'false');
	      });
	    });
	  });
	}

	/**
	 * Click-to-open nav dropdowns. Each .dropdown-toggle shows/hides the panel
	 * named by its aria-controls and keeps aria-expanded in sync. Clicking
	 * elsewhere, tabbing out of the open dropdown, or pressing Escape closes it.
	 * On desktop the panel's arrow is pointed at the toggle (--notch-x), and
	 * coloured to match the zone it lands over (--notch-colour).
	 */
	function initNavDropdowns() {
	  const toggles = Array.from(document.querySelectorAll('.dropdown-toggle[aria-controls]'));
	  function panelFor(toggle) {
	    return document.getElementById(toggle.getAttribute('aria-controls'));
	  }
	  function close(toggle) {
	    const menu = panelFor(toggle);
	    if (!menu) return;
	    menu.classList.remove('is-open');
	    toggle.setAttribute('aria-expanded', 'false');
	  }
	  function closeAllExcept(except) {
	    toggles.forEach(toggle => {
	      if (toggle !== except) close(toggle);
	    });
	  }
	  function positionNotch(toggle, menu) {
	    const menuBox = menu.getBoundingClientRect();
	    const toggleBox = toggle.getBoundingClientRect();
	    const x = toggleBox.left + toggleBox.width / 2 - menuBox.left;
	    menu.style.setProperty('--notch-x', `${x}px`);
	    const feature = menu.querySelector('.mega__feature');
	    const overFeature = feature && x < feature.getBoundingClientRect().width;
	    menu.style.setProperty('--notch-colour', overFeature ? 'var(--col-navy)' : 'var(--col-white)');
	  }
	  toggles.forEach(toggle => {
	    const menu = panelFor(toggle);
	    if (!menu) return;
	    toggle.addEventListener('click', event => {
	      event.stopPropagation();
	      const isOpen = menu.classList.toggle('is-open');
	      toggle.setAttribute('aria-expanded', String(isOpen));
	      closeAllExcept(toggle);
	      if (isOpen) positionNotch(toggle, menu);
	    });
	  });
	  document.addEventListener('click', event => {
	    if (event.target.closest('.dropdown-menu')) return;
	    closeAllExcept();
	  });

	  // Tabbing out of an open dropdown closes it.
	  document.addEventListener('focusin', event => {
	    if (event.target.closest('.dropdown')) return;
	    closeAllExcept();
	  });
	  document.addEventListener('keydown', event => {
	    if (event.key !== 'Escape') return;
	    const openToggle = toggles.find(toggle => toggle.getAttribute('aria-expanded') === 'true');
	    closeAllExcept();
	    if (openToggle) openToggle.focus();
	  });
	  window.addEventListener('resize', () => {
	    toggles.forEach(toggle => {
	      const menu = panelFor(toggle);
	      if (menu && menu.classList.contains('is-open')) positionNotch(toggle, menu);
	    });
	  });
	}

	/**
	 * Native <dialog> wiring — replaces Bootstrap's Modal component entirely.
	 * showModal()/close() do the heavy lifting (focus trap, Escape-to-close,
	 * ::backdrop); this just connects trigger/close buttons to a target dialog.
	 *
	 * Markup:
	 *   <button data-dialog-target="my-dialog">Open</button>
	 *   <dialog id="my-dialog">
	 *     <button data-dialog-close>Close</button>
	 *     ...
	 *   </dialog>
	 *
	 * A dialog containing <iframe data-src="..."> (click-to-play video embeds)
	 * only loads the iframe when the dialog opens — nothing is fetched or
	 * tracked until asked for — and unloads it again on close, so background
	 * playback stops the moment the modal closes.
	 */
	function initDialogs() {
	  document.querySelectorAll('[data-dialog-target]').forEach(trigger => {
	    const dialog = document.getElementById(trigger.getAttribute('data-dialog-target'));
	    if (!(dialog instanceof HTMLDialogElement)) return;
	    trigger.addEventListener('click', () => {
	      dialog.querySelectorAll('iframe[data-src]').forEach(frame => {
	        if (!frame.getAttribute('src')) frame.setAttribute('src', frame.getAttribute('data-src'));
	      });
	      dialog.showModal();
	    });
	    dialog.querySelectorAll('[data-dialog-close]').forEach(closeBtn => {
	      closeBtn.addEventListener('click', () => dialog.close());
	    });

	    // Click on the backdrop (the dialog element itself, outside its content) closes it.
	    dialog.addEventListener('click', event => {
	      if (event.target === dialog) dialog.close();
	    });

	    // Unload lazy iframes on close — removes the video from the page so
	    // playback (and tracking) stops, ready to load fresh next open.
	    dialog.addEventListener('close', () => {
	      dialog.querySelectorAll('iframe[data-src]').forEach(frame => {
	        frame.removeAttribute('src');
	      });
	    });
	  });
	}

	/**
	 * Smooth scroll via Lenis, synced with GSAP ScrollTrigger through a single
	 * gsap-ticker-driven loop — this sync is the whole point: Lenis on its own
	 * rAF loop leaves ScrollTrigger reading native scroll positions that no
	 * longer match what's on screen, desyncing every scroll-driven trigger on
	 * the page. Self-guarding: no-ops if the Lenis global isn't present;
	 * reduced-motion visitors get native scrolling instead of a hijacked one.
	 */
	function initLenis() {
	  if (typeof window.Lenis === 'undefined') return;
	  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	  const lenis = new window.Lenis({
	    lerp: 0.1
	  });
	  if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
	    try {
	      window.gsap.registerPlugin(window.ScrollTrigger);
	      lenis.on('scroll', window.ScrollTrigger.update);
	      window.gsap.ticker.add(time => {
	        lenis.raf(time * 1000);
	      });
	      window.gsap.ticker.lagSmoothing(0);
	      return;
	    } catch (error) {
	      // Fall through to a standalone rAF loop below.
	    }
	  }
	  function raf(time) {
	    lenis.raf(time);
	    requestAnimationFrame(raf);
	  }
	  requestAnimationFrame(raf);
	}

	/**
	 * Hero: typewriter H1 (runs once) and the endless TC pattern shimmer.
	 * Both are skipped for prefers-reduced-motion; the H1 is then just static text.
	 *
	 * When the heading finishes, the intro and button fade up in turn.
	 *
	 * The typewriter keeps the full heading in the layout the whole time — typed
	 * characters sit in one span, the not-yet-typed remainder in a hidden one —
	 * so lines never re-wrap or shift as it types.
	 */
	function initHero() {
	  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	  document.querySelectorAll('.hero').forEach(hero => {
	    const title = hero.querySelector('[data-typewriter]');
	    const textEl = title && title.querySelector('.hero__title-text');
	    if (textEl && !reduced) {
	      const text = textEl.textContent;
	      // Screen readers get the whole heading at once, not letter by letter.
	      title.setAttribute('aria-label', text);
	      textEl.setAttribute('aria-hidden', 'true');

	      // The intro and button wait (see hero.css) until the heading is typed.
	      hero.classList.add('is-typing');
	      const typed = document.createElement('span');
	      const rest = document.createElement('span');
	      rest.style.visibility = 'hidden';
	      rest.textContent = text;
	      textEl.textContent = '';
	      textEl.append(typed, rest);
	      let i = 0;
	      const tick = () => {
	        i += 1;
	        typed.textContent = text.slice(0, i);
	        rest.textContent = text.slice(i);
	        if (i < text.length) {
	          window.setTimeout(tick, 55);
	        } else {
	          hero.classList.remove('is-typing');
	        }
	      };
	      window.setTimeout(tick, 400);
	    }
	    Array.from(hero.querySelectorAll('.hero__row'));
	    const tiles = Array.from(hero.querySelectorAll('.hero__tile'));
	    if (tiles.length && !reduced) {
	      // A tile flashes on quickly (see hero.css) and fades out slowly.
	      const flash = (tile, hold) => {
	        tile.classList.add('is-lit');
	        window.setTimeout(() => tile.classList.remove('is-lit'), hold);
	      };

	      // Sparkles: a few tiles catch the light at random, all the time.
	      window.setInterval(() => {
	        if (document.hidden) return;
	        for (let n = 0; n < 2; n++) {
	          flash(tiles[Math.floor(Math.random() * tiles.length)], 150 + Math.random() * 250);
	        }
	      }, 220);
	    }
	  });
	}

	/**
	 * CB Tabs. Markup comes from blocks/tabs/render.php: a tab button followed by
	 * its panel, repeated. Desktop (992px+) is the WAI-ARIA tabs pattern (click,
	 * arrow keys, Home/End); narrow screens are an accordion (each button is a
	 * disclosure, one panel open at a time, all can be closed). The roles switch
	 * with the breakpoint, and the first item starts open in both.
	 */
	function initTabs() {
	  const desktop = window.matchMedia('(min-width: 992px)');
	  document.querySelectorAll('.tabs').forEach(root => {
	    const tabs = Array.from(root.querySelectorAll('.tabs__tab'));
	    const panels = tabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')));
	    const list = root.querySelector('.tabs__list');
	    let current = 0; // the selected tab on desktop, the open item on narrow screens
	    let open = 0; // narrow screens: index of the open item, or -1

	    const render = () => {
	      const isTabs = desktop.matches;
	      if (list) {
	        if (isTabs) list.setAttribute('role', 'tablist');else list.removeAttribute('role');
	      }
	      tabs.forEach((tab, i) => {
	        const active = isTabs ? i === current : i === open;
	        if (isTabs) {
	          tab.setAttribute('role', 'tab');
	          tab.setAttribute('aria-selected', active ? 'true' : 'false');
	          tab.removeAttribute('aria-expanded');
	          tab.tabIndex = active ? 0 : -1;
	        } else {
	          tab.removeAttribute('role');
	          tab.removeAttribute('aria-selected');
	          tab.setAttribute('aria-expanded', active ? 'true' : 'false');
	          tab.tabIndex = 0;
	        }
	        const panel = panels[i];
	        if (!panel) return;
	        panel.hidden = !active;
	        if (isTabs) {
	          panel.setAttribute('role', 'tabpanel');
	          panel.tabIndex = 0;
	        } else {
	          panel.setAttribute('role', 'region');
	          panel.removeAttribute('tabindex');
	        }
	      });
	    };
	    tabs.forEach((tab, i) => {
	      tab.addEventListener('click', () => {
	        if (desktop.matches) {
	          current = i;
	        } else {
	          open = open === i ? -1 : i;
	          current = i;
	        }
	        render();
	      });
	      tab.addEventListener('keydown', event => {
	        if (!desktop.matches) return; // plain buttons: Tab, Enter and Space are enough
	        const last = tabs.length - 1;
	        let next = null;
	        if (event.key === 'ArrowRight' || event.key === 'ArrowDown') next = i === last ? 0 : i + 1;
	        if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') next = i === 0 ? last : i - 1;
	        if (event.key === 'Home') next = 0;
	        if (event.key === 'End') next = last;
	        if (next !== null) {
	          event.preventDefault();
	          current = next;
	          render();
	          tabs[next].focus();
	        }
	      });
	    });
	    desktop.addEventListener('change', () => {
	      open = current;
	      render();
	    });
	    render();
	  });
	}

	/**
	 * CB Case Studies. The cards sit in a scroll-snap track (see
	 * src/blocks/case-studies.css). This adds the dots under it whenever the
	 * track actually scrolls (more than three cards on desktop, or any number on
	 * narrow screens) and keeps them in step with the scroll position. Without
	 * JS the track still swipes and tabbing through the links scrolls it.
	 */
	function initCaseStudies() {
	  document.querySelectorAll('.case-studies').forEach(root => {
	    const track = root.querySelector('.case-studies__track');
	    const cards = track ? Array.from(track.children) : [];
	    if (cards.length < 2) return;
	    const dots = document.createElement('div');
	    dots.className = 'case-studies__dots';
	    dots.setAttribute('role', 'group');
	    dots.setAttribute('aria-label', 'Case study slides');
	    track.after(dots);
	    let stops = 0;
	    let step = 1;
	    const build = () => {
	      step = cards[1].offsetLeft - cards[0].offsetLeft;
	      const max = track.scrollWidth - track.clientWidth;
	      const count = max > 2 ? Math.round(max / step) + 1 : 0;
	      if (count === stops) return;
	      stops = count;
	      dots.hidden = stops < 2;
	      dots.replaceChildren();
	      for (let i = 0; i < stops; i++) {
	        const dot = document.createElement('button');
	        dot.type = 'button';
	        dot.setAttribute('aria-label', `Show slide ${i + 1} of ${stops}`);
	        dot.addEventListener('click', () => {
	          track.scrollTo({
	            left: i * step,
	            behavior: 'smooth'
	          });
	        });
	        dots.append(dot);
	      }
	      mark();
	    };
	    const mark = () => {
	      const at = Math.min(stops - 1, Math.round(track.scrollLeft / step));
	      Array.from(dots.children).forEach((dot, i) => {
	        if (i === at) dot.setAttribute('aria-current', 'true');else dot.removeAttribute('aria-current');
	      });
	    };
	    track.addEventListener('scroll', mark, {
	      passive: true
	    });
	    new ResizeObserver(build).observe(track);
	    build();
	  });
	}

	/**
	 * CB Spotlight. A copy of the list sits over the base list and is masked to a
	 * circle that follows the cursor (--x / --y, read by src/blocks/spotlight.css).
	 * The list itself scrolls with CSS alone. Without JS the base list still shows.
	 */
	function initSpotlight() {
	  document.querySelectorAll('.spotlight__panel').forEach(panel => {
	    const move = event => {
	      const rect = panel.getBoundingClientRect();
	      panel.style.setProperty('--x', `${(event.clientX - rect.left).toFixed(1)}px`);
	      panel.style.setProperty('--y', `${(event.clientY - rect.top).toFixed(1)}px`);
	    };
	    panel.addEventListener('mousemove', move);
	    panel.addEventListener('mouseenter', move);
	  });
	}

	/**
	 * Pause/play button for the logo marquee (WCAG 2.2.2).
	 */
	function initMarquee() {
	  document.querySelectorAll('.marquee').forEach(marquee => {
	    const button = marquee.querySelector('.marquee__toggle');
	    if (!button) {
	      return;
	    }
	    const label = button.querySelector('.screen-reader-text');
	    button.addEventListener('click', () => {
	      const paused = marquee.classList.toggle('is-paused');
	      button.setAttribute('aria-pressed', String(paused));
	      if (label) {
	        label.textContent = paused ? 'Play scrolling logos' : 'Pause scrolling logos';
	      }
	    });
	  });
	}

	/**
	 * Scroll-driven animation. CSS handles entrances (see src/blocks/*.css);
	 * GSAP + ScrollTrigger (vendored, see inc/smooth-scroll.php) are used only
	 * where CSS can't, e.g. drawing the stitch line as you scroll. Everything
	 * here no-ops without GSAP and under prefers-reduced-motion.
	 */
	function initScrollAnimate() {
	  // Blocks with a scroll-in entrance: hold the CSS entrance until the block is in view.
	  const imageBlocks = document.querySelectorAll('.image-accordion, .cards, .service-index, .title-text, .icon-cards, .checklist-cards, .animation-text');
	  if (imageBlocks.length && 'IntersectionObserver' in window) {
	    const io = new IntersectionObserver(entries => {
	      entries.forEach(entry => {
	        if (!entry.isIntersecting) return;
	        entry.target.classList.add('is-inview');
	        io.unobserve(entry.target);
	      });
	    }, {
	      threshold: 0.3
	    });
	    imageBlocks.forEach(block => {
	      block.classList.add('is-armed');
	      io.observe(block);
	    });
	  }
	  const {
	    gsap,
	    ScrollTrigger
	  } = window;
	  if (!gsap || !ScrollTrigger) return;
	  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	  gsap.registerPlugin(ScrollTrigger);

	  // The stitch is dashed, so it is revealed through a mask whose solid path is
	  // drawn once, from the top end of the line to the bottom end (the path itself
	  // runs bottom to top, hence the negative offset), when the block scrolls into
	  // view. The reveal path uses real user-unit lengths (no non-scaling-stroke:
	  // browsers ignore pathLength normalisation and read dashes as screen pixels
	  // with it).
	  document.querySelectorAll('.stitch, .title-text--stitch').forEach(block => {
	    const reveal = block.querySelector('.stitch__reveal');
	    if (!reveal) return;
	    block.classList.add('is-armed');
	    const length = reveal.getTotalLength();
	    gsap.set(reveal, {
	      strokeDasharray: length,
	      strokeDashoffset: -length
	    });
	    gsap.to(reveal, {
	      strokeDashoffset: 0,
	      duration: 3,
	      ease: 'power1.inOut',
	      scrollTrigger: {
	        trigger: block,
	        start: 'top 65%',
	        once: true,
	        onEnter: () => block.classList.add('is-inview')
	      }
	    });
	  });
	}

	document.addEventListener('DOMContentLoaded', () => {
	  initLenis();
	  initNavToggle();
	  initNavDropdowns();
	  initDialogs();
	  initHero();
	  initTabs();
	  initCaseStudies();
	  initSpotlight();
	  initMarquee();
	  initScrollAnimate();
	});

})();
//# sourceMappingURL=theme.js.map
