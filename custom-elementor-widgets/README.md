# Custom Elementor Widgets (RTL)

ویجت‌های اختصاصی المنتور با پشتیبانی کامل از **RTL**، فونت **وزیرمتن**، و ویرایش زنده از پنل المنتور.

| | |
|---|---|
| **Plugin name** | Custom Elementor Widgets (RTL) |
| **Version** | `1.4.1` |
| **Text domain** | `custom-ew` |
| **Requires** | WordPress 6+, PHP 8+, Elementor 3.20+ |
| **Category in Elementor** | ویجت‌های اختصاصی (`custom-rtl-widgets`) |

---

## Table of contents

1. [Features](#features)
2. [Project structure](#project-structure)
3. [Installation](#installation)
4. [Using widgets in Elementor](#using-widgets-in-elementor)
5. [Widget reference](#widget-reference)
6. [Design system (colors & typography)](#design-system-colors--typography)
7. [HOW TO: install & activate](#how-to-install--activate)
8. [HOW TO: build a homepage layout](#how-to-build-a-homepage-layout)
9. [HOW TO: edit content & style from the GUI](#how-to-edit-content--style-from-the-gui)
10. [HOW TO: add a new widget](#how-to-add-a-new-widget)
11. [HOW TO: change the brand palette](#how-to-change-the-brand-palette)
12. [HOW TO: debug editor / frontend issues](#how-to-debug-editor--frontend-issues)
13. [Developer conventions](#developer-conventions)
14. [Helper API](#helper-api)
15. [Assets](#assets)
16. [Changelog notes](#changelog-notes)

---

## Features

- **Four production widgets**: Navbar, Home Hero, Hero Card, Footer
- **Full RTL** — `dir="rtl"`, CSS logical properties (`margin-inline`, `padding-block`, `text-align: start`)
- **Vazirmatn** loaded from CDN for Persian typography
- **Elementor GUI-first** — every user-facing field is editable in Content + Style panels
- **Live canvas preview** via `content_template()` + inline editing
- **Dynamic tags** on text / URL / media controls (`cew_with_dynamic()`)
- **Unified palette** synced across CSS `:root`, PHP `CEW_COLOR_*`, and Elementor globals
- **Mobile navbar** with event-delegation JS (survives Elementor re-renders)

---

## Project structure

```
custom-elementor-widgets/
├── custom-elementor-widgets.php   # Bootstrap: constants, assets, category, widget register
├── includes/
│   └── helpers.php                # Shared Elementor control helpers
├── widgets/
│   ├── navbar.php                 # CEW_Navbar_Widget      → cew_navbar
│   ├── home-hero.php              # CEW_Home_Hero_Widget   → cew_home_hero
│   ├── hero-card.php              # CEW_Hero_Card_Widget   → cew_hero_card
│   └── footer.php                 # CEW_Footer_Widget      → cew_footer
├── assets/
│   ├── css/widgets.css            # All widget styles + :root palette
│   └── js/widgets.js              # Navbar mobile toggle (event delegation)
├── .cursorrules                   # AI / contributor coding rules
└── README.md                      # This file
```

---

## Installation

### From this repo (development)

1. Copy or symlink the `custom-elementor-widgets` folder into WordPress:

   ```bash
   # Example for Local / Docker / MAMP
   ln -s /path/to/elementor/custom-elementor-widgets \
         /path/to/wp-content/plugins/custom-elementor-widgets
   ```

2. In **WP Admin → Plugins**, activate **Custom Elementor Widgets (RTL)**.
3. Ensure **Elementor** (Free or Pro) is installed and active.
4. Edit any page with Elementor — widgets appear under **ویجت‌های اختصاصی**.

### Requirements checklist

- [ ] PHP 8.0+
- [ ] WordPress 6.0+
- [ ] Elementor 3.20+
- [ ] Theme that does not aggressively override `header`/`footer` markup if you place CEW Navbar/Footer in the page canvas (Theme Builder headers work too)

---

## Using widgets in Elementor

1. Open a page → **Edit with Elementor**.
2. In the widgets panel, open category **ویجت‌های اختصاصی**.
3. Drag a widget onto the canvas.
4. Use the **Content** tab for copy, links, media, repeaters.
5. Use the **Style** tab for colors (global palette), typography, padding, radius.
6. Click text on the canvas for **inline editing** where supported.
7. Update / Publish.

> Tip: For site-wide header/footer, place Navbar and Footer in an Elementor **Theme Builder** Header / Footer template instead of duplicating them on every page.

---

## Widget reference

### 1. نوار ناوبری (`cew_navbar`)

| | |
|---|---|
| **Class** | `CEW_Navbar_Widget` |
| **File** | `widgets/navbar.php` |
| **Icon** | `eicon-nav-menu` |
| **Scripts** | `cew-widgets-script` (mobile menu) |

**Content**

| Control | Type | Notes |
|---------|------|--------|
| نام برند | TEXT + dynamic | Defaults to site name |
| لینک برند | URL + dynamic | Defaults to home |
| لوگو | MEDIA + dynamic | Optional |
| آیتم‌های منو | REPEATER | label + link |
| نمایش دکمه | SWITCHER | CTA on/off |
| متن / لینک دکمه | TEXT / URL | When CTA enabled |

**Style**

| Control | Notes |
|---------|--------|
| چسبان به بالا | Sticky bar |
| رنگ تأکید / پس‌زمینه | Palette CSS vars on `.cew-nav` |
| فاصله داخلی نوار | Responsive padding |
| تایپوگرافی برند، لینک‌ها، CTA | Via `cew_register_gui_text_style()` |
| گردی دکمه | Border radius |

**Behavior (JS)**

- Toggle opens/closes `.cew-nav.is-open` below `900px`
- Escape / outside tap / resize to desktop closes menu
- Body gets `cew-nav-lock` while open on mobile
- Uses **document-level event delegation** so Elementor re-renders do not break clicks

---

### 2. هیرو صفحه اصلی (`cew_home_hero`)

| | |
|---|---|
| **Class** | `CEW_Home_Hero_Widget` |
| **File** | `widgets/home-hero.php` |
| **Icon** | `eicon-banner` |

**Content**

| Control | Type | Notes |
|---------|------|--------|
| نام برند | TEXT | Hero-level brand signal |
| تیتر اصلی | TEXTAREA | Inline edit: basic |
| توضیح کوتاه | TEXTAREA | Inline edit: basic |
| تصویر پس‌زمینه | MEDIA | Full-bleed via `--cew-hero-bg` |
| دکمه اصلی / فرعی | TEXT + URL | Secondary optional via switcher |

**Style**

| Control | Notes |
|---------|--------|
| حداقل ارتفاع | `compact` / `tall` / `full` (svh) |
| شفافیت پوشش تیره | Sets `--cew-hero-overlay` |
| رنگ تأکید | Accent glow on veil |
| فاصله داخلی، تایپوگرافی، گردی دکمه‌ها | Style panel |

**Design intent**

- Full-bleed background image + dark veil
- Brand → headline → short support → CTA group
- Ken Burns–style media animation; entrance rise on content (disabled/visible in editor)

---

### 3. کارت معرفی اختصاصی (`cew_hero_card`)

| | |
|---|---|
| **Class** | `CEW_Hero_Card_Widget` |
| **File** | `widgets/hero-card.php` |
| **Icon** | `eicon-info-box` |

**Content**: title, description, button text, button link  
**Style**: surface/accent colors, padding, radius, typography for title/desc/button  

Use in grids for services, features, or product teasers.

---

### 4. پابرگ سایت (`cew_footer`)

| | |
|---|---|
| **Class** | `CEW_Footer_Widget` |
| **File** | `widgets/footer.php` |
| **Icon** | `eicon-footer` |

**Content sections**

| Section | What you set |
|---------|----------------|
| برند | Name, tagline, logo, link |
| ستون‌های لینک | Nested repeaters: columns → links |
| اطلاعات تماس | Email, phone, address (toggle) |
| شبکه‌های اجتماعی | Instagram, Telegram, LinkedIn, X, YouTube, WhatsApp, Email |
| کپی‌رایت | Text with `{year}` and `{site}` placeholders + legal links |

**Style**: accent, background, padding, typography for brand/tagline/columns/links/copyright.

---

## Design system (colors & typography)

Keep these three layers in sync whenever you change a brand color:

1. CSS `:root` in `assets/css/widgets.css`
2. PHP constants `CEW_COLOR_*` in `custom-elementor-widgets.php`
3. Elementor global colors (names below)

| Token | CSS var | PHP constant | Hex | Elementor global |
|-------|---------|--------------|-----|------------------|
| Navy | `--cew-navy` | `CEW_COLOR_NAVY` | `#002244` | CEW-Navy |
| Ink | `--cew-ink` | `CEW_COLOR_INK` | `#0a1628` | CEW-Ink |
| Accent | `--cew-accent` | `CEW_COLOR_ACCENT` | `#fb4f14` | CEW-Accent |
| Surface | `--cew-surface` | `CEW_COLOR_SURFACE` | `#f7f4ef` | CEW-Surface |
| Soft | `--cew-surface-soft` | `CEW_COLOR_SOFT` | `#f9f9f9` | CEW-Soft |
| Muted | `--cew-muted` | `CEW_COLOR_MUTED` | `#4b5563` | CEW-Muted |
| Line | `--cew-line` | `CEW_COLOR_LINE` | `#e5e7eb` | CEW-Line |
| White | `--cew-white` | `CEW_COLOR_WHITE` | `#ffffff` | CEW-White |

**On-dark text**: `--cew-on-dark`, `--cew-on-dark-muted`  
**Font**: `--cew-font: 'Vazirmatn', sans-serif` (CDN face CSS registered as `vazirmatn-font`)

**Do not** invent new brand hex values in widget markup or scattered CSS. Route colors through palette helpers and CSS variables.

---

## HOW TO: install & activate

```bash
# 1. Place plugin
cp -R custom-elementor-widgets /path/to/wp-content/plugins/

# 2. Or symlink for local development
ln -s "$(pwd)/custom-elementor-widgets" /path/to/wp-content/plugins/custom-elementor-widgets
```

1. WP Admin → **Plugins** → Activate **Custom Elementor Widgets (RTL)**  
2. Confirm Elementor is active  
3. Open Elementor editor → search «ناوبری»، «هیرو»، «کارت»، or «پابرگ»

---

## HOW TO: build a homepage layout

Recommended canvas stack (top → bottom):

1. **نوار ناوبری** — sticky, brand + menu + CTA  
2. **هیرو صفحه اصلی** — full-bleed photo, brand, one headline, one sentence, primary (+ optional secondary) CTA  
3. One or more **کارت معرفی** in a multi-column section for services  
4. **پابرگ سایت** — brand, link columns, contact, social, copyright  

**Theme Builder (optional but preferred for chrome)**

1. Templates → Theme Builder → Header → add Navbar widget → display conditions: Entire Site  
2. Same for Footer with Footer widget  
3. Page template only contains Hero + Cards (+ other page sections)

**Homepage content checklist**

- [ ] Brand name matches site title / logo  
- [ ] Hero image is edge-to-edge (widget handles full-bleed; avoid nesting inside padded cards)  
- [ ] One primary CTA destination  
- [ ] Footer `{year}` / `{site}` copyright reads correctly after publish  
- [ ] Mobile: open hamburger, navigate, Escape closes  

---

## HOW TO: edit content & style from the GUI

### Content tab

- Prefer panel fields over editing PHP defaults.
- Dynamic tags (lightning icon) work on controls wrapped with `cew_with_dynamic()` — e.g. site title, logo, post URL.
- Repeaters: add/reorder/remove rows; `title_field` shows the label in the list.

### Style tab

- Colors use Elementor **Global** colors when set via `cew_palette_color_args()` / `cew_gui_color_args()`.
- Typography group controls inherit theme/Elementor type kit unless overridden.
- Padding / radius are responsive (desktop / tablet / mobile).

### Inline editing on canvas

| Control type | Toolbar mode |
|--------------|--------------|
| TEXT | `none` |
| TEXTAREA | `basic` |
| WYSIWYG | `advanced` |

Inline-edit attributes go on a **`<span>` inside links**, never on the `<a>` itself.

---

## HOW TO: add a new widget

Follow this checklist every time. Also update this README’s [Widget reference](#widget-reference) and version notes.

### 1. Create the class file

`widgets/my-widget.php`:

```php
<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CEW_My_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'cew_my_widget'; }
    public function get_title() { return 'عنوان فارسی'; }
    public function get_icon() { return 'eicon-shortcode'; }
    public function get_categories() { return [ 'custom-rtl-widgets' ]; }
    public function get_style_depends() { return [ 'cew-widgets-style' ]; }
    // public function get_script_depends() { return [ 'cew-widgets-script' ]; } // if JS needed

    protected function register_controls() {
        // Content + Style sections — see helpers below
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        // Escape all output; add_inline_editing_attributes for text fields
    }

    protected function content_template() {
        // Mirror render() with Underscore + view.addInlineEditingAttributes
    }
}
```

### 2. Register it

In `custom-elementor-widgets.php` inside `cew_register_widgets()`:

```php
require_once CEW_PATH . 'widgets/my-widget.php';
$widgets_manager->register( new \CEW_My_Widget() );
```

### 3. Styles

Add BEM-ish classes under a root like `.cew-my-widget` in `assets/css/widgets.css`.  
Use CSS variables from `:root` / widget-level overrides — no new brand hex.

### 4. GUI requirements (mandatory)

For **every** user-facing piece:

1. Content control (prefer `cew_with_dynamic()` for text/url/media)  
2. Style: color / typography / spacing via helpers + `selectors`  
3. `content_template()` mirroring `render()`  
4. Inline editing on text nodes  
5. Editor visibility: no `opacity: 0` / hidden entrance states under `.elementor-editor-active` / `.elementor-editor-preview`  
6. `get_style_depends()` / `get_script_depends()` as needed  

### 5. Interactive behavior

If the widget needs clicks that must survive Elementor re-renders, add **event delegation** in `assets/js/widgets.js` (same pattern as navbar), and optionally an `elementorFrontend.hooks` `frontend/element_ready/<name>.default` handler.

### 6. Bump version

Update `Version:` header and `CEW_VERSION` in `custom-elementor-widgets.php` so browsers pick up new CSS/JS.

---

## HOW TO: change the brand palette

1. Change hex values in **all** of:
   - `CEW_COLOR_*` defines in `custom-elementor-widgets.php`
   - `:root` custom properties in `assets/css/widgets.css`
   - Matching Elementor Site Settings → Global Colors (`CEW-*`) if already created in the site
2. Do **not** hard-code the new hex inside individual widget PHP/CSS except as defaults passed into helpers (`CEW_COLOR_*`).
3. Bump `CEW_VERSION`.
4. Hard-refresh the editor (and clear caches / Elementor CSS file if regenerated styles look stale).

---

## HOW TO: debug editor / frontend issues

| Symptom | Likely cause | Fix |
|---------|--------------|-----|
| Widget missing from panel | Not registered / Elementor cache | Confirm `cew_register_widgets`; regenerate Elementor files; deactivate/reactivate plugin |
| Styles missing in editor | Assets not enqueued | Check `cew_register_assets` + `get_style_depends()`; hooks on `elementor/editor/*` and `elementor/preview/*` |
| Canvas blank / invisible text | Entrance CSS hides content | Ensure editor overrides under `.elementor-editor-active` |
| Mobile menu dead after edit | Bound only once to nodes | Use delegation in `widgets.js` (already done for navbar) |
| Style panel color does nothing | Missing `selectors` | Use `cew_palette_color_args()` / `cew_gui_color_args()` |
| Inline edit not working | Attrs on wrong node / no `content_template` | Put attrs on text `<span>`; mirror in Underscore template |
| Old CSS/JS after deploy | Browser/plugin cache | Bump `CEW_VERSION`; purge CDN/cache plugins |

---

## Developer conventions

Summarized from `.cursorrules` (follow these in all PRs):

- Extend `\Elementor\Widget_Base`; register in bootstrap file.
- UI copy, control labels, and defaults: **Persian (Farsi)** + `dir="rtl"`.
- Font: **Vazirmatn**. Prefer CSS **logical properties**.
- Escape: `esc_html`, `esc_url`, `esc_attr`, `wp_kses_post` as appropriate.
- Palette only — helpers from `includes/helpers.php`.
- Interactive widgets: event delegation in `widgets.js`.
- Ship Content + Style + `content_template` + inline editing for every widget.

---

## Helper API

Defined in `includes/helpers.php`:

| Function | Purpose |
|----------|---------|
| `cew_palette_color_args( $css_var, $selector, $default )` | COLOR control writing a CSS custom property; global palette enabled |
| `cew_gui_color_args( $selector, $default )` | COLOR control writing `color:` directly |
| `cew_with_dynamic( array $args )` | Enables Elementor dynamic tags on a control |
| `cew_register_gui_text_style( $widget, $id_prefix, $label, $selector, $default_color )` | Heading + optional color + typography group |
| `cew_register_gui_padding( $widget, $id_prefix, $selector, $label )` | Responsive dimensions → padding |
| `cew_register_gui_radius( $widget, $id_prefix, $selector, $label )` | Responsive dimensions → border-radius |

**Example — accent color on a root:**

```php
$this->add_control(
    'accent_color',
    array_merge(
        [ 'label' => 'رنگ تأکید' ],
        cew_palette_color_args( '--cew-card-accent', '{{WRAPPER}} .cew-card', CEW_COLOR_ACCENT )
    )
);
```

**Example — text style block:**

```php
cew_register_gui_text_style(
    $this,
    'title',
    'عنوان',
    '{{WRAPPER}} .cew-card__title',
    CEW_COLOR_NAVY
);
```

---

## Assets

| Handle | Source | Loaded when |
|--------|--------|-------------|
| `vazirmatn-font` | jsDelivr Vazirmatn v33.003 | Frontend, editor, preview |
| `cew-widgets-style` | `assets/css/widgets.css` | Same (depends on font) |
| `cew-widgets-script` | `assets/js/widgets.js` | Frontend + editor/preview; required by navbar via `get_script_depends()` |

Registration runs early on `wp_enqueue_scripts`, `elementor/editor/before_enqueue_scripts`, and `elementor/preview/enqueue_styles`. Enqueue hooks cover frontend, preview, and editor chrome.

---

## Changelog notes

Document notable changes here when you bump the version.

### 1.4.1

- Current release in plugin header / `CEW_VERSION`
- Widgets: Navbar, Home Hero, Hero Card, Footer
- Shared helpers, unified palette, Vazirmatn, RTL-first CSS
- Navbar mobile menu via delegated events

<!--
When releasing, add a new ### X.Y.Z section above and update the Version table at the top.
Also update Version + CEW_VERSION in custom-elementor-widgets.php.
-->

---

## Maintaining this README

**After every feature, widget, helper, palette, or behavior change, update this file in the same change set:**

- Version table + Changelog
- Widget reference (new/changed controls)
- HOW TOs if the workflow changed
- Structure / Helper API / Assets if files or APIs changed

A Cursor project rule (`.cursor/rules/update-readme.mdc`) enforces this for AI-assisted edits.
