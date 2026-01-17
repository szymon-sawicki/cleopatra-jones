# Technical Specification: Luxury Experiences Website

## 1. Project Overview
**Goal:** Create a modern, minimalist, luxury website for offering Villas, Yachts, and Cars.
**Target Audience:** High-net-worth individuals.
**Key Constraints:**
* No Database (Flat-file architecture).
* Content managed via FTP (files and directories).
* Multi-language support (EN, PL, ES, DE).
* WCAG Compliant & Responsive.

## 2. Technology Stack
* **Backend:** PHP (Latest stable version) - Used for routing, JSON parsing, and template rendering.
* **Frontend:** Bootstrap 5 (Latest), JavaScript (Vanilla), HTML5, CSS3.
* **Data Storage:** JSON files located in a specific directory structure.
* **Hosting Environment:** Simple shared hosting (Apache/Nginx).

## 3. Directory Structure & Architecture
The application relies on a strict directory structure to act as the database.

```text
/public_html
├── /assets
│   ├── /css
│   ├── /js
│   └── /img (static site assets)
├── /cache
│   └── master_index.json  (Auto-generated file for listing pages)
├── /data                  (CONTENT ROOT)
│   ├── /ibiza             (Region)
│   │   ├── /villas        (Category/Service Type)
│   │   │   ├── /villa-porroig-1  (Experience Slug)
│   │   │   │   ├── config.en.json
│   │   │   │   ├── config.pl.json
│   │   │   │   ├── config.es.json
│   │   │   │   ├── config.de.json
│   │   │   │   ├── hero.jpg      (Main display image)
│   │   │   │   └── /gallery      (Additional images)
│   │   │       │   ├── 1.jpg
│   │   │       │   └── 2.jpg
│   │   └── /yachts
├── /includes              (PHP Partials: header, footer, nav)
├── /templates             (Page layouts: home, experience-detail, listing)
├── index.php              (Main Entry Point / Router)
└── routes.php             (URL handling logic)
4. Data Model (JSON Schema)
Content files must not contain HTML tags. Formatting is handled by the template engine using arrays.

Filename Format: config.{lang}.json (e.g., config.en.json)

Schema Definition:

JSON

{
  "meta": {
    "title": "Villa Porroig",
    "slug": "villa-porroig-1",
    "price_label": "From €15,000 / week",
    "capacity": "10 Guests",
    "location_coords": "38.87, 1.34",
    "is_active": true
  },
  "content": {
    "heading": "Luxury and Author Design facing the Mediterranean",
    "summary": "Short description for listing cards...",
    "description_paragraphs": [
      "First paragraph of detailed description.",
      "Second paragraph with more details."
    ],
    "amenities_list": [
      "Infinity Pool",
      "Private Sea Access",
      "24/7 Security"
    ],
    "images": {
      "hero_alt": "Sunset view over the infinity pool",
      "gallery_alts": {
        "1.jpg": "Master Bedroom",
        "2.jpg": "Outdoor Terrace"
      }
    }
  }
}
5. Backend Logic
A. Routing System
URL Structure: /{lang}/{region}/{service_type}/{experience_slug}

Logic:

Parse URL segments.

Validate {lang} against allowed list ['en', 'pl', 'es', 'de'].

Sanitize {region}, {service_type}, and {experience_slug} (Remove .., /, special chars).

Construct path: /data/{region}/{service_type}/{experience_slug}/config.{lang}.json.

If File Exists: Load JSON, decode, and render templates/experience-detail.php.

If File Missing: Return 404 Error Page.

B. Listing Pages (Services / Region Views)
URL Structure: /{lang}/experiences/{region} or /{lang}/services

Logic:

Do not scan directories recursively on page load.

Load data from /cache/master_index.json.

Filter the JSON array based on the requested Region or Category.

C. Caching Mechanism
Goal: Avoid recursive file system scans on every request.

Script: build_cache.php (Protected by a secret key or basic auth).

Function:

Recursively iterate through /data.

Extract meta data + hero.jpg path from every config.en.json (use English as fallback for structure, or generate separate indexes per lang).

Save simplified array to /cache/master_index.json.

Trigger: Admin must visit this script URL after uploading new content via FTP.

6. Frontend Requirements
Design: Reference eibys.com. Minimal, whitespace-heavy, sophisticated typography.

Responsiveness: Mobile-first approach using Bootstrap Grid.

Images:

Use CSS aspect-ratio containers to prevent Cumulative Layout Shift (CLS).

hero.jpg should be object-fit: cover.

Accessibility (WCAG):

All images must read alt tags from the JSON images object.

Correct heading hierarchy (h1 -> h2).

Contrast ratios must meet AA standards.

7. Security & Validation
Input Sanitization: Strictly clean all URL parameters to prevent Directory Traversal Attacks (e.g., ../../etc/passwd).

File Parsing: Force UTF-8 encoding when reading JSON files to support Polish/Spanish special characters.

Error Handling: Fail gracefully. If a JSON is malformed (syntax error), catch the exception and log it, showing a polite "Maintenance" message to the user rather than a PHP stack trace.