<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="profile" href="//gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <?php
    if (function_exists('wp_body_open')) {
        wp_body_open();
    }
    ?>

    <?php do_action('_themename_before_page_content'); ?>

    <?php
    $is_show_header = '';
    $is_show_header = _themename_meta_option(_themename_get_the_id(), '_rat_is_show_header', '', 'is_show_header', true);

    if ($is_show_header ) {
        get_template_part('template-parts/header/header', 'main');
    }

    get_template_part('template-parts/page-header/page-header');
    ?>

    <main id="main-content" class="site-content">