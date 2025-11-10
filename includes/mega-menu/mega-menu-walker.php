<?php
/**
 * The Menu Walker
 * Menu Walker class extends from Nav Menu Walker
 */

if( ! defined( 'ABSPATH' ) )
	exit; // Exit if accessed directly

class TC_Mega_Menu_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * @since 3.0.0
	 *
	 * @see Walker::start_lvl()
	 *
	 * @param string $output Passed by reference. Used to append additional content.
	 * @param int    $depth  Depth of menu item. Used for padding.
	 * @param array  $args   An array of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat("\t", $depth);
		$output .= "\n$indent<ul class=\"nav-item-children\">\n";
	}

	/**
	 * @see Walker::start_el()
	 */
	function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {

		$item_html = $is_fullwidth = $badge_color = '';//$args->link_after = $args->link_before = '';
		$meta = get_post_meta( $item->ID, '_tc_menu_options', true );
		$icon = !empty( $meta['menu_item_icon'] ) ? $meta['menu_item_icon'] : '';
		$icon_position = !empty( $meta['icon_position'] ) ? $meta['icon_position'] : 'right';
		$image_icon = !empty( $meta['image_icon'] ) ? $meta['image_icon'] : '';
		$badge = !empty( $meta['menu_item_badge'] ) ? $meta['menu_item_badge'] : '';
		$badge_color = !empty( $meta['menu_item_color'] ) ? $meta['menu_item_color'] : '';
		$megaprofile = !empty( $meta['menu_item_megamenu'] ) ? $meta['menu_item_megamenu'] : '';
		$counter = !empty( $meta['menu_item_counter'] ) ? $meta['menu_item_counter'] : '';

		if ( !isset( $args->link_before )){
			return;
		}


		$args->link_before = '';
		if( $item->hasChildren || !empty( $megaprofile ) ) {
			$args->link_after = '<span class="submenu-expander"><svg xmlns="http://www.w3.org/2000/svg" width="21" height="32" viewBox="0 0 21 32" style="width: 1em; height: 1em;"><path fill="currentColor" d="M10.5 18.375l7.938-7.938c.562-.562 1.562-.562 2.125 0s.562 1.563 0 2.126l-9 9c-.563.562-1.5.625-2.063.062L.437 12.562C.126 12.25 0 11.876 0 11.5s.125-.75.438-1.063c.562-.562 1.562-.562 2.124 0z"></path></svg></span>';
		}
		else {
			$args->link_after = '';
		}

		if( !empty( $megaprofile ) ) {
			if ( class_exists( 'Saasiva_Core' ) ){
				$page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers( 'page' );
				$page_settings_model = $page_settings_manager->get_model( $megaprofile );
				$is_fullwidth = $page_settings_model->get_settings( 'megamenu_width' );
			} else {
				$is_fullwidth = get_post_meta( $megaprofile, 'megamenu-fullwidth', true );
			}
			if( 'fullwidth' === $is_fullwidth ) {
				$item->classes[] = 'megamenu menu-item-has-children megamenu-fullwidth';
			} elseif('container' === $is_fullwidth) {
				$item->classes[] = 'megamenu menu-item-has-children megamenu-container-width';
			} else {
				$item->classes[] = 'megamenu menu-item-has-children';
			}
		}


		if( !empty($image_icon['id']) ) {
			$item->gpt_icon = '';

			$icon_src = wp_get_attachment_url( $image_icon['id'] );

			$filetype = wp_check_filetype( $icon_src );
			if( 'svg' === $filetype['ext'] ) {
				add_filter( 'https_ssl_verify', '__return_false' );
				$request  = wp_remote_get( $icon_src );
				$response = wp_remote_retrieve_body( $request );
				$custom_icon = $response;
			} else {
				$custom_icon = wp_get_attachment_image( $image_icon['id'], 'full', false, array( 'class' => 'bc-custom-image-icon' ) );
			}

			if( 'left' === $icon_position) {
				$args->old_link_before = $args->link_before;
				$args->link_before = '<span class="link-icon d-inline-flex hide-if-empty left-icon">' . $custom_icon . '</span>' . $args->link_before;
			}
			elseif( 'center' === $icon_position) {
				$item->classes[] = 'center-icon';
				$args->old_link_before = $args->link_before;
				$args->link_before = '<span class="link-icon d-inline-flex hide-if-empty center-icon">' . $custom_icon . '</span>' . $args->link_before;
			}
			else {
				$args->old_link_after = $args->link_after;
				$args->link_after = $args->link_after . '<span class="link-icon d-inline-flex hide-if-empty right-icon">' . $custom_icon . '</span>';
			}
		}

		if( ! empty( $icon ) ) {
			if( 'left' === $icon_position) {
				$args->old_link_before = $args->link_before;
				$args->link_before = '<span class="link-icon d-inline-flex hide-if-empty left-icon"><i class="'. esc_attr( $icon ) .'"></i></span>' . $args->link_before;
			}
			elseif( 'center' === $icon_position) {
				$item->classes[] = 'center-icon';
				$args->old_link_before = $args->link_before;
				$args->link_before = '<span class="link-icon d-inline-flex hide-if-empty center-icon"><i class="'. esc_attr( $icon ) .'"></i></span>' . $args->link_before;
			}
			else {
				$args->old_link_after = $args->link_after;
				$args->link_after = $args->link_after . '<span class="link-icon d-inline-flex hide-if-empty right-icon"><i class="'. esc_attr( $icon) .'"></i></span>';
			}
		}

		if( ! empty( $counter ) ) {
			$args->old_link_after = $args->link_after;
			$args->link_after = $args->link_after . '<sup class="link-sup">' . esc_html( $counter ) . '</sup>';
		}

		if( !empty( $args->caret_visibility ) && ( $item->has_children || !empty( $megaprofile ) ) ) {
			$args->old_link_after = $args->link_after;
			$args->link_after = $args->link_after . '<i class="bc-icn-ess ri-arrow-down-s-line"></i>';
		}

		if( !empty( $badge ) ) {
			$args->old_link_after = $args->link_after;
			$badge_color = !empty( $badge_color ) ? 'style="--badge-color: ' . $badge_color . ';"' : '';
			$args->link_after = $args->link_after . '<span class="link-badge" ' . $badge_color . ' >'. esc_html( $badge ) . '</span>';
		}

		if( isset( $args->nav_style ) && 'onepage' === $args->nav_style ) {
			$item->classes[] = 'local-scroll';
		}

		parent::start_el( $item_html, $item, $depth, $args, $id );

		$item_html = preg_replace('/<a\s+/', '<a data-menu-label="'.$item->title.'" class="menu-item-link" ', $item_html, 1);

		if( !empty( $args->old_link_before ) ) {
			$args->link_before = $args->old_link_before;
			$args->old_link_before = '';
		}

		if( !empty( $args->old_link_after ) ) {
			$args->link_after = $args->old_link_after;
			$args->old_link_after = '';
		}

		if( !empty( $megaprofile ) ) {
			$item_html .= $this->get_megamenu( $megaprofile );
		}

		$output .= $item_html;
	}

	public function get_megamenu( $id ) {

		$post = get_post( $id );

		if ( $post ) {
			$content = $post->post_content;
		} else {
			$content = '';
		}

		$content = do_shortcode( $content );


		$css = '';

		$bg = $style = '';

		if( !empty( $id ) ) {
			if ( class_exists( 'Saasiva_Core' ) && defined('ELEMENTOR_VERSION') ){
				$page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers( 'page' );
				$page_settings_model = $page_settings_manager->get_model( $id );
				$bg_type = $page_settings_model->get_settings( 'megamenu_bg_background' );
				$color = $page_settings_model->get_settings( 'megamenu_bg_color' );
				$submenu_icon = $page_settings_model->get_settings( 'submenu_icon' );
				$globals = $page_settings_model->get_settings('__globals__');


				if ( (isset($globals) && !empty($globals)) && (isset($globals['megamenu_bg_color']) && !empty($globals['megamenu_bg_color'])) ) {
					$color = 'var(--e-global-color-' . explode( '=', $globals['megamenu_bg_color'] )[1] . ')';
				}

				if ( $bg_type === 'classic' && ! empty( $color ) ) {
					$bg = 'background-color: ' . $color . ';';
				}
			} else {
				$bg = get_post_meta( $id, 'megamenu-bg', true );
			}
		}

		if ( !empty($bg) ) {
			if ( class_exists( 'Saasiva_Core' )) {
				$style = 'style="' . $bg . '"';
			} else {
				$style = 'style="background:' . $bg . ';"';
			}
		}

		if ( ! class_exists( 'Saasiva_Core' )){
			return $css . '<div class="nav-item-children"><div class="bc-megamenu-rows-wrap megamenu-container container" '. $style . '>' . $content . '</div></div>';
		} else {
			return $css . '<div class="nav-item-children"><div class="bc-megamenu-rows-wrap megamenu-container container" '. $style . '>' . \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id )  . '</div></div>';
		}
	}

	function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {

		// check whether this item has children, and set $item->hasChildren accordingly
		$element->hasChildren = isset( $children_elements[$element->ID] ) && !empty( $children_elements[$element->ID] );

		return parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
	}
}
