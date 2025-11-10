<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
/**
 * Site Footer Template
 *
 * @package _themename
 * @developer _themename Teams
 */
$is_show_footer = '';
$is_show_cursor = '';
$is_show_footer = _themename_meta_option(_themename_get_the_id(), '_rat_show_footer', 'default', 'is_show_footer', 'show');
$is_show_cursor = _themename_meta_option(_themename_get_the_id(), '_rat_is_cursor_show', 'default', 'is_cursor_show', 'show');

if ($is_show_footer != 'show') {
	return;
}

$footer_dark_light = _themename_option('footer_color', 'footer_dark');

?>

<footer class="site-footer <?php echo esc_attr($footer_dark_light); ?>">

	<?php if (array_filter(range(1, 5), fn($i) => is_active_sidebar('footer_column_' . $i))) : ?>
		<div class="footer-widget-wrapper">
			<div class="container">
				<aside class="row">
					<?php foreach (range(1, 5) as $i):
						$area_display[] = get_theme_mod("_themename_widget_area_{$i}_display", true);
						$area_1_column = get_theme_mod("_themename_widget_area_{$i}_column", 'col-lg-3');
					?>
						<div class="widget-area-<?php echo esc_attr($i); ?> col-sm-6 <?php echo esc_attr($area_1_column); ?>">
							<?php if (is_active_sidebar("footer_column_{$i}") && $area_1_column):
								dynamic_sidebar("footer_column_{$i}");
							endif; ?>
						</div>
					<?php endforeach; ?>
				</aside>
			</div>
		</div>
	<?php endif; ?>

	<?php get_template_part('template-parts/footer/partials/footer', 'copyright'); ?>

</footer>