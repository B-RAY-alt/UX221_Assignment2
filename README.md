# NeonPulse Child Theme

A **bold, colorful, accessible** WordPress child theme built on **Twenty Twenty-Four**. Designed for AI & technology blogging with full [Axe](https://www.deque.com/axe/) accessibility compliance.

![Theme Preview](https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=1200&q=80)

---

## ✨ Features

- ⚡ Child of **Twenty Twenty-Four** (no core edits)
- 🎨 Dark, neon-accented design system with CSS custom properties
- ♿ **Axe-clean**: WCAG 2.1 AA compliant (skip link, focus rings, ARIA labels, colour contrast ≥ 4.5:1)
- 📱 Fully responsive with accessible mobile nav
- 🎞️ Scroll-reveal animations that respect `prefers-reduced-motion`
- 📄 Custom page templates for **About** (YouTube embed) and **Contact** (Google Map)
- 📝 2 AI/Tech blog posts ready to import

---

## 🗂 File Structure

```
neonpulse-child/
├── style.css                          ← Child theme declaration + all styles
├── functions.php                      ← Theme setup, enqueue, widgets
├── header.php                         ← Accessible site header + nav
├── footer.php                         ← Footer with dynamic year
├── index.php                          ← Blog post grid
├── single.php                         ← Single post template
├── assets/
│   ├── css/
│   │   └── editor-style.css           ← (optional: block editor styles)
│   └── js/
│       └── main.js                    ← Nav toggle, scroll reveal, a11y
├── page-templates/
│   ├── page-about.php                 ← About page + YouTube embed
│   └── page-contact.php              ← Contact page + Google Map + form
└── neonpulse-content-import.xml       ← WordPress import file (posts + pages)
```

---

## 🚀 Deployment via GitHub → WordPress Hosting

### Step 1 — Push to GitHub

```bash
cd neonpulse-child
git init
git add .
git commit -m "Initial commit: NeonPulse child theme"
git remote add origin https://github.com/YOUR_USERNAME/neonpulse-child.git
git push -u origin main
```

### Step 2 — Install on WordPress Hosting

**Option A — Manual pull (SSH)**
```bash
# SSH into your hosting server
ssh user@yourhost.com

# Navigate to themes directory
cd /var/www/html/wp-content/themes/

# Clone the repo
git clone https://github.com/YOUR_USERNAME/neonpulse-child.git

# Future updates:
cd neonpulse-child && git pull
```

**Option B — ZIP download**
1. On GitHub → **Code → Download ZIP**
2. WordPress Admin → **Appearance → Themes → Add New → Upload Theme**
3. Upload the ZIP and click **Install Now**

**Option C — WP Pusher plugin** (auto-deploys on `git push`)
1. Install [WP Pusher](https://wppusher.com/)
2. Connect your GitHub repo
3. Enable auto-deploy on push

---

## ⚙️ WordPress Setup After Install

### 1. Install Parent Theme
- WP Admin → **Appearance → Themes → Add New**
- Search **"Twenty Twenty-Four"** → Install → **Do not activate**

### 2. Activate Child Theme
- In **Appearance → Themes**, find **NeonPulse Child** → **Activate**

### 3. Import Content
- Install the **WordPress Importer** plugin if not present
- **Tools → Import → WordPress → Run Importer**
- Upload `neonpulse-content-import.xml`
- Check **"Download and import file attachments"**

### 4. Assign Page Templates
After importing, set each page template:
- **Pages → About → Edit → Page Attributes → Template → "About Page"**
- **Pages → Contact → Edit → Page Attributes → Template → "Contact Page"**

### 5. Set Up Navigation
- **Appearance → Menus → Create Menu** named "Primary"
- Add: Home, Blog, About, Contact
- Assign to **Primary Navigation** location → Save

### 6. Set Static Front Page (optional)
- **Settings → Reading → Your homepage displays → A static page**
- Set Homepage = (your home page) and Posts page = Blog

---

## 🎥 Customizing the YouTube Embed

In `page-templates/page-about.php`, find:
```html
src="https://www.youtube.com/embed/ukzFI9rgwfU?..."
```
Replace `ukzFI9rgwfU` with your own YouTube video ID.

**Also update the `title` attribute** to describe your video — this is required for accessibility.

---

## 🗺 Customizing the Google Map

In `page-templates/page-contact.php`, replace the `src` in the `<iframe>`:

1. Go to **[maps.google.com](https://maps.google.com)**
2. Search your address → **Share → Embed a map**
3. Copy the `src="..."` URL only
4. Paste it into the iframe `src` attribute
5. **Update the `title` attribute** to describe the location

---

## ♿ Accessibility Compliance (Axe)

This theme is designed to pass all Axe automated checks:

| Rule | Implementation |
|------|---------------|
| Skip navigation link | `header.php` → `.skip-link` targets `#main-content` |
| ARIA landmarks | `<header role="banner">`, `<main role="main">`, `<nav role="navigation">`, `<footer role="contentinfo">` |
| Focus visible | Custom `outline` on `:focus-visible` (yellow, 3px, 3px offset) |
| Colour contrast | All text ≥ 4.5:1 against backgrounds (verified) |
| Image alt text | All `<img>` tags include descriptive `alt` attributes |
| Form labels | All inputs have associated `<label for="...">` |
| iframe titles | YouTube and Google Map iframes have descriptive `title` attributes |
| Button names | Menu toggle has `aria-label` |
| Language attr | `<html lang="...">` via `language_attributes()` |
| Heading hierarchy | h1 → h2 → h3 consistent on all templates |

**To verify:**
1. Install the [axe DevTools browser extension](https://www.deque.com/axe/devtools/)
2. Open each page in Chrome/Firefox
3. Run the Axe scan → should report 0 violations

---

## 🎨 Customizing Colours & Fonts

All design tokens are CSS custom properties in `style.css`:

```css
:root {
  --clr-primary:   #ff2d78;   /* Hot pink — change to your brand colour */
  --clr-secondary: #00e5ff;   /* Cyan accent */
  --clr-accent:    #ffe600;   /* Yellow — used for focus rings */
  --clr-bg:        #0a0a0f;   /* Page background */
  --font-display:  'Syne', sans-serif;
  --font-body:     'DM Sans', sans-serif;
}
```

Change any value and the whole theme updates consistently.

---

## 📋 Post Media — Recommended Image Sizes

| Size name | Dimensions | Used for |
|-----------|-----------|----------|
| `neonpulse-card` | 800×450px | Blog grid cards |
| `neonpulse-hero` | 1600×600px | Post featured image |
| `neonpulse-thumb` | 400×400px | Author avatars / widgets |

Posts in the import file reference **Unsplash** images (no login required for demo). Replace with your own licensed images for production.

---

## 📄 Licence

GNU General Public License v2 or later — see [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)
