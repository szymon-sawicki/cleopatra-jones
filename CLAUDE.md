# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Cleopatra Jones is a luxury experiences website (Villas, Yachts, Cars) built with vanilla PHP. It uses a flat-file JSON architecture with no database—content is managed via FTP uploads.

## Architecture

**Entry Point:** `public_html/index.php` → `routes.php`

**URL Pattern:** `/{lang}/{region}/{service_type}/{slug}`
- Languages: en, pl, es, de
- Regions: ibiza (expandable)
- Service types: villas, yachts, cars

**Data Flow:**
1. Router parses URL, validates language, sanitizes path segments
2. Constructs path: `/data/{region}/{service_type}/{slug}/config.{lang}.json`
3. Loads JSON config, renders appropriate template

**Key Directories:**
- `/public_html/data/` - Content root (JSON configs + images per experience)
- `/public_html/cache/` - Generated `master_index.json` for listing pages
- `/public_html/templates/` - Page templates (home, listing, experience-detail, contact, 404, error)
- `/public_html/includes/` - PHP partials (header, nav, footer)

## Cache System

The listing pages load from `/cache/master_index.json` instead of scanning directories.

**Rebuild cache after content changes:**
```
GET /build_cache.php?key=YOUR_SECRET_KEY
```

The `BUILD_KEY` constant in `build_cache.php` must be changed before production deployment.

## Data Model

Each experience folder contains:
- `config.{lang}.json` - Localized content (en, pl, es, de)
- `hero.jpg` - Main image
- `/gallery/` - Additional images (1.jpg, 2.jpg, etc.)

JSON structure has `meta` (title, slug, price_label, capacity, is_active) and `content` (heading, summary, description_paragraphs[], amenities_list[], images with alt texts).

## Key Constants (index.php)

- `BASE_URL` = `/cleopatra-jones/public_html` (WordPress subfolder context)
- `SUPPORTED_LANGUAGES` = ['en', 'pl', 'es', 'de']
- `DEFAULT_LANGUAGE` = 'en'

## Helper Functions (routes.php)

- `asset($path)` - Generate asset URLs
- `url($path, $lang)` - Generate navigation URLs
- `langUrl($targetLang)` - Language-switched URLs
- `e($string)` - HTML escape output

## Frontend Stack

- Bootstrap 5.3.2 (CDN)
- Google Fonts: Cormorant Garamond (headings), Montserrat (body)
- Vanilla JavaScript (`assets/js/main.js`)
- Custom CSS (`assets/css/style.css`)

## Security Notes

- URL segments are sanitized against directory traversal (strips `..`, `/`, `\`, null bytes)
- Language validated against whitelist
- JSON files in root blocked via `.htaccess`
- All output escaped with `htmlspecialchars()`
