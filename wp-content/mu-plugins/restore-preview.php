<?php
add_filter('pre_wp_mail', '__return_false', PHP_INT_MAX);
add_filter('pre_http_request', function () { return new WP_Error('restore_preview', 'Preview outbound request disabled'); }, PHP_INT_MAX);
add_filter('elementor/element/caching_enabled', '__return_false', PHP_INT_MAX);
add_filter('elementor/frontend/print_google_fonts', '__return_false');
add_filter('redirect_canonical', function ($redirect) { return empty($_SERVER['RESTORE_PREVIEW_URL']) ? $redirect : false; });
