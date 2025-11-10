<?php

/**
 * The template for displaying search results pages
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 * @package Saasiva
 */

get_header();

$sidebar = _ThemeName_Theme_Helper::render_sidebars('blog');
$row_class = $sidebar['row_class'];
$column = $sidebar['column'];
$container_type = _themename_option('blog_container_type');
$container_class = '';
$container_class = in_array($container_type, ['container-fluid', 'container']) ? $container_type : 'container';
$blog_layout = _themename_option('blog_layout');
$blog_grid_col = _themename_option('blog_grid_column');
$blog_layout_class = '';

if (!empty($blog_layout) && $blog_layout == 'blog_grid') {
    $blog_layout_class = 'tc-blog-posts--grid blog--grid blog-grid';
} elseif (!empty($blog_layout) && $blog_layout == 'blog_masonary') {
    $blog_layout_class = 'tc-blog-posts--masonry';
} else {
    $blog_layout_class = 'tc-blog-posts--classic';
}

// Column Class
if (!empty($blog_grid_col) && $blog_layout == 'blog_grid') {
    $blog_layout_class .= ' column-' . esc_attr($blog_grid_col);
}

?>

<div class="blog-content-area search-page">
    <div class="<?php echo esc_attr($container_class); ?>">
        <div class="blog-archive-wrapper">
            <div class="row<?php echo apply_filters('tc_row_class', $row_class); ?>">
                <div id='main-content' class="col-lg-<?php echo apply_filters('tc_column_class', $column); ?>">
                    <div class="tc-blog-posts <?php echo esc_attr($blog_layout_class); ?>">

                        <?php
                        if (have_posts()) :

                            while (have_posts()) {
                                the_post();
                                if ($blog_layout == 'blog_grid') {
                                    get_template_part('template-parts/contents/archive/post', 'grid');
                                } elseif ($blog_layout == 'blog_masonary') {
                                    get_template_part('template-parts/contents/archive/post', 'masonry');
                                } else {
                                    get_template_part('template-parts/contents/archive/post', 'standard');
                                }
                            }
                        ?>

                        <?php else : ?>
                            <div class="search_page_404_wrapper">
                                <header class="search-header-404">
                                    <h2 class="page-title"><?php esc_html_e('Nothing Found', '_themename'); ?></h2>
                                </header>

                                <div class="saasiva-page-content">
                                    <?php if (is_search()) : ?>
                                        <p class="banner_404_text">
                                            <?php esc_html_e(
                                                'Sorry, but nothing matched your search terms. Please try again with some different keywords.',
                                                '_themename'
                                            ); ?>
                                        </p>
                                        <div class="search_result_form">
                                            <?php get_search_form(); ?>
                                        </div>
                                        <div class="saasiva_home_button">
                                            <a class="bc-btn btn-round" href="<?php echo esc_url(home_url('/')); ?>">
                                                <span class="bc-btn-icon">
                                                    <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M10 20L0 10L10 0L11.775 1.775L3.55 10L11.775 18.225L10 20Z" fill="white" />
                                                    </svg>
                                                </span>
                                                <?php esc_html_e('Take me home', '_themename'); ?>
                                            </a>
                                        </div>
                                    <?php else : ?>
                                        <p class="banner_404_text">
                                            <?php esc_html_e(
                                                'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.',
                                                '_themename'
                                            ); ?>
                                        </p>
                                        <div class="search_result_form text-center">
                                            <?php get_search_form(); ?>
                                        </div>

                                        <div class="saasiva_404_button">
                                            <a class="bc-btn" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e(
                                                                                                                'Take me home',
                                                                                                                '_themename'
                                                                                                            ); ?></a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php

                        endif;
                        ?>
                    </div>

                    <?php _ThemeName_Blog::get_post_pagination(); ?>
                </div>

                <?php echo (isset($sidebar['content']) && !empty($sidebar['content'])) ? $sidebar['content'] : ''; ?>
            </div>
        </div>
    </div><!-- /.container -->
</div><!-- .content-area -->

<?php

get_footer();
