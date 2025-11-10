/**
 * File customizer.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

( function( $ ) {
	// Site title
	wp.customize( 'blogname', function( value ) {
		value.bind( function( newval ) {
			$( '.site-title a' ).text( newval );
		} );
	} );

	// Site description
	wp.customize( 'blogdescription', function( value ) {
		value.bind( function( newval ) {
			$( '.site-description' ).text( newval );
		} );
	} );

	// Header text color
	wp.customize( 'header_textcolor', function( value ) {
		value.bind( function( newval ) {
			if ( 'blank' === newval ) {
				$( '.site-title, .site-description' ).css({
					'clip': 'rect(1px, 1px, 1px, 1px)',
					'position': 'absolute'
				});
			} else {
				$( '.site-title, .site-description' ).css({
					'clip': 'auto',
					'position': 'relative'
				}).css( 'color', newval );
			}
		} );
	} );

	// Header menu search toggle
	wp.customize( 'header_menu_search', function( value ) {
		value.bind( function( newval ) {
			if ( newval ) {
				$( '.header-search' ).show();
			} else {
				$( '.header-search' ).hide();
			}
		} );
	} );

    // Widget area columns
	for (let i = 1; i <= 5; i++) {
		const settingKey = `_themename_widget_area_${i}_column`;

		wp.customize(settingKey, function (value) {
			value.bind(function (newVal) {
				const $widgetArea = $(`.widget-area-${i}`);

				// Remove any existing col-lg-* classes
				$widgetArea.removeClass(function (index, className) {
					return (className.match(/col-lg-\S+/g) || []).join(' ');
				});

				// Add the new class
				$widgetArea.addClass(newVal);
			});
		});
	}

} )( jQuery );
