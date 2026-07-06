# Thru Clean CT WordPress Theme

Production-ready custom WordPress theme for Thru Clean CT. The design matches the original frontend exactly.

## Installation

1. Zip the `thruclean-ct` folder (or use the provided `thruclean-ct.zip`).
2. Upload via **Appearance → Themes → Add New → Upload Theme**.
3. Activate **Thru Clean CT**.

On activation, the theme automatically:

- Creates all required pages (Home, Contact, House Washing, Window Cleaning, Solar Panel Cleaning)
- Assigns the correct page template to each page
- Sets **Home** as the static front page
- Creates **Primary Menu** and **Footer Menu** and assigns them to theme menu locations
- Enables pretty permalinks (`/%postname%/`)

## After Activation

1. **Review pages** under **Pages** — all core pages should already exist.
2. **Review menus** under **Appearance → Menus** — Primary and Footer menus are pre-built; customize if needed.
3. **Customizer → Contact & Map** — paste your contact form shortcode and Google Maps URLs.
4. **Optional:** upload a logo under **Appearance → Customize → Site Identity**.

No code changes are required.

## Page Templates (automatic)

Templates are assigned by page slug. You do not need to pick templates manually for core pages.

| Slug | Template |
|------|----------|
| `home` | Static front page (`front-page.php`) |
| `contact` | Contact Page |
| `house-washing` | House Washing |
| `window-cleaning` | Service Page |
| `solar-panel-cleaning` | Service Page |

Additional service pages with a matching JSON config in `inc/data/` will automatically use the Service Page template.

## Navigation

- **Primary Navigation** — header menu with Services dropdown
- **Footer Navigation** — footer quick links

Both use `wp_nav_menu()` and can be edited in **Appearance → Menus**.

## Adding New Service Pages

1. Create a page with the desired slug (e.g. `roof-cleaning`).
2. Add a service config JSON at `inc/data/roof-cleaning.json` (copy an existing config as a starting point).
3. Add the page to your menus under **Appearance → Menus**.

The Service Page template is applied automatically when a matching config exists.

## Notes

- Contact form: use any shortcode-supported plugin (Fluent Forms, WPForms, Contact Form 7, etc.) via the Customizer.
- Images are optimized WebP assets in `assets/images/`.
- Animations respect `prefers-reduced-motion`.
