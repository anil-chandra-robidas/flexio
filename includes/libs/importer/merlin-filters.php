<?php
/**
 * Available filters for extending Merlin WP.
 *
 * @package   Merlin WP
 * @version   @@pkg.version
 * @link      https://merlinwp.com/
 * @author    Rich Tabor, from ThemeBeans.com & the team at ProteusThemes.com
 * @copyright Copyright (c) 2018, Merlin WP of Inventionn LLC
 * @license   Licensed GPLv3 for Open Source Use
 */


/**
 * Add your widget area to unset the default widgets from.
 * If your theme's first widget area is "sidebar-1", you don't need this.
 *
 * @see https://stackoverflow.com/questions/11757461/how-to-populate-widgets-on-sidebar-on-theme-activation
 *
 * @param  array $widget_areas Arguments for the sidebars_widgets widget areas.
 *
 * @return array of arguments to update the sidebars_widgets option.
 */
function saasiva_unset_default_widgets_args( $widget_areas ) {

	$widget_areas = array(
		'default-sidebar' => array(),
	);

	return $widget_areas;
}

add_filter( 'merlin_unset_default_widgets_args', 'saasiva_unset_default_widgets_args' );


/**
 * Custom content for the generated child theme's functions.php file.
 *
 * @param string $output Generated content.
 * @param string $slug   Parent theme slug.
 */
function saasiva_child_functions_php( $output, $slug ) {
	$slug_no_hyphens = strtolower( preg_replace( '#[^a-zA-Z]#', '', $slug ?? '' ) );

	$output = "
		<?php
		/**
		 * Theme functions and definitions.
		 */
		function {$slug_no_hyphens}_child_enqueue_styles() {

		    if ( SCRIPT_DEBUG ) {
		        wp_enqueue_style( '{$slug}-style' , get_template_directory_uri() . '/style.css' );
		    } else {
		        wp_enqueue_style( '{$slug}-minified-style' , get_template_directory_uri() . '/style.css' );
		    }

		    wp_enqueue_style( '{$slug}-child-style',
		        get_stylesheet_directory_uri() . '/style.css',
		        array( '{$slug}-style' ),
		        wp_get_theme()->get('Version')
		    );
		}

		add_action(  'wp_enqueue_scripts', '{$slug_no_hyphens}_child_enqueue_styles' );\n
	";

	// Let's remove the tabs so that it displays nicely.
	$output = trim( preg_replace( '/\t+/', '', $output ?? '' ) );

	// Filterable return.
	return $output;
}

//add_filter( 'merlin_generate_child_functions_php', 'saasiva_child_functions_php', 10, 2 );

/**
 * Define the demo import files (local files).
 * You have to use the same filter as in above example,
 * but with a slightly different array keys: local_*.
 * The values have to be absolute paths (not URLs) to your import files.
 * To use local import files, that reside in your theme folder,
 * please use the below code.
 * Note: make sure your import files are readable!
 */

 $demo_import_files_link = 'https://saasiva.themecrave.com/demo-content/';

