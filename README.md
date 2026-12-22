# MATECH Communication — WordPress theme

Custom theme for [MATECH Communication LLC](https://www.matechmea.com) (structured cabling, fiber optics and digital infrastructure in Egypt and the region). The site is built entirely with the block editor: every page is made of MATECH blocks that editors manage in WordPress, with no hard-coded page content.

The theme owns the **design** (templates, styles, block markup). Content types, block registration, settings and forms live in the companion plugin **matech-core**, included in this repository in the [`matech-core/`](matech-core) folder.

## Screenshots

![Homepage on desktop](.github/screenshots/home-desktop.jpg)

| Mobile | Partners directory | Client portfolio (Projects page) |
|---|---|---|
| <img src=".github/screenshots/home-mobile.jpg" alt="Homepage on mobile" width="220"> | <img src=".github/screenshots/partners.jpg" alt="Partners page: partner cards with logo, industry, description and country" width="320"> | <img src=".github/screenshots/projects.jpg" alt="Projects page: government clients grouped by sub-group" width="320"> |

<details>
<summary>Full homepage</summary>

![Full homepage: hero, company overview, solution domains, capabilities, industries, partners, vendors, projects, call to action and footer](.github/screenshots/home-full.jpg)

</details>

## Requirements

- WordPress 6.6 or later (tested up to 7.2)
- PHP 8.1 or later
- The **matech-core** plugin (folder `matech-core/`), active. Without it the theme shows an admin notice and falls back to default texts, but blocks, projects, partners, clients, vendors, products and the quote form are not available.
- Node.js 20 or later, only to rebuild the assets

## Installation

1. Download this repository as a ZIP (or clone it).
2. **Plugin:** copy the `matech-core` folder to `wp-content/plugins/matech-core` and activate **MATECH Core** in **Plugins**.
3. **Theme:** copy the rest of the repository (everything except `matech-core/`) to `wp-content/themes/matech` and activate **MATECH Communication** in **Appearance → Themes**.

Compiled assets are committed (`build/` in the theme and in the plugin), so neither needs a build step.

## Development

```bash
npm install
npm run start   # watch and rebuild assets
npm run build   # production build into build/
npm run lint    # JavaScript and SCSS linting
```

Theme sources are in `assets/src` (SCSS and JS) and are compiled with `@wordpress/scripts` (see `webpack.config.js`). The plugin has its own `package.json`: run the same commands inside `matech-core/` to rebuild the block editor script (`matech-core/build/`).

## Structure

| Path | Contents |
|---|---|
| `assets/src/scss` | Design tokens (`settings/_tokens.scss`), base styles, layout, components and page styles |
| `assets/src/js` | Front-end scripts: navigation, mobile menu, counters, reveal animations, contact form |
| `assets/fonts`, `assets/icons` | Inter font (OFL) and the SVG icon sprite |
| `build/` | Compiled assets loaded by the theme |
| `inc/` | Theme setup, asset loading, block rendering helpers, data access, page fields, navigation, SEO and performance |
| `template-parts/blocks/` | Markup of each MATECH block (registered by matech-core) |
| `template-parts/` (other folders) | Header, footer, components and section partials |
| `page-templates/` | Templates that mark a page's role (Solution Domain, System Integration, Contact…) |
| `theme.json` | Editor presets: colours, font sizes, spacing |
| `DESIGN-SYSTEM.md` | Design rules: colours, typography, spacing, components |
| `matech-core/` | The companion plugin: content types (projects, partners, clients, vendors, products, inquiries), MATECH blocks and their editor controls, MATECH Settings, quote form and inquiries, migrations |

## Design system

All colours, sizes and motion come from design tokens in `theme.json` and `assets/src/scss/settings/_tokens.scss`. Components use semantic tokens only, so they adapt automatically to light and dark (navy) sections. See [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md). A live reference page is available to editors through the **Design System (internal)** page template.

## License

Proprietary — © MATECH Communication LLC. All rights reserved. The Inter font in `assets/fonts/inter` is licensed under the SIL Open Font License (see `OFL.txt`).
