# Vertex Line Solutions — WordPress Theme

A classic WordPress theme that reproduces the Vertex Line Solutions website
(safety & industrial products supplier, Saudi Arabia / UAE), generated from
the static rebuild. It ships the video hero slider, category & product grids,
partners, testimonials, blog and contact sections exactly as designed, and is
WooCommerce-ready.

## Install

1. Zip the **`vertex-line-solutions`** folder (the folder that contains
   `style.css`), so the archive is `vertex-line-solutions.zip`.
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose the
   zip, then **Install** and **Activate**.
   - The zip is ~56 MB (the four hero background videos are the bulk). If the
     uploader rejects it as too large, either raise `upload_max_filesize` /
     `post_max_size` in PHP, **or** install by FTP / your host's File Manager:
     unzip the `vertex-line-solutions` folder into `wp-content/themes/`, then
     activate it from **Appearance → Themes**. (FTP has no upload-size limit.)
3. **Settings → Reading → Your homepage displays** → *A static page* and pick a
   page for "Homepage". The theme's `front-page.php` renders the designed
   homepage automatically, so the page you choose can be empty — its content is
   not used on the front page.
4. **Settings → Permalinks** → *Post name* (so the `/about-us/`, `/products/`,
   `/blog/…` links resolve).

## How it maps to WordPress

| Design piece            | File                              |
|-------------------------|-----------------------------------|
| Homepage (hero + all)   | `front-page.php`                  |
| Top bar + header        | `header.php`                      |
| Footer + drawer + FABs  | `footer.php`                      |
| Blog index / fallback   | `index.php`                       |
| Single post             | `single.php`                      |
| Static pages            | `page.php`                        |
| Category / tag archives | `archive.php`                     |
| Search results          | `search.php`                      |
| 404                     | `404.php`                         |
| Blog card partial       | `template-parts/content-card.php` |
| Design CSS              | `assets/css/style.css`            |
| Interactions (slider…)  | `assets/js/main.js`               |

All colors, fonts (Kanit + Roboto) and layout come from
`assets/css/style.css`. WordPress-content styling (post bodies, pagination,
comments) is appended to the root `style.css`.

## "Only the homepage shows / menu links go nowhere"

This is **not** a theme bug and no pages were deleted. A WordPress theme supplies
the *design* and renders the *homepage* automatically (`front-page.php`); every
other page is content that lives in WordPress, reached through a **menu**.

If the built-in navigation links went to the wrong place, it was because no menu
was assigned and the defaults used placeholder URLs. This is now fixed two ways:

1. **Automatic:** when no menu is assigned, the header, mobile drawer and footer
   links are built from **your real published Pages** (and, if WooCommerce is
   active, a Products dropdown of your real product categories) — so they always
   point at content that exists.
2. **Full control (recommended):** **Appearance → Menus → Create a new menu**,
   tick the Pages you want, set the order, then under *Menu Settings* assign it
   to **Primary Menu** (and **Mobile Drawer Menu**). An assigned menu overrides
   the automatic one. Do the same with **Footer Menu** if you want to control the
   footer links.

Also confirm **Settings → Reading → Your homepage displays → A static page**, and
**Settings → Permalinks → Post name**.

## Customizing (no code) — Appearance → Customize

A **Vertex Theme Options** panel is added to the WordPress Customizer:

- **Brand & Colors** → Accent Color (buttons, links, prices and highlights
  everywhere update live).
- **Top Bar & Contact** → top-bar message, UAE / KSA phone, email, WhatsApp
  number. `tel:` / WhatsApp links are generated automatically.
- **Social Links** → Facebook, Instagram, LinkedIn (hidden if left empty).
- **Footer & Forms** → footer copyright (year added automatically) and an
  optional homepage contact-form shortcode.
- **Site Identity** (built-in) → upload your logo and site icon (favicon).
- **Menus** (built-in) → assign a menu to **Primary Menu** / **Mobile Drawer
  Menu** to control navigation.

## WooCommerce — your existing products

The theme is built to show the products already in your store. Just keep
WooCommerce active; no extra setup:

- Shop, product-category, product-tag and single-product pages render inside
  the site's layout and are **skinned to match** the design — product cards,
  prices, buttons, sale badges, tabs, cart and checkout all use the brand
  accent and fonts (`assets/css/woocommerce.css`).
- The shop grid is **4 per row** (3 on tablet, 2 on mobile), full-width, no
  sidebar — matching the homepage "Featured Products" look. To change the
  columns or restore the sidebar, edit `inc/woocommerce.php`.
- WooCommerce's own templates are left untouched, so **plugin updates stay
  safe** — the theme only adjusts wrappers, columns and styling via hooks.
- Point your menu's "Products" link at the WooCommerce **Shop** page (or your
  product categories) and the existing homepage product cards at the matching
  products.

## Setup notes

- **Navigation** — The header shows the designed menu out of the box. To make
  it editable, go to **Appearance → Menus**, build a menu and assign it to the
  **Primary Menu** location (and optionally **Mobile Drawer Menu**). An assigned
  menu overrides the built-in fallback in `functions.php`.
- **Logo** — Replace via **Appearance → Customize → Site Identity → Logo**, or
  it falls back to `assets/images/logo.png`.
- **Pages** — Create pages with these slugs so the links work:
  `about-us`, `products`, `brands`, `partners`, `contact-us`, `faq`,
  `terms-of-use`, `store-location`, `our-stores`, and a Posts page `blog`.
- **About Us page** — The theme ships a designed **About Us** page template
  (page hero + breadcrumb, intro with image, Our Commitment, Vision/Mission,
  partners). Create a Page titled "About Us" and set **Page Attributes →
  Template → "About Us"**. Leave the page body empty to use the designed intro
  text, or add your own content (it replaces the intro paragraphs). Set a
  Featured Image to swap the intro photo (falls back to the bundled image).
- **Contact Us page** — The theme ships a designed **Contact Us** page template
  (page hero + breadcrumb, Phone/Email/Address cards, "Locate US" map, and a
  "Support Customer" form). Create a Page titled "Contact Us" and set **Page
  Attributes → Template → "Contact Us"**. Phone numbers and email are pulled
  from Appearance → Customize → Vertex Theme Options; the form honors the
  contact-form shortcode setting (Contact Form 7, WPForms, …) if one is set.
- **Blog cards on the homepage** — Pull from your two most recent posts
  automatically; if there are no posts yet, two placeholder cards are shown.
- **Contact form** — The homepage uses a lightweight demo form. To wire a real
  one (Contact Form 7, WPForms, …), paste its shortcode in **Customize → Vertex
  Theme Options → Footer & Forms**.

## File map (for developers)

| Area                      | File                       |
|---------------------------|----------------------------|
| Customizer options + CSS  | `inc/customizer.php`       |
| Customizer live preview   | `assets/js/customize-preview.js` |
| WooCommerce hooks/wrappers | `inc/woocommerce.php`      |
| WooCommerce skin          | `assets/css/woocommerce.css` |

Theme options are read with `vls_opt( 'key', 'default' )`.

## Credit

Fonts: [Kanit](https://fonts.google.com/specimen/Kanit) &
[Roboto](https://fonts.google.com/specimen/Roboto) (Google Fonts, OFL).
