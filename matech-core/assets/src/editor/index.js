/**
 * MATECH Core — block editor bundle.
 *
 * - Highlight text format (gold words in titles).
 * - Content blocks: Section, Hero, Card grid/Card, Statistics/Statistic,
 *   Call to action, Image & text, and the dynamic/inner-page blocks
 *   (dynamic.js, simple.js). Rendering happens in PHP (theme templates);
 *   only inner blocks are saved in the post content.
 * - Sidebar panel with Project / Product / Partner details.
 */
import './editor.scss';
import './format-highlight';
import './blocks/section';
import './blocks/hero';
import './blocks/cards';
import './blocks/stats';
import './blocks/cta';
import './blocks/media-text';
import './blocks/dynamic';
import './blocks/simple';
import './panels';
