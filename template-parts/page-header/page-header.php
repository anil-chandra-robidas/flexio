<?php

/**
 * Page Header Template for displaying page header
 */

$header_option = _themename_option('page_header_layout');
$banner_disp = true;
$banner_title = get_the_title();
$banner_crumb = false;
$page_header_class = 'page-header';

$show_page_header = _themename_meta_option(_themename_get_the_id(),  '_rat_page_header', 'default', ['page_header_layout', 'page_header'], 'enabled');
$title_type = _themename_meta_option(_themename_get_the_id(),  '_rat_page_header_title_type', '', ['page_header_layout', 'page_header_title_type'], '');
$custom_title = _themename_meta_option(_themename_get_the_id(),  '_rat_custom_page_title', '', ['page_header_layout', 'custom_page_title'], '');

// Hide header for specific cases
if (
	is_single() && get_post_type() == 'post' ||
	is_404() ||
	is_post_type_archive('product') ||
	is_singular('product')
) {
	$banner_disp = false;
}
// Blog archive
elseif (is_home() && !is_front_page()) {
	$page_header_class .= ' page-header--blog-archive';
	$banner_disp = isset($header_option['blog_header']) ? $header_option['blog_header'] : true;
	$banner_title = !empty($header_option['blog_archive_title']) ? $header_option['blog_archive_title'] : esc_html__('Blog', '_themename');
	$banner_crumb = !empty($header_option['blog_breadcrumbs']);

} elseif (is_front_page()) {
	$page_header_class .= ' page-header--blog-archive';
	$banner_disp = isset($header_option['blog_header']) ? $header_option['blog_header'] : true;
	$banner_title = !empty($header_option['blog_archive_title']) ? $header_option['blog_archive_title'] : esc_html__('Blog', '_themename');
	$banner_crumb = !empty($header_option['blog_breadcrumbs']);

} // Archive pages
elseif (is_archive()) {
	$banner_title = get_the_archive_title();
	$banner_disp = $header_option['blog_header'];
	$banner_crumb = !empty($header_option['blog_breadcrumbs']);

} // Static pages
elseif (is_page() || is_page_template()) {
	$page_header_class .= ' page-header--page';

	if ($show_page_header === 'enabled') {
		$banner_disp = true;
	} else {
		$banner_disp = false;
	}

	if (!empty($custom_title) && $title_type !== 'default') {
		$banner_title = $custom_title;
	} else {
		$banner_title = get_the_title();
	}
	$banner_crumb = !empty($header_option['page_breadcrumbs']);
} // Search page
elseif (is_search()) {
	$page_header_class .= ' page-header--search';
	$banner_disp = $header_option['search_header'];
	$banner_crumb = !empty($header_option['search_breadcrumbs']);

	$banner_title = !empty($header_option['search_page_title'])
		? $header_option['search_page_title']
		: sprintf(esc_html__('Search Results for: %s', '_themename'), '<span>' . get_search_query() . '</span>');
} // 404 page
elseif (is_404()) {
	$page_header_class .= ' page-header--error';
	$banner_disp = $header_option['error_header'];
	$banner_title = !empty($header_option['error_page_title']) ? $header_option['error_page_title'] : esc_html__('404 Error', '_themename');
	$banner_crumb = false;
}

if (!$banner_disp) {
	return;
}

function get_title()
{
	$title = '';
	// Default titles
	if (!is_archive()) {
		// Posts page view
		if (is_home()) {
			// Only available if posts page is set.
			if (!is_front_page() && $page_for_posts = get_option('page_for_posts')) {
				$title = get_post_meta($page_for_posts, 'custom_title', true);
				if (empty($title)) {
					$title = get_the_title($page_for_posts);
				}
			}
			if (is_front_page()) {
				$title = esc_html__('Blog', '_themename');
			}
		} // Single page view
		elseif (is_page()) {
			$title = get_post_meta(get_the_ID(), 'custom_title', true);
			if (!$title) {
				$title = get_the_title();
			}
		} elseif (is_404()) {
			$title = esc_html__('404 Error', '_themename');
		} elseif (is_search()) {
			$title = esc_html__('Search results', '_themename');
		} elseif (is_singular('project')) {
			$title = esc_html__('Project', '_themename');
		} else {
			$title = get_post_meta(get_the_ID(), 'custom_title', true);
			if (!$title) {
				$title = get_the_title();
			}
		}
	} else {
		$title = get_the_archive_title();
		if ((class_exists('WooCommerce') && is_shop())) {
			$title = get_post_meta(wc_get_page_id('shop'), 'custom_title', true);
			if (!$title) {
				$title = get_the_title(get_option('woocommerce_shop_page_id'));
			}
		}
	}

	return array(
		'title' => $title,
	);
}

$banner_title = get_title()['title'];

?>

<section class="<?php echo esc_attr($page_header_class); ?>">
	<div class="container">
		<div class="page-header_wrapper">
			<h1 class="page-header_title"><?php echo $banner_title; ?></h1>
			<?php if ($banner_crumb) : ?>
				<div class="breadcrumb-wrapper">
					<div class="breadcrumb-inner">
						<?php echo _ThemeName_Theme_Helper::saasiva_breadcrumb(); ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>