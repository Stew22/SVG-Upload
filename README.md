# Secure SVG Uploader

Safely enables SVG file uploads in WordPress by adding SVG MIME type support alongside a sanitization layer that strips dangerous scripts and attributes before files are stored — preventing XSS attacks via uploaded SVGs.

## Features

- **SVG MIME Type Support** — Registers `image/svg+xml` for both `.svg` and `.svgz` extensions in WordPress's allowed upload types
- **MIME Type Fix** — Overrides `wp_check_filetype_and_ext` to correctly identify SVG files (WordPress core misidentifies them by default)
- **XSS Sanitization** — Pre-upload filter (`wp_handle_upload_prefilter`) reads the SVG content and strips `<script>` tags, `javascript:` URIs, and dangerous event attributes (`onload`, `onerror`, etc.)
- **DOMDocument Parsing** — Uses PHP's `DOMDocument` for reliable XML-aware tag and attribute removal rather than fragile regex
- **Media Library Integration** — Sanitized SVGs appear and behave normally in the WordPress Media Library and image pickers

## Requirements

- WordPress 5.8+
- PHP 7.4+ with the `dom` extension enabled (standard in most PHP builds)

## Installation

1. Upload the `SVG-Upload` folder to `/wp-content/plugins/`
2. Activate via **Plugins → Installed Plugins**

No configuration is needed. SVG uploads are enabled and sanitized immediately after activation.

## Security

Uploaded SVGs are sanitized before storage:
- All `<script>` elements are removed
- `javascript:` protocol URIs in `href` and `src` attributes are stripped
- Inline event handlers (`onload`, `onerror`, `onclick`, etc.) are removed
- The cleaned XML is written back to the temp file before WordPress moves it to the uploads directory

## Notes

- `.svgz` (gzip-compressed SVG) files are also enabled but are not sanitized (compressed content cannot be parsed as plain XML). Only upload `.svgz` from trusted sources.
- Some WordPress security plugins (e.g. Wordfence) may independently block SVG uploads. This plugin does not bypass those checks.

## Author

Domonique Dantu
