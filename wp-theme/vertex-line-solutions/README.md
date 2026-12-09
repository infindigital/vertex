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
- **Blog cards on the homepage** — Pull from your two most recent posts
  automatically; if there are no posts yet, two placeholder cards are shown.
- **Contact form** — The homepage uses a lightweight demo form. To wire a real
  one (Contact Form 7, WPForms, …), add its shortcode in the Customizer under
  theme mod `vls_contact_shortcode`, or replace the form block in
  `front-page.php`.
- **WooCommerce** — The theme declares WooCommerce support. Install the plugin
  to turn `/products/` and `/product-category/…` into real shop pages; Woo's
  default templates will inherit this theme's styles. (This theme does not
  bundle custom Woo templates.)

## Credit

Fonts: [Kanit](https://fonts.google.com/specimen/Kanit) &
[Roboto](https://fonts.google.com/specimen/Roboto) (Google Fonts, OFL).
