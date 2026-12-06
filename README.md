# Microstate Engineering website

This repository contains the direct PHP implementation of the Microstate Engineering website.

## Local preview

The site requires PHP 8.3.35 compatibility and has no Composer, Node.js, database or server-side package requirements.

From this directory, run:

```text
php -S localhost:8000
```

Open [http://localhost:8000/](http://localhost:8000/) in a browser.

The scientific article pages load MathJax from jsDelivr when the browser has network access. The source remains ordinary PHP, HTML, CSS and JavaScript so the site can be deployed by uploading the files through FileZilla.

## Structure

- `index.php` — Introduction homepage.
- `applications.php` — Potential Applications.
- `foundations/` — Scientific Foundations overview and eight preserved scientific articles.
- `research/` — Ongoing Research overview and empty state until articles are approved.
- `includes/` — Shared configuration, navigation, foundation navigation, header and footer.
- `assets/` — Site CSS and JavaScript.
- `robots.txt` and `sitemap.xml` — Crawl guidance and canonical URL discovery for search engines.

The site is intended to be uploaded to the hosting account's document root so that root-relative URLs resolve correctly.
