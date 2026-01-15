<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woo.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;


$layout = _themename_option('archive_sidebar_layout');


$sidebar   = _ThemeName_Theme_Helper::render_sidebars( 'shop' );
$row_class = $sidebar['row_class'];
$column    = $sidebar['column'];

//var_dump($sidebar);

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );

$banner_promo_image = _themename_option('wc-archive-banner-image');

//$archive_sidebar_layout = _themename_option('archive_sidebar_layout');

?>

	<header class="woocommerce-products-header">
		<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
			<h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
		<?php endif; ?>

		<?php
		/**
		 * Hook: woocommerce_archive_description.
		 *
		 * @hooked woocommerce_taxonomy_archive_description - 10
		 * @hooked woocommerce_product_archive_description - 10
		 */
		do_action( 'woocommerce_archive_description' );
		?>
	</header>

	<section class="dmt-product-archive">
		<div class="container">
			<div class="row main-archive-product <?php echo apply_filters( 'saasiva_shop_row_class', $row_class ); ?>">

				<div class="col-lg-<?php echo apply_filters( 'saasiva_column_class', $column ); ?>">

						<?php if ( woocommerce_product_loop() ) { ?>

							<div class="dmt-product-archive-header">
								<?php
								/**
								 * Hook: woocommerce_before_shop_loop.
								 *
								 * @hooked woocommerce_output_all_notices - 10
								 * @hooked woocommerce_result_count - 20
								 * @hooked woocommerce_catalog_ordering - 30
								 */
								do_action( 'woocommerce_before_shop_loop' );
								?>
							</div>

							<?php
							do_action( 'dmt_woocommerce_product_filter_result');
						}

						woocommerce_product_loop_start(); ?>

						<?php while ( have_posts() ) : the_post(); ?>
							<?php wc_get_template_part( 'content', 'product' ); ?>
						<?php endwhile; ?>

						<?php woocommerce_product_loop_end(); ?>

						<div class="dmt-top-bar bottom text-center">
							<?php do_action( 'woocommerce_after_shop_loop' ); ?>
						</div>

					</div>


						<?php echo ( isset( $sidebar['content'] ) && ! empty( $sidebar['content'] ) ) ? $sidebar['content'] : ''; ?>

				</div>
			</div>
	</section>

<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );