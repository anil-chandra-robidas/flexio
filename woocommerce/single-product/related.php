<?php

/**
 * Related Products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/related.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.6.0
 */

if (! defined('ABSPATH')) {
	exit;
}

$show_related_products = _themename_option('wc_single_related_post');

if ($related_products && $show_related_products) : ?>

	<section class="related-product-section products">
		<div class="container">

			<?php
            $related_title = _themename_option('wc_related_title');
			$heading = apply_filters('woocommerce_product_related_products_heading', $related_title);

			if ($heading) :
			?>
				<h2 class="bc-product-related-title"><?php echo esc_html($heading); ?></h2>
			<?php endif; ?>
			<?php woocommerce_product_loop_start(); ?>

			<?php foreach ($related_products as $related_product) : ?>

				<?php
				$post_object = get_post($related_product->get_id());

				setup_postdata($GLOBALS['post'] = $post_object); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found

				wc_get_template_part('content', 'product');
				?>

			<?php endforeach; ?>

			<?php woocommerce_product_loop_end(); ?>
		</div>
	</section>
<?php
endif;

wp_reset_postdata();
