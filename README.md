# Wakirike Development Coalition (`wakirike.org`)

Modernized WordPress theme (`wakirike-modern`) and Render Static Site preview for **Wakirike Development Coalition — AMA IBI GOSE (For the good of the land)**.

## Repository Contents

- `public/` — Ready-to-deploy Render Static Site preview (all pages, 92 Wakirike gallery photos, 9 official PDF reports, live Wàkìrìkè Sè Internet Radio player, embedded Unity Concert & Wakirike Language Class YouTube videos, and responsive desktop/mobile layout).
- `render.yaml` — One-click Render Static Site blueprint (`staticPublishPath: public`).
- `wordpress/wp-content/themes/wakirike-modern/` — Custom PHP 8.1–8.4 & WordPress 6.x/7.x theme ready to zip and upload to the live WordPress server (`Appearance → Themes → Add New → Upload Theme`).
- `WORKSPACE_INVENTORY.md` — Full inventory of the cleaned workspace and preserved assets.

## Deploy Preview to Render (Free Static Site)

1. Open [Render Dashboard](https://dashboard.render.com/) → **New +** → **Blueprint** (or **Static Site**).
2. Connect this GitHub repository (`Dago001/wakirike`).
3. Render automatically detects `render.yaml` (`Publish Directory: public`, no build command needed) and deploys live with HTTPS.

## Deploy Theme to Live WordPress (`wakirike.org`)

1. Zip `wordpress/wp-content/themes/wakirike-modern/` and upload via **Appearance → Themes → Add New → Upload Theme**, then activate **Wakirike Modern**.
2. Upload `public/wp-content/uploads/documents/` and `public/wp-content/uploads/wakirike-gallery/` to your live WordPress `wp-content/uploads/` directory.
3. Configure contact, donation, and YouTube settings under **Appearance → Customize → Wakirike Identity & Contact**.
