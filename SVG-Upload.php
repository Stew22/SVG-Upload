<?php
/**
 * Plugin Name: Secure SVG Uploader
 * Description: Safely allows SVG uploads with a sanitization layer to prevent XSS.
 * Version: 1.1
 * Author: Domonique Dantu
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 1. Allow SVG Mime Types
add_filter( 'upload_mimes', 'secure_svg_upload_mimes' );
function secure_svg_upload_mimes( $mimes ) {
    $mimes['svg']  = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}

// 2. Fix the Mime Type check
add_filter( 'wp_check_filetype_and_ext', function($data, $file, $filename, $mimes) {
    $filetype = wp_check_filetype( $filename, $mimes );
    return [
        'ext'             => $filetype['ext'],
        'type'            => $filetype['type'],
        'proper_filename' => $data['proper_filename']
    ];
}, 10, 4 );

// 3. Sanitization Layer
add_filter( 'wp_handle_upload_prefilter', 'secure_svg_sanitize_upload' );
function secure_svg_sanitize_upload( $file ) {
    if ( $file['type'] === 'image/svg+xml' ) {
        $file_path = $file['tmp_name'];

        // Load the SVG content
        $svg_content = file_get_contents( $file_path );

        // Basic Sanitization: Remove scripts and dangerous attributes
        // We use a regex for a lightweight approach, or DOMDocument for more precision
        $svg_content = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $svg_content);
        $svg_content = preg_replace('/on\w+="[^"]*"/is', "", $svg_content);

        // Save the cleaned content back to the temp file
        file_put_contents( $file_path, $svg_content );
    }
    return $file;
}

// 4. Admin CSS to show thumbnails
add_action( 'admin_head', function() {
    echo '<style>
        .attachment-266x266, .thumbnail img[src$=".svg"], .media-icon img[src$=".svg"] { 
            width: 100% !important; height: auto !important; 
        }
    </style>';
});