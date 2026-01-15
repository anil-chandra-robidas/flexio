<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

if (!class_exists('WooCommerce_Initialize')) {

	/**
	 * Initializes WooCommerce customizations for the Saasiva theme.
	 */
	class WooCommerce_Initialize
	{

		private static $instance = null;

		public static function get_instance()
		{
			if (null == self::$instance) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor to hook into WooCommerce initialization.
		 */
		public function __construct()
		{
			add_action('after_setup_theme', array($this, 'add_woocommerce_support'));
			add_action('woocommerce_init', array($this, 'init'));
		}

		/**
		 * Initializes WooCommerce-related hooks and filters.
		 */
		public function init()
		{

			add_action('woocommerce_before_main_content', array($this, 'remove_sidebar'), 5);

			// Product loop button container
			add_action('woocommerce_after_shop_loop_item', array($this, 'render_button_container_start'), 7);
			add_action('woocommerce_after_shop_loop_item', array($this, 'render_button_container_end'), 30);

			// AJAX cart count update
			add_filter('woocommerce_add_to_cart_fragments', array($this, 'update_cart_count_fragment'));

			// Hide Sidebar on product pages and archive pages
//			add_action('woocommerce_before_main_content', array($this, 'maybe_remove_sidebar'), 5);


			// Breadcrumbs Remove
			remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0);

			// Product Columns
			add_filter('loop_shop_columns', function () {
				return (int) _themename_option('shop_column'); // Set the number of columns to 3
			});

			// Product Per Page
			add_filter('loop_shop_per_page', function () {
				return (int) _themename_option('shop_per_page'); // Set the number of products per page to 12
			});

            // Post Per Page for related product
           add_filter('woocommerce_related_products_args', function ($args) {
             $args['posts_per_page'] = (int) _themename_option('shop_per_page', 4); // Default to 4 if not set
             return $args;
           });

			add_action('woocommerce_single_product_summary', [$this, 'quantity_wrapper_open'], 21);
			// quantity wrapper end
			add_action('woocommerce_single_product_summary', [$this, 'quantity_wrapper_close'], 35);

			// Shipping Delivery Time
			add_action('woocommerce_single_product_summary', [$this, 'payment_options'], 35);

			// Hide Product Category from Single Product
			remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);

			// Rating hide from product loop
			remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);

			// Add Custom Tabs for only shipping
			add_filter('woocommerce_product_tabs', function ($tabs) {
				$tabs['shipping_policy'] = array(
					'title' => __('Shipping & Return', '_themename'),
					'priority' => 20,
					'callback' => [$this, 'saasiva_shipping_policy_tab_content'],
				);

				return $tabs;
			}, 98);

			add_filter('woocommerce_product_tabs', [$this, 'modify_description_tab_with_slider'], 90);

			$show_gallery_icon = _themename_option('show_gallery_icon', 'true');
			if ($show_gallery_icon) {
				add_filter('woocommerce_single_product_carousel_options', [$this, '_themename_woo_flexslider_options']);
			}

			add_filter('woocommerce_output_related_products_args', [$this, '_themename_related_products_columns']);
            // _themename_related_products_count
//            add_filter('woocommerce_output_related_products_args', [$this, '_themename_related_products_count']);
			$show_tab_content_heading = _themename_option('show_tab_content_heading', true);

			if (!$show_tab_content_heading) {
				add_filter('woocommerce_product_description_heading', '__return_null');
			}

            // Add Banner Image in Shop page after page title
            add_action('woocommerce_archive_description', function () {
                $banner_image = _themename_option('wc-archive-banner-image');
                if (!empty($banner_image['url'])) {
                    echo '<div class="tc-shop-page-banner">';
                    echo '<img src="' . esc_url($banner_image['url']) . '" alt="' . esc_attr($banner_image['alt']) . '">';
                    echo '</div>';
                }
            }, 100);
		}

		/**
		 * Adds WooCommerce theme support.
		 */
		public function add_woocommerce_support()
		{
			add_theme_support('woocommerce');
			//			add_theme_support('wc-product-gallery-zoom');
			//			add_theme_support('wc-product-gallery-lightbox');
			add_theme_support('wc-product-gallery-slider');
		}

		/**
		 * Removes the sidebar on shop and archive product pages.
		 */
		public function maybe_remove_sidebar()
		{
			if (is_shop() || is_product_category() || is_product_tag()) {
				remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
			}
		}

		/**
		 * Outputs the opening HTML tag for the product button container.
		 */
		public function render_button_container_start()
		{
			echo '<div class="tc-product-item__button-container">';
		}

		/**
		 * Outputs the closing HTML tag for the product button container.
		 */
		public function render_button_container_end()
		{
			echo '</div>';
		}

		/**
		 * Updates the AJAX fragment for the cart counter.
		 * @param  array  $fragments  The fragments to update.
		 * @return array Updated fragments.
		 */
		public function update_cart_count_fragment($fragments)
		{
			ob_start();
?>
			<span class="cart-counter counter">
				<?php echo esc_html(WC()->cart->get_cart_contents_count()); ?>
			</span>
		<?php
			$fragments['span.cart-counter.counter'] = ob_get_clean();
			return $fragments;
		}

		/**
		 *  Removes the sidebar on product pages and archive pages.
		 */
		public function remove_sidebar()
		{
			if (is_product() || is_product_category() || is_product_tag()) {
				remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
			}

			if (is_cart() || is_checkout()) {
				remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
			}
		}


		public function quantity_wrapper_open()
		{
			echo '<div class="quantity-wrapper">';
			echo '<h4 class="quantity-wrapper__title">' . esc_html__('Quantity:', '_themename') . '</h4>';
		}


		public function quantity_wrapper_close()
		{
			echo '</div>';
		}

		public function saasiva_share_buttons()
		{
			// Add your custom share buttons here
			echo '<div class="share-buttons">';
			echo '<a href="#" class="share-button">Share on Facebook</a>';
			echo '<a href="#" class="share-button">Share on Twitter</a>';
			echo '</div>';
		}

		// Estimated Delivery Time
		public function payment_options()
		{
			$show_delivery_time = _themename_option('show_delivery_time', true);
			$show_return_policy = _themename_option('show_return_policy', 'true');
			$delivery_time = _themename_option('wc_delivery_time_text', '5-7 Working days');
			$return_policy = _themename_option('wc_return_policy_text');
			$payment_logo = _themename_option('payment_methods_logo');
			$payment_title = _themename_option('payment_title');
			$show_payment_methods_logo = _themename_option('show_payment_methods_logo');


		?>
			<ul class="tc-product__aditional-info">
				<?php if (!empty($delivery_time) && $show_return_policy) : ?>
					<li class="tc-product__aditional-info-item">
						<span class="tc-product__aditional-info-title">
							<?php esc_html_e('Estimated Delivery:', '_themename'); ?>
						</span>
						<span class="tc-product__aditional-info-value">
							<?php echo esc_html($delivery_time); ?>
						</span>
					</li>
				<?php endif; ?>

				<?php if (!empty($return_policy) && $show_delivery_time) : ?>
					<li class="tc-product__aditional-info-item">
						<span class="tc-product__aditional-info-title">
							<?php esc_html_e('Free Shipping & Returns:', '_themename'); ?>
						</span>
						<span class="tc-product__aditional-info-value">
							<?php echo esc_html($return_policy); ?>
						</span>
					</li>
				<?php endif; ?>
			</ul>
			<!-- /.tc-product__adisional-info -->

			<?php if (! empty($show_payment_methods_logo) && $show_payment_methods_logo) : ?>
				<div class="tc-product__payment-options">
					<p><?php echo esc_html($payment_title) ?></p>

					<?php if (!empty($payment_logo['url'])) {
						echo '<div class="tc-product__payment-options-logo"><img src="' . esc_url($payment_logo['url']) . '" alt="' . esc_attr($payment_title) . '"></div>';
					} ?>
				</div>
				<!-- /.tc-product__payment-options -->

			<?php endif;
		}

		// Add custom content for the shipping policy tab
		public function saasiva_shipping_policy_tab_content()
		{

			$meta = get_post_meta(get_the_ID(), '_tc_product_options', true);
			$shipping_policy = isset($meta['shipping_returns_tab_content']) ? $meta['shipping_returns_tab_content'] : '';

			// Check if the shipping policy content is empty
			if (empty($shipping_policy)) {
				return;
			}

			echo '<h2>' . esc_html__('Shipping & Return', '_themename') . '</h2>';
			echo '<div>' . wp_kses($shipping_policy, true) . '</div>';
		}

		public function modify_description_tab_with_slider($tabs)
		{
			$tabs['description']['callback'] = [$this, 'custom_description_with_slider'];

			return $tabs;
		}

		public function custom_description_with_slider()
		{
			global $post;
			$meta = get_post_meta(get_the_ID(), '_tc_product_options', true);
            $description_slider = [];
            if (is_array($meta) && isset($meta['image_slider'])) {
                $description_slider = $meta['image_slider'];
            }

			// Display original description
			echo '<div class="product-description">';
			echo apply_filters('the_content', $post->post_content);
			echo '</div>';

			// Add slider below description
			?>
			<div class="swiper product-description-slider">
				<div class="swiper-wrapper">
					<?php foreach ($description_slider as $slider) : ?>
						<div class="swiper-slide"><img src="<?php echo esc_url($slider['slider_image']['url']) ?>" alt=""></div>
					<?php endforeach; ?>
				</div>

				<div class="product-des-prev"><i class="feather-chevron-left"></i></div>
				<div class="product-des-next"><i class="feather-chevron-right"></i></div>
			</div>
<?php
		}


		//Enable gallery arrow icon
		function  _themename_woo_flexslider_options($options)
		{
			$options['directionNav'] = true;
			return $options;
		}

		//Related product column
		function _themename_related_products_columns($args)
		{
			$column = _themename_option('related_column');
            $count = _themename_option('related_product_count');
			$args['columns'] = isset($column) ? $column : 4; // Change '4' to the desired number of columns
            $args['posts_per_page'] = isset($count) ? $count : 4;
			return $args;
		}

        // Related products count
        function _themename_related_products_count($count)
        {
            $count = _themename_option('related_product_count');
            return $count;
        }
	}

	// Initialize the class.
	WooCommerce_Initialize::get_instance();
}
