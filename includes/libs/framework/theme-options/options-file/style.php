<?php
CSF::createSection($prefix, array(
	'title'  => esc_html__('Style', '_themename'),
	'icon'   => 'fa fa-paint-brush',
	'fields' => array(

		array(
			'id'    => 'body_style',
			'type'  => 'tabbed',
			'title' => __('Page Header Settings', '_themename'),
			'tabs'  => array(
				// Body Style
				array(
					'title'  => 'Body',
					'fields' => array(

						// Body Background
						array(
							'id'     => 'body_background',
							'type'   => 'background',
							'title'  => esc_html__('Body Background', '_themename'),
							'output' => 'body',
						),

						// Body Font
						array(
							'id'      => 'body-font',
							'type'    => 'typography',
							'color'  => false,
							'title'   => esc_html__('Body', '_themename'),
							'output'  => 'body',
							'default' => array(
								'unit' => 'px',
								'type' => 'google',
							),
						),

						// Body Color
						array(
							'id'     => 'body-color',
							'type'   => 'color',
							'title'  => esc_html__('Body Color', '_themename'),
							'output' => 'body, .comment-list .comment-meta-wrapper .comment-meta, .comment-respond .comment-notes, .comment-respond .logged-in-as, p.has-drop-cap:first-letter',
						),

						// Subheading Title
						array(
							'id'      => 'subheading-title',
							'type'    => 'typography',
							'title'   => esc_html__('Subheading Title', '_themename'),
							'output'  => '.comment-list .comment .comment-body .comment_info .comment_author_says',
							'default' => array(
								'unit' => 'px',
								'type' => 'google',
							),
						),

						// Link Color
						array(
							'id'     => 'body-link-color',
							'type'   => 'link_color',
							'title'  => esc_html__('Link Color', '_themename'),
							'output' => 'a, .widget .wp-block-latest-posts li > a',
						),

						// Primary Color
						array(
							'id'     => 'primary_color',
							'type'   => 'color',
							'title'  => esc_html__('Primary Color', '_themename'),
							'desc'   => esc_html__('Main Color Scheme', '_themename'),
							'output' => array(
								'color' => 'a:hover, a:focus, a:active, .bc-btn:hover, .bc-btn.btn-outline, .play-button:hover, .play-button:hover i, .saasiva-icon-box__title a:hover, #saasiva-tabs-nav li.active .tab-name,
									.post-meta li i, .post-meta li a:hover,.post-grid .blog-content .author-simple a:hover, .site-footer.footer_light .site-info .copyright p a:hover, .saasiva-faq-list i, .quantity .minus-button, .quantity .plus-button,
									.saasiva-process-box.style-one .saasiva-process_step, .section-heading .subtitle, .saasiva-pricing__title, .saasiva-faq-list__number, .banner.banner--two .banner__btns .banner-btn.btn-outline,
									.saasiva-vision-wrapper .slider-control > div, .saasiva-icon-box__icon-container, .saasiva-process-box.style-two .icon-container, .saasiva-process-box.style-two .saasiva-process_step,
									button, input[type=button], input[type=reset], input[type=submit]:hover, .content-tab-contents .read-more-link, .saasiva-process-box.style-three .icon-container, .saasiva-countdown__number, 
									.saasiva-icon-box__button:not(.bc-btn):hover, .blog-post-list .post-meta-wrapper .post-meta i, .blog-post-list .post-meta-wrapper .post-meta a:hover,.blog-post-list .post-meta-wrapper .post-meta a:hover,
									.widget ul li a:hover, .blog-post-list .entry-title a:hover, .post-single .post-meta li .author a:hover, .single-post-nav:hover .post-title, .related-post .post-footer-meta li a:hover, .comment-form #submit:hover,
									.related-post .post-footer-meta li i, .comment-form #submit:hover, 	.faq_content.card.active.card-header.btn:after, a, .widget .wp-block-latest-posts li > a:hover, .comment-list .comment .comment-body .comment-reply-link, .site-footer .site-info .copyright p a:hover,
									.job-info-items li i, .bc-scroll-top-icon, .sidebar .widget ul.wp-block-categories li a:hover, .sidebar .widget ul.wp-block-archives li a:hover, .sidebar .widget ul:not(.wp-block-latest-posts) li a:hover, 
									.sidebar .widget.widget_archive ul.wp-block-categories li a:hover, .sidebar .widget.widget_archive ul.wp-block-archives li a:hover, .sidebar .widget.widget_archive ul:not(.wp-block-latest-posts) li a:hover, .single-product .product .summary .quantity-wrapper .quantity .minus-button, .single-product .product .summary .quantity-wrapper .quantity .plus-button',

								'background-color'  => '.bc-btn, .bc-btn.btn-outline:hover, .saasiva-view-stacked .saasiva-icon-box__icon-container, .saasiva-pricing__feature-list li .bullet,
									.banner.banner--two .banner__btns .banner-btn.btn-outline:hover, .site-footer.footer_light .footer-social-link li a:hover, .banner__newsletter-form .newsletter-submit,
									.saasiva-vision-wrapper .slider-control > div:hover, .saasiva-pricing-list__feature li i, button, input[type=button], input[type=reset], input[type=submit],
									#content-tabs-nav li.active a, .saasiva-process-box.style-three:hover .icon-container, .wp-block-search .wp-block-search__button, .blog-post-list .meta-category-wrapper a,
									.blog-post-list .meta-category-wrapper a:hover, .sidebar .widget-title:after, .sidebar h2:after, .sidebar h3:after, .sidebar h4:after, .sidebar h5:after, .sidebar h6:after,
									.wp-block-tag-cloud a:hover, .tagcloud a:hover, .single-post-nav:hover i, 	.process-box-wrapper.row.col-lg-3:not(:nth-child(4)) folicrave-process-box.style-three:after,
									.newsletter-form.newsletter-submit, #post-pagination .page-numbers li a.current,
									 .product-des-prev:hover, .product-des-next:hover, .bc-btn.btn-dark:not(.btn-outline)',

								'border-color'      => '.bc-btn, .bc-btn.btn-outline, .bc-btn.btn-outline:hover, .banner.banner--two .banner__btns .banner-btn.btn-outline, .site-footer.footer_light .footer-social-link li a:hover,
									button, input[type=button], input[type=reset], input[type=submit], #content-tabs-nav li.active a, .saasiva-process-box.style-three:hover .icon-container, .single-post-nav:hover i,
									.process-box-wrapper .row .col-lg-3:not(:nth-child(4)) .saasiva-process-box.style-three:after, .newsletter-form .newsletter-submit, input:not([type=checkbox]):not([type=submit]):focus, textarea:focus,
									 .comment-form #submit:hover, blockquote, .wp-block-quote, .comment-form #submit, .saasiva-process-box.style-one:hover .icon-container, .comment-form #submit:hover',
								'background'        => '.woocommerce span.onsale, .comment-form #submit',

								'border-left-color' => '.blockquote, .wp-block-quote',
								'stroke'            => '.border-wrap .st17, .bc-scroll-top > svg.progress-circle path',
								'fill' => '.bc-scroll-top-icon svg path fill, a, .comment-list .comment .comment-body .comment-reply-link svg path, .bc-btn.btn-outline svg path, .comment-form #submit:hover svg path'
							),
						),

						// Secondary Color
						array(
							'id'     => 'secondary_color',
							'type'   => 'color',
							'title'  => esc_html__('Secondary Color', '_themename'),
							'desc'   => esc_html__('Secondary Color Scheme', '_themename'),
							'output' => array(
								'color'             => '.site-header .main-navigation ul li a:hover, .site-header .main-navigation ul li a:focus, .site-header .main-navigation ul li a:active, .site-header .main-navigation ul li.current-menu-item > a,
									.site-header .main-navigation ul li.current-menu-ancestor > a, .site-header .main-navigation ul li.current_page_item > a, .site-header .main-navigation ul li.current_page_ancestor > a,
									.site-header .main-navigation ul li.menu-item-has-children > a:after, .site-header .main-navigation ul li.menu-item-has-children > a:before, .site-header .main-navigation ul li.menu-item-has-children > a:hover:after,
									.site-header .main-navigation ul li.menu-item-has-children > a:hover:before, .site-header .main-navigation ul li.menu-item-has-children > a:focus:after, .site-header .main-navigation ul li.menu-item-has-children > a:focus:before,
									.site-header .main-navigation ul li.menu-item-has-children > a:active:after, .site-header .main-navigation ul li.menu-item-has-children > a:active:before',
								'background-color'  => '.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three)',
								'border-color'      => '.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three)',
								'border-left-color' => '.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three) header.site-header--transparent.header-style-two:not(.header-style-three) #masthead:not(.header-style-three)',
								'stroke'            => '.border-wrap .st18'
							),
						),

					)
				),

				// Heading Style
				array(
					'title'  => __('Heading', '_themename'),
					'fields' => array(

						array(
							'id'      => 'heading-h1',
							'type'    => 'typography',
							'title'   => esc_html__('Heading H1', '_themename'),
							'output'  => 'h1',
							'default' => array(
								'unit' => 'px',
								'type' => 'google',
							),
						),
						array(
							'id'      => 'heading-h2',
							'type'    => 'typography',
							'title'   => esc_html__('Heading H2', '_themename'),
							'output'  => 'h2',
							'default' => array(
								'unit' => 'px',
								'type' => 'google',
							),
						),
						array(
							'id'      => 'heading-h3',
							'type'    => 'typography',
							'title'   => esc_html__('Heading H3', '_themename'),
							'output'  => 'h3, .comment-respond .comment-reply-title, .tag-title',
							'default' => array(
								'unit' => 'px',
								'type' => 'google',
							),
						),
						array(
							'id'      => 'heading-h4',
							'type'    => 'typography',
							'title'   => esc_html__('Heading H4', '_themename'),
							'output'  => 'h4',
							'default' => array(
								'unit' => 'px',
								'type' => 'google',
							),
						),
						array(
							'id'      => 'heading-h5',
							'type'    => 'typography',
							'title'   => esc_html__('Heading H5', '_themename'),
							'output'  => 'h5',
							'default' => array(
								'unit' => 'px',
								'type' => 'google',
							),
						),

						array(
							'id'      => 'heading-h6',
							'type'    => 'typography',
							'title'   => esc_html__('Heading H6', '_themename'),
							'output'  => 'h6',
							'default' => array(
								'unit' => 'px',
								'type' => 'google',
							),
						),

					)
				),

				// Button Style
				array(
					'title'  => __('Button', '_themename'),
					'fields' => array(
						// Text Color

						// Link Color
						//						array(
						//							'id'     => 'link-color',
						//							'type'   => 'link_color',
						//							'title'  => esc_html__('Button Color', '_themename'),
						//							'output' => '.bc-btn, .bc-btn-plain, .bc-btn-outline, .bc-btn i .bc-btn-plain i, .bc-btn.btn-dark:not(.btn-outline), button:not(.from_btn, .post-like-toggle-btn), .woocommerce .bc-product-item .add_to_cart_button, .woocommerce .bc-product-item .product_type_grouped',
						//						),

						array(
							'id'     => 'button-text-color',
							'type'   => 'color',
							'title'  => esc_html__('Text Color', '_themename'),
							'output' => [
								'color' => '.bc-btn, .bc-btn-plain, .bc-btn-outline, .bc-btn i .bc-btn-plain i, .bc-btn.btn-dark:not(.btn-outline), button:not(.from_btn, .post-like-toggle-btn), .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt, .single-product .yith-wcwl-add-to-wishlist-button,
								.woocommerce .bc-product-item .add_to_cart_button, .woocommerce .bc-product-item .product_type_grouped, .yith-wcwl-add-to-wishlist-button, .comment-form .form-submit #submit',
								'fill'  => '.bc-btn svg path, .bc-btn-plain svg path, .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt, .single-product .product .cart .single_add_to_cart_button .cart-icon svg path, .woocommerce .bc-product-item .add_to_cart_button svg path,
								 .woocommerce .bc-product-item .product_type_grouped svg path, .yith-wcwl-add-to-wishlist-button svg path, .comment-form #submit svg path',
							],
						),

						// Hover Text Color
						array(
							'id'     => 'button-hover-text-color',
							'type'   => 'color',
							'title'  => esc_html__('Hover Text Color', '_themename'),
							'output' => [
								'color' => '.bc-btn:hover, .bc-btn-plain:hover, .bc-btn:hover i .bc-btn-plain:hover i, button:not(.from_btn, .post-like-toggle-btn), .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt, .single-product .yith-wcwl-add-to-wishlist-button:hover,
								.woocommerce .bc-product-item .add_to_cart_button:hover, .woocommerce .bc-product-item .product_type_grouped:hover, .yith-wcwl-add-to-wishlist-button:hover, .comment-form .form-submit #submit:hover',
								'fill'  => '.bc-btn:hover svg path, .bc-btn-plain:hover svg path, .single-product .yith-wcwl-add-to-wishlist-button:hover, .woocommerce .bc-product-item .add_to_cart_button:hover, .woocommerce .bc-product-item .product_type_grouped:hover .woocommerce .bc-product-item .add_to_cart_button:hover svg path, 
								.woocommerce .bc-product-item .product_type_grouped:hover svg path, .yith-wcwl-add-to-wishlist-button:hover svg path, a.yith-wcwl-add-to-wishlist-button--anchor svg path, .comment-form #submit:hover svg path',
							],
						),

						// Background Color
						array(
							'id'     => 'button-bg-color',
							'type'   => 'color',
							'title'  => esc_html__('Background Color', '_themename'),
							'output' => [
								'background-color' => '.bc-btn, .bc-btn-plain, .bc-btn.btn-dark:not(.btn-outline), .comment-form #submit',
							]
						),

						// BG Secondary Color
						array(
							'id'     => 'button-bg-secondary-color',
							'type'   => 'color',
							'title'  => esc_html__('Background Secondary Color', '_themename'),
							'output' => [
								'background-color' => '.single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt, .single-product .yith-wcwl-add-to-wishlist-button,
								.woocommerce .bc-product-item .add_to_cart_button, .woocommerce .bc-product-item .product_type_grouped, .yith-wcwl-add-to-wishlist-button, .comment-form #submit'
							]
						),

						// Hover Background Color
						array(
							'id'     => 'button-hover-bg-color',
							'type'   => 'color',
							'title'  => esc_html__('Hover Background Color', '_themename'),
							'output' => [
								'background-color' => '.bc-btn:hover, .bc-btn.btn-dark:hover, .wp-block-search .wp-block-search__button:hover, .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt:hover, .single-product .yith-wcwl-add-to-wishlist-button:hover,
								.woocommerce .bc-product-item .add_to_cart_button:hover, .woocommerce .bc-product-item .product_type_grouped:hover, .yith-wcwl-add-to-wishlist-button:hover, .comment-form #submit:hover',
							]
						),


						// Border
						array(
							'id'     => 'button-border',
							'type'   => 'border',
							'title'  => 'Border',
							'output' => array(
								'border-color' => '.bc-btn, .bc-btn.btn-outline, .bc-btn.btn-dark .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt,
								.woocommerce .bc-product-item .add_to_cart_button, .woocommerce .bc-product-item .product_type_grouped, .yith-wcwl-add-to-wishlist-button, .single-product .yith-wcwl-add-to-wishlist-button,
								.single-product .product .cart .single_add_to_cart_button, .comment-form #submit',
							),
						),

						// Hover Border Color
						array(
							'id'     => 'button-hover-border-color',
							'type'   => 'color',
							'title'  => esc_html__('Hover Border Color', '_themename'),
							'output' => [
								'border-color' => '.bc-btn:hover, .bc-btn.btn-outline:hover, .bc-btn.btn-dark:hover, .single-product.woocommerce:where(body:not(.woocommerce-block-theme-has-button-styles)) button.button.alt:hover,
								.woocommerce .bc-product-item .add_to_cart_button:hover, .woocommerce .bc-product-item .product_type_grouped:hover, .yith-wcwl-add-to-wishlist-button:hover, .woocommerce .bc-product-item .add_to_cart_button:hover, .woocommerce .bc-product-item .product_type_grouped:hover, .single-product .yith-wcwl-add-to-wishlist-button:hover, .comment-form #submit:hover',
							]
						),

						// Border Radius
						array(
							'id'      => 'button_border_radius',
							'type'    => 'spacing',
							'title'   => esc_html__('Button Border Radius', '_themename'),
							'output_mode' => 'border-radius',
							'output'  => array(
								'border-radius' => '.bc-btn, .bc-btn.btn-outline, .comment-form #submit, button:not(.from_btn, .woocommerce div.product form.cart .button,  .post-like-toggle-btn), .yith-wcwl-add-to-wishlist-button.yith-wcwl-add-to-wishlist-button--single.yith-wcwl-add-to-wishlist-button--anchor,
								.single-product .product .cart .single_add_to_cart_button, .woocommerce .bc-product-item .add_to_cart_button, .woocommerce .bc-product-item .product_type_grouped, .woocommerce .bc-product-item .add_to_cart_button, .woocommerce .bc-product-item .product_type_grouped, .woocommerce .bc-product-item--two a.button, .single-product .yith-wcwl-add-to-wishlist-button,
								.yith-wcwl-add-to-wishlist-button, .comment-form #submit'
							)
						),

						// Padding
						array(
							'id'          => 'button-padding',
							'type'        => 'spacing',
							'title'       => __('Padding', '_themename'),
							'output'      => '.bc-btn',
							'output_mode' => 'padding',
							'default'     => array(
								'unit' => 'px',
							),
						),

						// Border Radius
						array(
							'id'      => 'button-border-radius',
							'type'    => 'slider',
							'title'   => esc_html__('Button Border Radius', '_themename'),
							'min'     => 0,
							'max'     => 50,
							'step'    => 1,
							'unit'    => 'px',
							'output'  => array(
								'border-radius' => '.bc-btn, .bc-btn.btn-outline, .comment-form #submit',
							),
						),

						array(
							'type'    => 'subheading',
							'content' => esc_html__('Link Color Style', '_themename'),
						),

						// Link Color
						array(
							'id'     => 'link-color',
							'type'   => 'color',
							'title'  => esc_html__('Link Color', '_themename'),
							'output' => ' a',
						),

						// Link Hover Color
						array(
							'id'     => 'link-hover-color',
							'type'   => 'color',
							'title'  => esc_html__('Link Hover Color', '_themename'),
							'output' => ' a:hover, a:focus, a:active',
						),
					)
				),

				// Form Style
				array(
					'title'  => __('Form', '_themename'),
					'fields' => array(

						// Form Fields Style
						array(
							'id'                 => 'input_field_typography',
							'type'               => 'typography',
							'title'              => __('Form Typography', '_themename'),
							'desc'               => __('Set the typography for the comment form fields.', '_themename'),
							'color'              => true,
							'unit'               => 'px',
							'line_height_unit'   => 'em',
							'output'             => array(
								'.input:not([type=checkbox], [type=radio], [type=submit]), textarea',
							),
						),

						array(
							'id'      => 'input_field_placeholder_color',
							'type'    => 'color',
							'title'   => esc_html__('Placeholder Color', '_themename'),
							'desc'    => esc_html__('Set the placeholder color for the single post.', '_themename'),
							'output'  => array(
								'color' => 'input:not([type=checkbox]):not([type=radio]):not([type=submit])::placeholder, textarea::placeholder',
							),
						),

						array(
							'id'      => 'input_field_background_color',
							'type'    => 'color',
							'title'   => esc_html__('Background Color', '_themename'),
							'desc'    => esc_html__('Set the background color for the single post.', '_themename'),
							'output'  => array(
								'background-color' => '.input:not([type=checkbox]):not([type=radio]):not([type=submit]):focus, textarea:focus',
							),
						),

						array(
							'id'      => 'input_field_focus_background_color',
							'type'    => 'color',
							'title'   => esc_html__('Focus Background Color', '_themename'),
							'desc'    => esc_html__('Set the background color for the single post on focus.', '_themename'),
							'output'  => array(
								'background-color' => '.input:not([type=checkbox]):not([type=radio]):not([type=submit]):focus, textarea:focus',
							),
						),

						array(
							'id'      => 'input_field_border_color',
							'type'    => 'color',
							'title'   => esc_html__('Border Color', '_themename'),
							'desc'    => esc_html__('Set the border color for the single post.', '_themename'),
							'output'  => array(
								'border-color' => 'input:not([type=checkbox]):not([type=radio]):not([type=submit]), textarea',
							),
						),

						array(
							'id'      => 'input_field_focus_border_color',
							'type'    => 'color',
							'title'   => esc_html__('Focus Border Color', '_themename'),
							'desc'    => esc_html__('Set the border color for the single post on focus.', '_themename'),
							'output'  => array(
								'border-color' => 'input:not([type=checkbox]):not([type=radio]):not([type=submit]):focus, textarea:focus',
							),
							'output_important' => true,
						),

					)
				),

			)
		),
	)
));
