import { initNavToggle } from './nav-toggle';
import { initNavDropdowns } from './nav-dropdown';
import { initDialogs } from './dialog';
import { initLenis } from './lenis-init';
import { initHero } from './hero';
import { initTabs } from './tabs';
import { initCaseStudies } from './case-studies';
import { initSpotlight } from './spotlight';
import { initMarquee } from './marquee';
import { initScrollAnimate } from './scroll-animate';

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
