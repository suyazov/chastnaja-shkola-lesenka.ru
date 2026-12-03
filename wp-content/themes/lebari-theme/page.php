<?php
/**
 * Template for standard WordPress pages in the Lebari theme.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (!current_theme_supports('title-tag')) : ?>
        <title><?php echo esc_html(wp_get_document_title()); ?></title>
    <?php endif; ?>
    <?php wp_head(); ?>
    <style>
        .lesenka-page {
            max-width: 48rem;
            margin: 0 auto;
            padding: clamp(1.25rem, 4vw, 3rem) 1.25rem 3rem;
            color: #261d36;
            overflow-wrap: anywhere;
        }

        .lesenka-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #e4deeb;
        }

        .lesenka-page-header img {
            display: block;
            height: 3rem;
            width: auto;
        }

        .lesenka-page h1 {
            margin: 2rem 0 1.25rem;
            font-size: clamp(1.8rem, 5vw, 2.6rem);
            line-height: 1.2;
        }

        .lesenka-page-content h2 {
            margin: 1.65rem 0 .55rem;
            font-size: 1.25rem;
            line-height: 1.35;
        }

        .lesenka-page-content p,
        .lesenka-page-content li {
            margin: 0 0 .85rem;
            color: inherit;
            font-size: 1rem;
            line-height: 1.7;
        }

        .lesenka-page-content ul,
        .lesenka-page-content ol {
            padding-inline-start: 1.5rem;
        }

        .lesenka-page-content ul > li {
            list-style: disc;
        }

        .lesenka-page-content ol > li {
            list-style: decimal;
        }

        .lesenka-page a {
            color: #503579;
            text-decoration: underline;
            text-underline-offset: .2em;
        }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="lesenka-page">
    <header class="lesenka-page-header">
        <a href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo esc_url(get_theme_file_uri('assets/img/images2/logo.png')); ?>" alt="Лесенка">
        </a>
        <a href="<?php echo esc_url(home_url('/')); ?>">На главную</a>
    </header>
    <main>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <?php the_title('<h1>', '</h1>'); ?>
                <div class="lesenka-page-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </main>
</div>
<?php wp_footer(); ?>
</body>
</html>
