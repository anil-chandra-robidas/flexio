<?php
$blog_style = _themename_option('blog_preset_style', '1');
$blog_style_class = !empty($blog_style) ? ' bc-post-item--style-' . $blog_style : ' bc-post-item--style-1';
$blog_drak_mode = _themename_option('blog_enable_dark_mode', false);
if ($blog_drak_mode) {
    $blog_style_class .= ' bc-post-item--dark-mode';
}
$title_tag = _themename_option('blog_title_tag', 'h3');
$show_button = _themename_option('blog_show_button', false);
$button_text = _themename_option('blog_button_text');
$content_limit = _themename_option('blog_content_word_limit', 15);
$title_limit = _themename_option('blog_title_word_limit');
$excerpt_show = _themename_option('fc_blog_content_show', false);
$post_id = get_the_ID();
$image_size = _themename_option('blog_post_image_size', 'fc_blog_grid');

?>
<article <?php post_class("bc-post-item {$blog_style_class} "); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="bc-post-item__feature-image">
            <a href="<?php echo esc_url(get_permalink()); ?>" class="d-block" aria-label="<?php echo esc_attr(get_the_title($post_id)); ?>">
                <?php
                $thumbnail_id = get_post_thumbnail_id($post_id);
                $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
                $alt = $alt_text ? $alt_text : get_the_title();

                echo get_the_post_thumbnail(
                    $post_id,
                    esc_attr($image_size),
                    [
                        'class' => 'bc-post-item__thumbnail',
                        'alt'   => esc_attr($alt)
                    ]
                );
                ?>
            </a>
            <?php if (in_array($blog_style, ['1', '8'])) : ?>
                <div class="bc-post-item__date-box-meta">
                    <span class="day"><?php echo get_the_date('d'); ?></span>
                    <span class="month"><?php echo get_the_date('M'); ?></span>
                </div>
            <?php endif; ?>

            <?php if (in_array($blog_style, ['9'])) : ?>
                <div class="bc-post-item__date-box-meta-number">
                    <span class="day"><?php echo get_the_date('d'); ?></span>.
                    <span class="month"><?php echo get_the_date('m'); ?></span>
                </div>
            <?php endif; ?>

        </div>
        <!-- /.bc-post-item__feature-image -->
    <?php endif; ?>

    <div class="<?php echo ($blog_style == '9' || $blog_style == '12') ? 'bc-post-item__overlay-content' : 'bc-post-item__content'; ?>
">
        <?php

        if ((string) $blog_style !== '1') {
        }

        _ThemeName_Blog::get_post_metas($post_id);

        ?>

        <?php if ((string) $blog_style == '7') { ?>
            <div class="author">
                <div class="author-img">
                    <?php echo wp_kses_post(get_avatar(get_the_author_meta('ID'), 48)); ?>
                </div>
            </div>
        <?php } ?>

        <<?php echo esc_attr($title_tag); ?> class="bc-post-item__entry-title">
            <a href="<?php echo esc_url(get_permalink()); ?>">
                <?php
                $title = _ThemeName_Blog::trim_words(get_the_title(), $title_limit, '...'); // Limit title to 60 characters
                echo wp_kses_post($title)
                ?>
            </a>
        </<?php echo esc_attr($title_tag); ?>>

        <?php if ($excerpt_show) : ?>
            <p class="bc-post-item__excerpt">
                <?php echo esc_html(wp_trim_words(get_the_content(), intval($content_limit))); ?>
            </p>
            <!-- /.bc-post-item__excerpt -->
        <?php endif; ?>

        <?php if ((int) $show_button === 1) : ?>
            <a href="<?php echo esc_url(get_permalink()); ?>" class="bc-post-item__read-more">
                <?php echo esc_html($button_text); ?>
                <i class="feather-arrow-right" aria-hidden="true"></i>
            </a>
        <?php endif; ?>

        <?php if (in_array($blog_style, ['5', '7'], true)) : ?>
            <div class="bc-post-item__footer-meta">
                <div class="bc-post-item__footer">
                    <span>
                        <?php
                        $date = get_the_date();
                        /** This filter is documented in wp-includes/general-template.php */
                        // PHPCS - The date is safe.
                        echo apply_filters('the_date', $date, get_option('date_format'), '', ''); // phpcs:ignore
                        ?>
                    </span>
                    <?php
                    $post_id = get_the_ID();
                    $words = str_word_count(strip_tags(get_post_field('post_content', $post_id)));

                    $read_time = ceil($words / 200);
                    $read_time = $read_time > 1 ? $read_time . ' ' . __('min read', '_pltdomain') : $read_time . ' ' . __('min read', '_pltdomain');

                    echo '<span class="post-read-time">' . esc_html($read_time) . '</span>';
                    ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
    <!-- /.bc-post-item__blog-content -->
</article>
<!-- /.bc-post-item -->