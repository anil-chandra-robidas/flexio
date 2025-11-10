<?php

/**
 * The Header Layout 1.
 *
 * @since   1.0.0
 * @package _themename
 */

$meta = get_post_meta(get_the_ID(), '_saasiva_page_options', true);

// Theme Options
$is_fixed               = _themename_option('header_sticky');
$mobile_is_fixed        = _themename_option('header_sticky_mobile');
$mobile_menu           = _themename_option('mobile_resolution', '992');
$fixed_initial_offset   = _themename_option('sticky_offset');
$header_color          = _themename_option('header_color', 'header_light');
$blog_header_color     = _themename_option('blog_header_color', 'header_light');
$shop_header_color     = _themename_option('shop_header_color', 'header_light');
$transparent_menu      = _themename_option('transparent_menu');
$blog_transparent_menu = _themename_option('blog_transparent_menu');
$shop_transparent_menu = _themename_option('shop_transparent_menu');
$sticky_logo           = _themename_option('sticky_logo');
$mobile_logo           = _themename_option('mobile_logo');
$mobile_retina_logo    = _themename_option('mobile_retina_logo');


// Meta Options
$header_type     = isset($meta['meta_header_type']) ? $meta['meta_header_type'] : '';
$meta_logo       = isset($meta['meta_sticky_logo']['url']) ? $meta['meta_sticky_logo']['url'] : '';
$meta_header_color = isset($meta['meta_header_color']) ? $meta['meta_header_color'] : '';


// Override transparent menu from meta if header type is set
if ($header_type == true || $header_type == 1) {
	$transparent_menu = isset($meta['meta_transparent_menu']) ? $meta['meta_transparent_menu'] : $transparent_menu;
	// Determine logo contrast
	$logo_contrast = ! empty($meta_logo) ? $meta_logo : (! empty($sticky_logo['url']) ? $sticky_logo['url'] : '');
}

// Initialize header classes
$header_classes = '';


// Transparent Header Class
if ($transparent_menu == 1 && !(
		is_home() && !is_front_page() ||
		(CONSTANT_WOOCOMMERCE_IS_ACTIVE && (is_shop() || is_product_category() || is_product_tag() || is_singular('product')))
	)) {
	$header_classes .= ' header_transparent ' . ($header_type ? $meta_header_color : $header_color);
} elseif ($blog_transparent_menu == 1 && is_home() && !is_front_page()) {
	$header_classes .= ' header_transparent ' . $blog_header_color;
} elseif (
	$shop_transparent_menu == 1 && CONSTANT_WOOCOMMERCE_IS_ACTIVE &&
	(is_shop() || is_product_category() || is_product_tag() || is_singular('product'))
) {
	$header_classes .= ' header_transparent ' . $shop_header_color;
}

// 404 Page Override
if (is_404()) {
	$header_classes = 'header_dark header_transparent';
}

// Sticky Header Class
if ($is_fixed && ! empty($logo_contrast)) {
	$header_classes .= ' header-fixed';
}
?>

<header id="masthead" class="site-header header-1 header-width <?php echo esc_attr($header_classes); ?>" <?php if ($is_fixed && !empty($logo_contrast)) {
	echo ' data-header-fixed="true"';
} ?> <?php if ($mobile_is_fixed) {
	echo ' data-mobile-header-fixed="true"';
} ?> <?php if ($fixed_initial_offset) {
	echo ' data-fixed-initial-offset="' . $fixed_initial_offset . '"';
} ?> data-mobile-menu-resolution="<?php echo esc_attr($mobile_menu) ?>">

	<div class="container-fluid">
		<div class="header-inner">
			<nav id="site-navigation" class="main-nav">
				<div class="site-logo">
					<?php _ThemeName_Theme_Helper::branding_logo(); ?>
				</div>

				<div class="bc-hamburger" id="page-open-main-menu" tabindex="1">
					<span class="bar"></span>
					<span class="bar"></span>
					<span class="bar"></span>
				</div>

				<div class="main-nav-container canvas-menu-wrapper" id="mega-menu-wrap">

					<div class="mobile-menu-header">
						<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
							<?php if (! empty($mobile_logo['url'])) { ?>
								<img <?php if (! empty($mobile_retina_logo['url'])) {
									echo 'srcset="' . esc_attr($mobile_retina_logo['url']) . ' 2x"';
								} ?> src="<?php echo esc_url($mobile_logo['url']); ?>" alt="<?php esc_attr(bloginfo('name')); ?>" class="main-logo" />
							<?php } else { ?>
								<h3><?php bloginfo('name'); ?></h3>
							<?php } ?>
						</a>

						<div class="close-menu page-close-main-menu" id="page-close-main-menu">
							<i class="ti-close"></i>
						</div>
					</div>
					<!-- /.mobile-menu-header -->

					<div class="menu-wrapper">
						<?php if (has_nav_menu('primary')) {
							wp_nav_menu(
								array(
									'theme_location' => 'primary',
									'menu_class'		 => 'site-main-menu',
									'fallback_cb'		 => '',
									'walker'			 => new _ThemeName_Main_Nav_Walker(),
								)
							);
						} else {
							echo '<ul class="add-menu clearfix"><li><a target="_blank" href="' . esc_url(admin_url('nav-menus.php')) . '">' . esc_html__('Add Menu', '_themename') . '</a></li></ul>';
						}

						// Include the right navigation section
						get_template_part('template-parts/header/partials/nav-right');
						?>
					</div>
					<!-- /.main-menu -->
				</div><!-- #menu-wrapper -->
			</nav><!-- #site-navigation -->
		</div><!-- /.header-inner -->
	</div><!-- /.container -->
</header><!-- #masthead -->