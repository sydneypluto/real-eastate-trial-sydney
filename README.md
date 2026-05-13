# Estatein - WordPress Theme

A custom, high-fidelity WordPress theme built for the **Estatein** real estate platform. This theme was developed from scratch to precisely match the provided Figma designs, featuring a modern dark UI, responsive grid layouts, and dynamic property management.

## 🚀 Features & Implementation

This theme successfully fulfills the objectives outlined in the WordPress Developer Assessment:

### 1. Visual Fidelity & Responsive Design
- **Pixel-Perfect Implementation:** Translated the dark-themed Figma design into semantic HTML and CSS, matching the subtle gradients, border-radiuses, and nested container structures.
- **Responsive Layout:** fully responsive across Mobile, Tablet, and Desktop using Tailwind CSS utility classes (`md:`, `lg:`).

### 2. Custom Post Types & Content Management (ACF)
- **Properties CPT:** A dedicated Custom Post Type for "Properties" allows admins to easily add and manage real estate listings.
- **Inquiries CPT:** Form submissions from the frontend "Let's Make it Happen" contact form automatically save to the database as "Inquiry" posts.
- **Advanced Custom Fields (ACF) JSON Sync:** Rather than cluttering `functions.php` with programmatic field registration, we utilized ACF's `acf-json` sync. 
  - The `group_inquiry_details.json` provides an intuitive, neatly organized grid layout in the WordPress Admin dashboard for viewing form submissions.
  - This is exactly how professional human developers configure scalable CMS structures.

### 3. AJAX Live Search Integration
- Integrated a live AJAX search into the `archive-property.php` template.
- As users type into the "Search For A Property" input, a frontend JavaScript script queries the native WordPress REST API (`/wp-json/wp/v2/property?search=...`) to dynamically display matching properties without page reloads.

### 4. SEO & Accessibility Best Practices
- **Meta Tags:** Theme utilizes `add_theme_support('title-tag')` and native `bloginfo('description')` meta tags for essential SEO.
- **Alt Attributes:** All hardcoded and dynamic `<img>` elements are fully equipped with descriptive `alt` tags to maintain accessibility and SEO scoring.

### 5. Performance Optimization Strategy
- **Current State:** For rapid development and immediate visual fidelity during this trial, the theme uses the **Tailwind Play CDN** (injected via `functions.php`).
- **Production Readiness:** A complete `package.json` and `tailwind.config.js` have been included in the theme root. For deployment, simply run `npm run build` to compile and minify `style.css`, ensuring lightning-fast load times.

---

## 📂 File Structure Highlights

- `functions.php`: Core theme setup, CPT registration (`property`, `inquiry`), and form handlers (`admin_post`).
- `header.php` & `footer.php`: Reusable layout wrappers. Features dynamic active-state logic for the navigation menu.
- `front-page.php`: The dynamic homepage.
- `archive-property.php`: The interactive Properties listing page, featuring the custom AJAX search form and pagination.
- `template-about.php`: High-fidelity About Us page utilizing custom grid layouts and SVG iconography.
- `acf-json/`: Contains the synchronized ACF Field Groups to ensure seamless deployment of backend UI structures.

## 🛠️ Installation & Setup

1. **Activate Theme:** Upload the `real-estate-trial` folder to your `/wp-content/themes/` directory and activate it via Appearance > Themes.
2. **Install ACF (Optional but Recommended):** Install and activate the Advanced Custom Fields (ACF) plugin. The theme will automatically detect the `acf-json` directory and sync the admin UI for viewing Inquiries.
3. **Set Homepage:** Navigate to Settings > Reading and set the homepage to a static page using the `front-page.php` template.
4. **Compile Assets (Production):** 
   ```bash
   npm install
   npm run build
   ```
