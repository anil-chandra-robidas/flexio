<?php
/**
 * The template for displaying 404 pages (Not Found).
 * @package _themename
 * by ThemeCrave
 */
get_header();

$image = _themename_option('error_image');
$error_title = _themename_option('error_title');
$error_content = _themename_option('error_description');
$default_image = get_template_directory_uri().'/assets/images/404.svg';
$error_page_type = _themename_option('error_page_type');
$page_id = _themename_option('error_page');

if (!empty($image['url'])) {
	$image = $image['url'];
} else {
	$image = $default_image;
}

if ('builder' === $error_page_type && !empty($page_id)) :
	echo Elementor\Plugin::$instance->frontend->get_builder_content_for_display((int) $page_id);
else :
	?>

    <section class="error_page">
        <div class="container">
            <div class="error_page_wrapper">
				<?php if (!empty($image)) : ?>
                    <div class="error-image text-center">
                        <img src="<?php echo esc_url($image) ?>" alt="<?php echo esc_attr(bloginfo('name')); ?>">
                    </div>
				<?php endif; ?>

                <div class="error-page-content">
                    <div class="error-info">
						<?php if (!empty($error_title)) : ?>
                            <h1 class="error-title"><?php echo esc_html($error_title); ?></h1>
						<?php else :
							echo '<h2 class="error-title">'.esc_html__('404 Error', '_themename').'</h2>';
						endif; ?>

						<?php if (!empty($error_content)) : ?>
                            <p class="error-info"><?php echo esc_html($error_content); ?></p>
						<?php else :
							echo '<p class="error-info">'.esc_html__('Sorry, We couldn\'t find the page that you\'re looking for. Please check the address and try again.',
									'_themename').'</p>';
						endif; ?>
                    </div>

                    <a href="<?php echo esc_url(home_url('/')); ?>" class="bc-btn btn-round btn-dark">
                        <i class="feather-arrow-left"></i>

						<?php echo esc_html__('Back to the Homepage', '_themename') ?>
                    </a>
                </div>

            </div>
        </div>
    </section>

<?php
endif;
get_footer();