function saasiva_local_import_files() {

	global $demo_import_files_link;

	return array(
		array(
			'import_file_name'         => esc_html__('Content Creator', '_themename'),
			'import_file_url'        => 'https://saasiva.themecrave.com/demo-content/content-creator/content.xml',
			'import_widget_file_url' => 'https://saasiva.themecrave.com/demo-content/content-creator/widgets.wie',
            'import_codestar' => array(
                array(
                    'file_url'   =>  'https://saasiva.themecrave.com/demo-content/content-creator/options.json',
                    'option_name' => 'saasiva_framework',
                ),
            ),
			'import_preview_image_url' => get_template_directory_uri() . '/screenshot.png',
			'import_notice'            => esc_html__( 'After you import this demo, you will have to setup the slider separately.', '_themename' ),
			'preview_url'              => 'https://saasiva.themecrave.com/content-crator/',
		),

		array(
			'import_file_name'         => esc_html__('Personal Portfolio', '_themename'),
			'import_file_url'        => 'https://saasiva.themecrave.com/demo-content/personal-portfolio/content.xml',
			'import_widget_file_url' => 'https://saasiva.themecrave.com/demo-content/personal-portfolio/widgets.wie',
			'import_codestar' => array(
				array(
					'file_url'   =>  'https://saasiva.themecrave.com/demo-content/personal-portfolio/options.json',
					'option_name' => 'saasiva_framework',
				),
			),

			'import_preview_image_url' => get_template_directory_uri() . '/screenshot.png',
			'import_notice'            => esc_html__( 'After you import this demo, you will have to setup the slider separately.', '_themename' ),
			'preview_url'              => 'https://saasiva.themecrave.com/personal-portfolio/',
		),

		array(
			'import_file_name'         => esc_html__('Resume CV', '_themename'),
			'import_widget_file_url' => 'https://saasiva.themecrave.com/demo-content/resume-cv/widgets.wie',
			'import_codestar' => array(
				array(
					'file_url'   =>  'https://saasiva.themecrave.com/demo-content/resume-cv/options.json',
					'option_name' => 'saasiva_framework',
				),
			),
			'import_file_url'        => 'https://saasiva.themecrave.com/demo-content/resume-cv/content.xml',
			'import_preview_image_url' => get_template_directory_uri() . '/screenshot.png',
			'import_notice'            => esc_html__( 'After you import this demo, you will have to setup the slider separately.', '_themename' ),
			'preview_url'              => 'https://saasiva.themecrave.com/resume-cv/',
		),

		array(
			'import_file_name'         => esc_html__('Saas Startup', '_themename'),
			'import_widget_file_url' => 'https://saasiva.themecrave.com/demo-content/saas-startup/widgets.wie',
			'import_codestar' => array(
				array(
					'file_url'   =>  'https://saasiva.themecrave.com/demo-content/saas-startup/options.json',
					'option_name' => 'saasiva_framework',
				),
			),
			'import_file_url'        => 'https://saasiva.themecrave.com/demo-content/saas-startup/content.xml',
			'import_preview_image_url' => get_template_directory_uri() . '/screenshot.png',
			'import_notice'            => esc_html__( 'After you import this demo, you will have to setup the slider separately.', '_themename' ),
			'preview_url'              => 'https://saasiva.themecrave.com/saas-startup/',
		)
	);
}

add_filter( 'merlin_import_files', 'saasiva_local_import_files' );



/**
 * Execute custom code after the whole import has finished.
 */
function saasiva_after_import_setup() {

    $main_menu = get_term_by( 'name', 'Primary Menu', 'nav_menu' );
	global $demo_import_files_link;

    set_theme_mod( 'nav_menu_locations', array(
        'primary' => $main_menu->term_id
    ) );

    // Assign front page and posts page (blog page).
    $front_page_id = get_page_by_title( 'Home' );
    $blog_page_id  = get_page_by_title( 'Blog' );

    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', $front_page_id->ID );
    update_option( 'page_for_posts', $blog_page_id->ID );

	// Import Elementor kit data.
//	$elementor_kit = get_parent_theme_file_path() . '/inc/merlin/content/elementor-kit.zip';
//	$elementor_kit = $demo_import_files_link . 'https://saasiva.themecrave.com/demo-content/personal-portfolio/elementor-kit.zip';
	$elementor_kit = 'https://saasiva.themecrave.com/demo-content/personal-portfolio/elementor-kit.zip';
	$import_export_module        = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
	$import_settings['referrer'] = 'remote';
	$import_export_module->import_kit( $elementor_kit, $import_settings );


    // Permalink Set
    update_option( 'permalink_structure', '/%postname%/' );

}

add_action( 'merlin_after_all_import', 'saasiva_after_import_setup' );