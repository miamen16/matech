/**
 * Front-end entry point.
 *
 * Loaded deferred in the footer, so the DOM is parsed when this runs.
 * Every module is a no-op when its markup is not on the page.
 */
import '../scss/main.scss';

import { initNavigation } from './modules/navigation';
import { initMobileNav } from './modules/mobile-nav';
import { initHeaderScroll } from './modules/header-scroll';
import { initCounters } from './modules/counters';
import { initReveal } from './modules/reveal';

initNavigation();
initMobileNav();
initHeaderScroll();
initCounters();
initReveal();
