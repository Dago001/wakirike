# Wakirike Workspace Inventory

This workspace was cleaned and reorganized from a ~1.64 GB legacy cPanel `public_html` WordPress backup (`wakirike.org`) down to ~421 MB of irreplaceable Wakirike assets.

## Clean Directory Structure

```text
c:\wakirike\
├── assets/
│   ├── documents/            # 8 public PDF reports & newsletters (24.21 MB)
│   ├── media/
│   │   ├── main-site/        # Main site uploads from 2017–2022, slider & forms (972 files, 98.54 MB)
│   │   ├── ngo-gallery/      # NGO high-resolution photo galleries (212 files, 214.49 MB)
│   │   └── ngo-uploads/      # NGO media uploads (2,794 files, 83.12 MB)
│   └── fonts/                # Locally stored web fonts (35 files, 0.34 MB)
├── reference/
│   └── htaccess-root.bk      # Legacy root .htaccess rewrite & PHP handler reference
└── WORKSPACE_INVENTORY.md    # This file
```

## Preserved Documents (`assets/documents/`)

1. `2012-Annual-Report-Financials.pdf` (1.43 MB)
2. `2013-Annual-Report.pdf` (3.43 MB)
3. `Annual Report 201314.pdf` (5.04 MB)
4. `2016 Annual Reportv3.pdf` (4.52 MB)
5. `Coalition-Promoters-Wakirike-Needs-You.pdf` (1.69 MB)
6. `Copy of Summit Report.pdf` (3.22 MB)
7. `Report-to-Wakirike-USA-2012-Convention.pdf` (3.49 MB)
8. `WAKIRIKE-NEWSLETTER-Dec2010-1.pdf` (2.57 MB)

*(Note: `PRESS-RELEASE.pdf` is also preserved inside `assets/media/main-site/2017/12/`.)*

## What Was Removed (~1.22 GB of Bloat)

- Duplicate staging clones (`demo/`, `wp/`) — verified 0 unique media files vs. root uploads.
- Broken/incomplete WordPress core files (`wp-admin/`, `wp-includes/`, `ngo/` core) — missing `index.php`, `wp-config.php`, and no `.sql` database dump existed in the backup.
- Replaceable third-party plugins & disabled `-off` themes (`document-gallery-off`, `charityfoundation-off`, `twentytwenty*-off`, `litespeed-cache.latest-stable.zip`).
- Caches, crash logs (`error_log`), empty directories (`.well-known`, `cgi-bin`, empty upload year folders), and WooCommerce GeoIP/placeholder boilerplate.

## Legacy cPanel / Hosting Reference (Credentials Excluded)

- **Domain:** `wakirike.org` (`/home/wakirike/public_html/`)
- **Legacy Databases Observed:** `wakirike_wp572` (prefix `wpmy_`, formerly `/demo`), `wakirike_wp672` (formerly `/wp`)
- **Legacy Features Used on Old Site:** Donations (GiveWP / Paystack / PayPal), Events Calendar, Contact Forms, Photo/Video Galleries, Newsletter & Annual Report PDFs, Streaming Audio (`streamcast`).
- **Local Dev Environment Verified:** Node `v26.13.0`, npm `11.20.0`, Python `3.13.11`.
