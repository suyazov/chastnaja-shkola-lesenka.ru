<?php
/**
 * Offer the site's existing telephone while the restored host is read-only.
 * Remove this file when the validated form endpoint is enabled.
 */
if (!defined('ABSPATH')) { exit; }
$servContactHosts = [
    'chastnaja-shkola-lesenka.ru' => ['quizle'],
    'star26.ru' => ['quizle', 'contact-form-7'],
    'xn--80atbhfheqr.xn--p1ai' => ['contact-form-7'],
];
$servContactHost = $_SERVER['HTTP_HOST'] ?? '';
if (isset($servContactHosts[$servContactHost]) && empty($_SERVER['RESTORE_PREVIEW_URL'])
    && defined('WP_HOME') && WP_HOME === 'https://' . $servContactHost
    && in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)) {
    add_action('template_redirect', static function () use ($servContactHosts, $servContactHost) {
        if (is_admin() || is_feed() || is_preview() || is_customize_preview() || is_user_logged_in()
            || false === has_filter('pre_wp_mail', '__return_false')) {
            return;
        }
        $tags = $servContactHosts[$servContactHost];
        add_filter('pre_do_shortcode_tag', static function ($out, $tag) use ($tags) {
            if (false !== $out || !in_array($tag, $tags, true)) {
                return $out;
            }
            return '<div data-serv-contact role="note" style="padding:16px;background:#fff;color:#172433;border:1px solid #d7dee5;border-radius:8px;font-size:16px;line-height:1.5">'
                . 'Отправка через сайт временно недоступна. <span>Позвоните по телефону, указанному на сайте.</span></div>';
        }, 10, 2);
        add_action('wp_footer', static function () {
            wp_print_inline_script_tag(<<<'JS'
(function () {
    function showTelephone() {
        const contacts = document.querySelectorAll('[data-serv-contact] span');
        if (!contacts.length) return;
        const numbers = new Set();
        document.querySelectorAll('a[href^="tel:"]').forEach(function (link) {
            const digits = link.getAttribute('href').slice(4).replace(/[\s()+-]/g, '');
            if (/^[78][0-9]{10}$/.test(digits)) numbers.add(digits.slice(1));
        });
        if (numbers.size !== 1) return;
        const digits = Array.from(numbers)[0];
        contacts.forEach(function (el) {
            const link = document.createElement('a');
            link.href = 'tel:+7' + digits;
            link.textContent = 'Позвонить +7 ' + digits.replace(/^(\d{3})(\d{3})(\d{2})(\d{2})$/, '($1) $2-$3-$4');
            link.style.cssText = 'display:inline-block;color:#124887;text-decoration:underline;font-weight:600';
            el.replaceWith(link);
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', showTelephone, {once:true});
    else showTelephone();
})();
JS
            , ['id'=>'serv-contact-telephone']);
        }, 90);
    });
}
unset($servContactHosts, $servContactHost);
