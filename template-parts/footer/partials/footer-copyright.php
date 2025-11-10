<?php

$is_show_copyright = _themename_option('is_show_copyright', 'show');

if (!$is_show_copyright) {
    return;
}

$is_copyright_show = '';
$footer_copyright = '';
$footer_copyrights = '';


$is_copyright_show = _themename_meta_option(_themename_get_the_id(), '_rat_show_copyright', 'default', 'is_show_copyright', 'show');
$footer_copyright = _themename_get_multi_meta_value(
    _themename_get_the_id(),
    '_rat_footer_copyrights',
    '',
    '_rat_show_copyright',
    '',
    'is_show_copyright',
    '',
    'footer_copyright',
    '©2025 <a href="/">_themename</a> All rights reserved.'
);


?>

<?php if (!empty($is_copyright_show) && $is_copyright_show == 'show') : ?>
    <div class="site-info">
        <div class="container">
            <div class="site-info-wrapper">
                <div class="copyright">
                    <?php
                    $content = str_replace('[copyright]', '', $footer_copyright);
                    $content = str_replace('[current_year]', gmdate('Y'), $content);
                    $content = str_replace('[site_title]', get_bloginfo('name'), $content);
                    $content = str_replace('[theme]', '<a href="https://themecrave.com" rel="nofollow noopener" target="_blank">' . esc_html__('ThemeCrave', '_themename') . '</a>', $content);
                    echo do_shortcode(wpautop($content));
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>