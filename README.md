# Aanur — Modern Digital Product Studio WordPress & Elementor Theme

![Aanur Theme](screenshot.png)

A high-performance, SEO-first WordPress & Elementor theme built for digital product studios, creative agencies, and technology consultancies. Featuring self-hosted variable typography (**Bricolage Grotesque** and **Inter**), dark brutalist aesthetics, 30 custom Elementor widgets, live remote review importing, and automated Schema.org structured data.

---

## Key Features

- **Home 1 (Aanur Brutalist Studio):** Full-height responsive hero, dynamic capability ticker, portfolio case study grid, KPI statement counters, service pillar cards, pricing tables, FAQ accordions, and interactive inquiry forms.
- **Home 2 (Orbix Studio 100% Clone):** High-fidelity Webflow-grade interactions, custom GSAP ScrollTrigger approach pinning, floating dock bottom navigation, and mobile-optimized slide showcases.
- **Full Subpages Suite (Elementor Ready):**
  - **Services** (`/services/`) — Detailed 4 disciplines breakdown, deliverables checklist, process integration, and FAQs.
  - **Selected Work** (`/work/`) — Multi-category case study filtering, business metric counters, and project spotlights.
  - **The Studio / About** (`/about/`) — Philosophy quote, founder profile, core values grid, and studio principles.
  - **Method / Process** (`/process/`) — 4-stage sprint delivery framework (Discover, Design, Build, Launch).
  - **Engagement Models / Pricing** (`/pricing/`) — 3-tier pricing matrix (Sprint, Dedicated Team, Enterprise).
  - **Project Inquiry / Contact** (`/contact/`) — Interactive inquiry form with service checkboxes and budget sliders.
- **Remote WordPress Review Importer:**
  - Fetches and normalizes client reviews from any external WordPress REST API (`/wp-json/wp/v2/comments`, `/wp-json/wp/v2/reviews`, WooCommerce, or custom JSON).
  - Automatically parses author, 5-star ratings, avatar/initials, and company roles.
  - 12-hour transient caching with instant cache-busting.
  - Configurable via `Appearance > Customize > Aanur Studio Settings` or directly in Elementor Testimonials widget.
- **Core Web Vitals & SEO Optimized:**
  - 0 external Google Fonts requests (100% self-hosted `.woff2` variable fonts).
  - Schema.org JSON-LD structured data for services and organizations.
  - Sub-second Largest Contentful Paint (LCP) and zero layout shift (CLS).
  - WCAG 2.2 AA accessible color contrast and keyboard navigation.

---

## Installation & Setup

1. **Upload Theme:**
   - Compress the `aanur` folder into a `.zip` archive or use the pre-built `aanur-theme-v1.3.0.zip`.
   - In WordPress Admin, navigate to **Appearance > Themes > Add New > Upload Theme**.
   - Activate **Aanur**.

2. **Required / Recommended Plugins:**
   - **Elementor** (Free version 3.20+) — For visual page editing and widget controls.

3. **One-Click Demo Setup:**
   - Upon activation, follow the setup notice or go to **Appearance > Aanur Setup**.
   - The theme automatically registers navigation menus, sets up the Home page, and syncs subpages with Elementor layouts.

4. **Connecting Remote WordPress Reviews API:**
   - In WordPress Admin, go to **Appearance > Customize > Aanur Studio Settings**.
   - Enter your remote WordPress REST API endpoint in **Remote WordPress Reviews API URL**.
   - Click **Publish**. All review sections will immediately display live client reviews.

---

## Repository Structure

```text
aanur/
├── assets/
│   ├── css/          # theme.css & widgets.css
│   ├── js/           # theme.js & contact-form.js
│   ├── fonts/        # Self-hosted Bricolage Grotesque & Inter woff2
│   └── images/       # Project graphics, avatars, and service media
├── demo/             # Elementor JSON demo templates for all pages
├── inc/
│   ├── elementor/    # 30 custom Elementor widgets
│   ├── customizer.php# Customizer theme settings & Review API URL
│   ├── demo-importer.php
│   ├── review-importer.php # Remote WP REST API review consumer
│   └── template-tags.php
├── template-*.php    # Specialized subpage templates (Services, Work, About, etc.)
├── functions.php     # Core theme setup, enqueues, and post-type sync
├── style.css         # Theme stylesheet header & version
└── screenshot.png    # High-resolution theme preview
```

---

## Author & License

- **Author:** Md. Khairul Islam / Md. Abdullah ([@mdabdullah21](https://github.com/mdabdullah21))
- **Version:** 1.3.0
- **License:** GNU General Public License v2 or later
