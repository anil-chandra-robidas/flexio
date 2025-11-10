<?php
/**
 * The template for displaying product content in the single-product.php template
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 * @hooked woocommerce_output_all_notices - 10
 */
do_action('woocommerce_before_single_product');

echo '</div>';

if (post_password_required()) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}

$meta = get_post_meta(get_the_ID(), '_tc_product_options', true);


?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('', $product); ?>>

    <div class="container">
        <div class="row">
			<?php
			/**
			 * Hook: woocommerce_before_single_product_summary.
			 * @hooked woocommerce_show_product_sale_flash - 10
			 * @hooked woocommerce_show_product_images - 20
			 */
			do_action('woocommerce_before_single_product_summary');
			?>

            <div class="col-md-6">
                <div class="summary entry-summary">
                    <?php
                    /**
                     * Hook: woocommerce_single_product_summary.
                     * @hooked woocommerce_template_single_title - 5
                     * @hooked woocommerce_template_single_rating - 10
                     * @hooked woocommerce_template_single_price - 10
                     * @hooked woocommerce_template_single_excerpt - 20
                     * @hooked woocommerce_template_single_add_to_cart - 30
                     * @hooked woocommerce_template_single_meta - 40
                     * @hooked woocommerce_template_single_sharing - 50
                     * @hooked WC_Structured_Data::generate_product_data() - 60
                     */
                    do_action('woocommerce_single_product_summary');
                    ?>
                </div>
            </div>
        </div>
    </div>

    <?php if( !empty($meta['marque-text-list'])) : ?>
        <section class="bc-text-marque">

            <div class="marquee-text">
                <div class="marquee__text-inner style--two" data-initial-direction="right" data-duration="60" data-scrolling-change="false">
                    <?php foreach ( $meta['marque-text-list'] as $item ) {  ?>
                        <div class="marquee__text-part" data-text="<?php echo esc_attr($item['marque_text']) ?>">
                            <?php if ( ! empty( $item['marque_text'] ) ) : ?>
                                <?php echo esc_html($item['marque_text']); ?>
                            <?php endif; ?>

    <!--					    --><?php //if( $settings['separator_icon_enable'] === 'yes') : ?>

                                <span class="arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M0 0C6.7622 6.29361 17.2378 6.29361 24 0C17.7064 6.7622 17.7064 17.2378 24 24C17.2378 17.7064 6.7622 17.7064 0 24C6.29361 17.2378 6.29361 6.7622 0 0Z" fill="#ED0202" fill-opacity="0.32"/>
                                    </svg>
                                </span>
    <!--					    --><?php //endif; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>

        </section>
        <!-- /.bc-text-marque -->
    <?php endif; ?>


	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
	do_action('woocommerce_after_single_product_summary');
	?>


</div>

<?php do_action('woocommerce_after_single_product'); ?>
