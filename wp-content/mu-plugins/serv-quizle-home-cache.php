<?php
/**
 * Give Quizle its browser cookie on cacheable public homepages.
 */
if (!defined('ABSPATH')) {
    exit;
}

add_filter('quizle/encryption/salt', static function ($salt) {
    if (!is_string($salt) || !preg_match('/\A[a-f0-9]{8}\z/', $salt)) {
        return $salt;
    }

    add_filter('quizle/encryption/init_cookie', static function ($init_cookie) use ($salt) {
        if (!$init_cookie || !is_ssl() || is_user_logged_in() || !is_front_page()
            || ($_SERVER['REQUEST_URI'] ?? '') !== '/'
            || !in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)
            || !preg_match('/\A(?:quizle-salt=[a-f0-9]{8})?\z/', $_SERVER['HTTP_COOKIE'] ?? '')) {
            return $init_cookie;
        }

        // Quizle reads this public salt from document.cookie on initialization.
        add_action('wp_head', static function () use ($salt) {
            $cookie = 'quizle-salt=' . $salt . '; Path=/; Secure; SameSite=Lax';
            wp_print_inline_script_tag(
                'document.cookie = ' . wp_json_encode($cookie) . ';',
                ['id' => 'serv-quizle-home-cookie']
            );
        }, 0);

        return false;
    }, PHP_INT_MAX);

    return $salt;
}, PHP_INT_MAX);
