<?php

/**
 * Updates cached post types and taxonomies.
 */
function saasiva_update_custom_option_cache() {
	update_option('saasiva_get_post_types_cache', saasiva_get_post_types());
	update_option('saasiva_get_all_custom_taxonomies_cache', saasiva_get_all_custom_taxonomies());
}
add_action('admin_init', 'saasiva_update_custom_option_cache');

if (!function_exists('saasiva_get_all_custom_taxonomies')) {
	/**
	 * Get all registered taxonomies with their labels.
	 *
	 * @return array
	 */
	function saasiva_get_all_custom_taxonomies() {
		global $wp_taxonomies;
		$taxonomies = [];

		foreach ($wp_taxonomies as $key => $taxonomy) {
			$taxonomies[$key] = $taxonomy->label;
		}

		return $taxonomies;
	}
}

if (!function_exists('saasiva_get_post_types')) {
	/**
	 * Get all custom post types excluding core and plugin-specific types.
	 *
	 * @return array
	 */
	function saasiva_get_post_types() {
		global $wp_post_types;
		$excluded_post_types = [
			'post', 'page', 'custom_css', 'wp_navigation', 'wp_global_styles',
			'wp_template_part', 'wp_template', 'wp_block', 'user_request',
			'oembed_cache', 'customize_changeset', 'revision', 'attachment',
			'elementor_library', 'saasiva_footer', 'bc-header', 'wp_font_family',
			'wp_font_face', 'e-floating-buttons'
		];

		$post_types = [];

		foreach ($wp_post_types as $post_type) {
			if (!in_array($post_type->name, $excluded_post_types)) {
				$post_types[$post_type->name] = $post_type->labels->singular_name;
			}
		}

		return $post_types;
	}
}

if (!function_exists('saasiva_get_cache_tax_types')) {
	/**
	 * Retrieve cached custom taxonomies.
	 *
	 * @return array
	 */
	function saasiva_get_cache_tax_types() {
		return get_option('saasiva_get_all_custom_taxonomies_cache', []);
	}
}

if (!function_exists('saasiva_get_cache_post_types')) {
	/**
	 * Retrieve cached custom post types.
	 *
	 * @return array
	 */
	function saasiva_get_cache_post_types() {
		return get_option('saasiva_get_post_types_cache', []);
	}
}

if (!function_exists('saasiva_custom_taxonomy_used_by_meta')) {
	/**
	 * Get taxonomy meta values used by other posts.
	 *
	 * @param int|string $exclude_id
	 * @param string     $meta_key
	 * @return array
	 */
	function saasiva_custom_taxonomy_used_by_meta($exclude_id = '', $meta_key = 'fc_blog_archive_type') {
		static $meta_values = null;

		if ($meta_values !== null) {
			return $meta_values;
		}

		$posts = get_posts([
			'numberposts' => 80,
			'post_type'   => 'tc-archive-tpl',
			'post__not_in'=> [$exclude_id],
			'meta_query'  => [
				['key' => $meta_key]
			]
		]);

		if (!empty($posts)) {
			foreach ($posts as $post) {
				$meta_values[] = get_post_meta($post->ID, $meta_key, true);
			}
		}

		return $meta_values ?: [];
	}
}

// Get cached taxonomies and post types
$registered_taxonomies = saasiva_get_cache_tax_types();
$registered_post_types = saasiva_get_cache_post_types();

// Exclude certain post types
$excluded_post_types = [
	'nav_menu_item', 'e-landing-page', 'product', 'product_variation',
	'shop_order', 'shop_order_refund', 'shop_coupon', 'shop_order_placehold',
	'wpcf7_contact_form', 'mc4wp-form', 'tc-custom-font', 'tc-single-post',
	'tc-archive-tpl', 'tc-search-tpl', 'tc-error-tpl', 'tc-hf-tpl',
	'patterns_ai_data'
];

$registered_post_types = array_diff_key($registered_post_types, array_flip($excluded_post_types));

// Exclude certain taxonomies
$excluded_taxonomies = [
	'nav_menu', 'link_category', 'wp_theme', 'wp_template_part_area',
	'wp_pattern_category', 'elementor_library_type', 'elementor_library_category',
	'product_type', 'product_visibility', 'product_shipping_class', 'pa_color', 'pa_size'
];

// Append used meta values for exclusion
if (!empty($_GET['post']) && is_numeric($_GET['post'])) {
	$already_used = saasiva_custom_taxonomy_used_by_meta($_GET['post']);
	if (is_array($already_used)) {
		$excluded_taxonomies = array_merge($excluded_taxonomies, $already_used);
	}
}

$registered_taxonomies = array_diff_key($registered_taxonomies, array_flip($excluded_taxonomies));

// Merge post types into taxonomy options
$taxonomy_options = array_merge($registered_taxonomies, $registered_post_types);

// Add default options
$taxonomy_options['blog']   = esc_html__('Blog (All Archive)', '_themename');
$taxonomy_options['author'] = esc_html__('Author Archive', '_themename');

// Create settings if CSF is available
if (class_exists('CSF')) {
	$prefix = 'fc_archive_options';

	CSF::createMetabox($prefix, [
		'title'     => esc_html__('Template Settings', '_themename'),
		'post_type' => 'tc-archive-tpl',
		'data_type' => 'unserialize',
		'theme'     => 'dark',
	]);

	CSF::createSection($prefix, [
		'title'  => esc_html__('Archive Settings', '_themename'),
		'fields' => [
			[
				'id'          => 'fc_blog_archive_type',
				'type'        => 'select',
				'chosen'      => true,
				'settings'    => ['width' => '380px'],
				'title'       => esc_html__('Select Taxonomy', '_themename'),
				'placeholder' => esc_html__('Select an option', '_themename'),
				'options'     => $taxonomy_options,
				'default'     => '',
			],
			[
				'id'      => 'fc_archive_template_activate',
				'type'    => 'switcher',
				'title'   => esc_html__('Activate', '_themename'),
				'default' => false,
			],
		],
	]);
}
