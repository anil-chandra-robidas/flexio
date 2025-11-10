// (function ($) {
//
//     const breakpoints = {
//         'tablet_extra': 1199,
//         'tablet': 1023,
//         'mobile_extra': 880,
//         'mobile': 767
//     };
//
//     function mainMenu($scope) {
//         var navMenu = $scope.find('.bc-main-menu');
//         if (!navMenu.length) return;
//
//         navMenu.off('click.submenu'); // prevent double bindings in edit mode
//         navMenu.on('click.submenu', '.submenu-expander', function (e) {
//             e.preventDefault();
//             $(this).parent().parent().siblings().children('.nav-item-children').slideUp();
//             $(this).parent().next('.nav-item-children').stop(true, true).slideToggle(350);
//             $(this).toggleClass('sub-menu-open');
//         });
//     }
//
//     function initHeaderMenu($scope) {
//         const $nav = $scope.find('.module-primary-nav');
//         const $mainNav = $scope.find('.bc-main-menu');
//         if (!$nav.length || !$mainNav.length) return;
//
//         // Get breakpoint value and ensure it's valid
//         const menuBreakpoint = $nav.data('menu-breakpoint') || 'tablet';
//         const breakpoint = breakpoints[menuBreakpoint] || breakpoints['tablet'];
//
//         // Get submenu trigger and click selector
//         const submenuTrigger = $nav.data('dropdown-tigger') || 'mouse-in-out';
//         const submenuClickSelector = $nav.data('submenu-click') || 'expand-icon';
//
//         function initSubmenuBehavior() {
//             const windowWidth = $(window).width();
//             const isMobile = windowWidth <= breakpoint;
//
//             // Remove existing submenu event handlers
//             $mainNav.find('.menu-item-has-children').off('mouseenter.submenu mouseleave.submenu');
//             $mainNav.find('.menu-item-has-children > a').off('click.submenu');
//             $mainNav.find('.submenu-expander').off('click.submenu');
//
//             if (!isMobile && submenuTrigger === 'mouse-in-out') {
//                 // Desktop hover behavior
//                 $mainNav.find('.menu-item-has-children').on('mouseenter.submenu', function() {
//                     $(this).addClass('active');
//                 }).on('mouseleave.submenu', function() {
//                     $(this).removeClass('active');
//                 });
//             } else if (!isMobile && submenuTrigger === 'click') {
//                 // Desktop click behavior
//                 if (submenuClickSelector === 'expand-icon') {
//                     // Only expand icon triggers submenu
//                     $mainNav.find('.submenu-expander').on('click.submenu', function(e) {
//                         e.preventDefault();
//                         e.stopPropagation();
//
//                         const $parentLi = $(this).closest('.menu-item-has-children');
//                         const $submenu = $parentLi.find('.nav-item-children').first();
//
//                         // Close other submenus
//                         $parentLi.siblings('.menu-item-has-children').removeClass('active');
//
//                         // Toggle current submenu
//                         $parentLi.toggleClass('active');
//                     });
//
//                     // Allow parent link to work normally
//                     $mainNav.find('.menu-item-has-children > a').on('click.submenu', function(e) {
//                         // Don't prevent default - let the link work normally
//                         // Only stop if there's no href or it's a hash
//                         const href = $(this).attr('href');
//                         if (!href || href === '#' || href === '') {
//                             e.preventDefault();
//                         }
//                     });
//                 } else {
//                     // Whole link triggers submenu
//                     $mainNav.find('.menu-item-has-children > a').on('click.submenu', function(e) {
//                         e.preventDefault();
//                         e.stopPropagation();
//
//                         const $parentLi = $(this).closest('.menu-item-has-children');
//
//                         // Close other submenus
//                         $parentLi.siblings('.menu-item-has-children').removeClass('active');
//
//                         // Toggle current submenu
//                         $parentLi.toggleClass('active');
//                     });
//                 }
//             }
//             // Mobile behavior is handled by mainMenu function
//         }
//
//         function toggleNavClasses() {
//             const windowWidth = $(window).width();
//             const isMobile = windowWidth <= breakpoint;
//
//             $mainNav.toggleClass('mobile-menu', isMobile);
//             $nav.toggleClass('mobile-primary-nav', isMobile);
//             $mainNav.toggleClass('mobile-nav', isMobile);
//
//             if (!isMobile) {
//                 closeMobileMenu();
//             }
//
//             // Reinitialize submenu behavior when switching between mobile/desktop
//             initSubmenuBehavior();
//         }
//
//         function handleMobileMenu() {
//             const windowWidth = $(window).width();
//             const isMobile = windowWidth <= breakpoint;
//             const openSelectors = '.mobile-menu-icon, .bc-burger-menu';
//             const closeSelectors = '.close-menu, .bc-mobile-menu-close, .mask-overlay';
//
//             // Remove existing event handlers
//             $(openSelectors).off('.mobileMenu');
//             $('body').off('.mobileMenu');
//
//             if (isMobile) {
//                 $(openSelectors).on('click.mobileMenu', function (e) {
//                     e.preventDefault();
//                     if (!$('.mask-overlay').length) {
//                         $('<div class="mask-overlay">').hide().appendTo('body').fadeIn('fast');
//                     }
//                     $('.header-inner, .bc-offcanvas-menu').addClass('menu-open');
//                     $('body').addClass('no-scroll');
//                     $(this).addClass('active');
//                 });
//
//                 $('body').on('click.mobileMenu', closeSelectors, function (e) {
//                     e.preventDefault();
//                     closeMobileMenu();
//                 });
//             }
//         }
//
//         function closeMobileMenu() {
//             $('.header-inner, .bc-offcanvas-menu').removeClass('menu-open');
//             $('.mobile-menu-icon, .bc-burger-menu').removeClass('active');
//             $('body').removeClass('no-scroll');
//             $('.mask-overlay').remove();
//         }
//
//         function onResizeOrLoad() {
//             toggleNavClasses();
//             handleMobileMenu();
//         }
//
//         // Use debounced resize for better performance
//         let resizeTimer;
//         $(window).on('resize', function() {
//             clearTimeout(resizeTimer);
//             resizeTimer = setTimeout(onResizeOrLoad, 100);
//         });
//
//         $(window).on('load', onResizeOrLoad);
//         onResizeOrLoad(); // Initial call
//     }
//
//     // Nav-trigger toggle add class to html
//     $('.nav-trigger').on('click', function () {
//         $('html').toggleClass('overflow-hidden');
//         $(this).toggleClass('is-active');
//     });
//
//     // Elementor Frontend Hook
//     $(window).on('elementor/frontend/init', function () {
//         elementorFrontend.hooks.addAction('frontend/element_ready/tc-navigation-menu.default', function ($scope) {
//             initHeaderMenu($scope);
//             mainMenu($scope);
//         });
//     });
//
//     // Fallback for non-Elementor usage
//     $(function () {
//         initHeaderMenu($(document));
//         mainMenu($(document));
//     });
//
// })(jQuery);



// (function ($) {
//
//     const breakpoints = {
//         'tablet_extra': 1199,
//         'tablet': 1023,
//         'mobile_extra': 880,
//         'mobile': 767
//     };
//
//     function mainMenu($scope) {
//         var navMenu = $scope.find('.bc-main-menu');
//         if (!navMenu.length) return;
//
//         navMenu.off('click.submenu'); // prevent double bindings in edit mode
//         navMenu.on('click.submenu', '.submenu-expander', function (e) {
//             e.preventDefault();
//             $(this).parent().parent().siblings().children('.nav-item-children').slideUp();
//             $(this).parent().next('.nav-item-children').stop(true, true).slideToggle(350);
//             $(this).toggleClass('sub-menu-open');
//         });
//     }
//
//     function initHeaderMenu($scope) {
//         const $nav = $scope.find('.module-primary-nav');
//         const $mainNav = $scope.find('.bc-main-menu');
//         if (!$nav.length || !$mainNav.length) return;
//
//         // Get breakpoint value and ensure it's valid
//         const menuBreakpoint = $nav.data('menu-breakpoint') || 'tablet';
//         const breakpoint = breakpoints[menuBreakpoint] || breakpoints['tablet'];
//
//         // Get menu items direction
//         const menuItemsDirection = $nav.data('menu-items-direction') || 'bc-menu-items-inline';
//
//         // Get submenu trigger and click selector
//         const submenuTrigger = $nav.data('dropdown-tigger') || 'mouse-in-out';
//         const submenuClickSelector = $nav.data('submenu-click') || 'expand-icon';
//
//         function initSubmenuBehavior() {
//             const windowWidth = $(window).width();
//             // Check if mobile conditions are met: either window width is below breakpoint OR menu direction is block
//             const isMobile = windowWidth <= breakpoint || menuItemsDirection === 'bc-menu-items-block';
//
//             // Remove existing submenu event handlers
//             $mainNav.find('.menu-item-has-children').off('mouseenter.submenu mouseleave.submenu');
//             $mainNav.find('.menu-item-has-children > a').off('click.submenu');
//             $mainNav.find('.submenu-expander').off('click.submenu');
//
//             if (!isMobile && submenuTrigger === 'mouse-in-out') {
//                 // Desktop hover behavior
//                 $mainNav.find('.menu-item-has-children').on('mouseenter.submenu', function() {
//                     $(this).addClass('active');
//                 }).on('mouseleave.submenu', function() {
//                     $(this).removeClass('active');
//                 });
//             } else if (!isMobile && submenuTrigger === 'click') {
//                 // Desktop click behavior
//                 if (submenuClickSelector === 'expand-icon') {
//                     // Only expand icon triggers submenu
//                     $mainNav.find('.submenu-expander').on('click.submenu', function(e) {
//                         e.preventDefault();
//                         e.stopPropagation();
//
//                         const $parentLi = $(this).closest('.menu-item-has-children');
//                         const $submenu = $parentLi.find('.nav-item-children').first();
//
//                         // Close other submenus
//                         $parentLi.siblings('.menu-item-has-children').removeClass('active');
//
//                         // Toggle current submenu
//                         $parentLi.toggleClass('active');
//                     });
//
//                     // Allow parent link to work normally
//                     $mainNav.find('.menu-item-has-children > a').on('click.submenu', function(e) {
//                         // Don't prevent default - let the link work normally
//                         // Only stop if there's no href or it's a hash
//                         const href = $(this).attr('href');
//                         if (!href || href === '#' || href === '') {
//                             e.preventDefault();
//                         }
//                     });
//                 } else {
//                     // Whole link triggers submenu
//                     $mainNav.find('.menu-item-has-children > a').on('click.submenu', function(e) {
//                         e.preventDefault();
//                         e.stopPropagation();
//
//                         const $parentLi = $(this).closest('.menu-item-has-children');
//
//                         // Close other submenus
//                         $parentLi.siblings('.menu-item-has-children').removeClass('active');
//
//                         // Toggle current submenu
//                         $parentLi.toggleClass('active');
//                     });
//                 }
//             }
//             // Mobile behavior is handled by mainMenu function
//         }
//
//         function toggleNavClasses() {
//             const windowWidth = $(window).width();
//             // Check if mobile conditions are met: either window width is below breakpoint OR menu direction is block
//             const isMobile = windowWidth <= breakpoint || menuItemsDirection === 'bc-menu-items-block';
//
//             $mainNav.toggleClass('mobile-menu', isMobile);
//             $nav.toggleClass('mobile-primary-nav', isMobile);
//             $mainNav.toggleClass('mobile-nav', isMobile);
//
//             if (!isMobile) {
//                 closeMobileMenu();
//             }
//
//             // Reinitialize submenu behavior when switching between mobile/desktop
//             initSubmenuBehavior();
//         }
//
//         function handleMobileMenu() {
//             const windowWidth = $(window).width();
//             // Check if mobile conditions are met: either window width is below breakpoint OR menu direction is block
//             const isMobile = windowWidth <= breakpoint || menuItemsDirection === 'bc-menu-items-block';
//             const openSelectors = '.mobile-menu-icon, .bc-burger-menu';
//             const closeSelectors = '.close-menu, .bc-mobile-menu-close, .mask-overlay';
//
//             // Remove existing event handlers
//             $(openSelectors).off('.mobileMenu');
//             $('body').off('.mobileMenu');
//
//             if (isMobile) {
//                 $(openSelectors).on('click.mobileMenu', function (e) {
//                     e.preventDefault();
//                     if (!$('.mask-overlay').length) {
//                         $('<div class="mask-overlay">').hide().appendTo('body').fadeIn('fast');
//                     }
//                     $('.header-inner, .bc-offcanvas-menu').addClass('menu-open');
//                     $('body').addClass('no-scroll');
//                     $(this).addClass('active');
//                 });
//
//                 $('body').on('click.mobileMenu', closeSelectors, function (e) {
//                     e.preventDefault();
//                     closeMobileMenu();
//                 });
//             }
//         }
//
//         function closeMobileMenu() {
//             $('.header-inner, .bc-offcanvas-menu').removeClass('menu-open');
//             $('.mobile-menu-icon, .bc-burger-menu').removeClass('active');
//             $('body').removeClass('no-scroll');
//             $('.mask-overlay').remove();
//         }
//
//         function onResizeOrLoad() {
//             toggleNavClasses();
//             handleMobileMenu();
//         }
//
//         // Use debounced resize for better performance
//         let resizeTimer;
//         $(window).on('resize', function() {
//             clearTimeout(resizeTimer);
//             resizeTimer = setTimeout(onResizeOrLoad, 100);
//         });
//
//         $(window).on('load', onResizeOrLoad);
//         onResizeOrLoad(); // Initial call
//     }
//
//     // Nav-trigger toggle add class to html
//     $('.nav-trigger').on('click', function () {
//         $('html').toggleClass('overflow-hidden');
//         $(this).toggleClass('is-active');
//     });
//
//     // Elementor Frontend Hook
//     $(window).on('elementor/frontend/init', function () {
//         elementorFrontend.hooks.addAction('frontend/element_ready/tc-navigation-menu.default', function ($scope) {
//             initHeaderMenu($scope);
//             mainMenu($scope);
//         });
//     });
//
//     // Fallback for non-Elementor usage
//     $(function () {
//         initHeaderMenu($(document));
//         mainMenu($(document));
//     });
//
// })(jQuery);



(function ($) {

    const breakpoints = {
        'tablet_extra': 1199,
        'tablet': 1023,
        'mobile_extra': 880,
        'mobile': 767
    };

    function mainMenu($scope) {
        var navMenu = $scope.find('.bc-main-menu');
        if (!navMenu.length) return;

        // Get navigation wrapper to access settings
        const $nav = $scope.find('.module-primary-nav');
        const submenuClickSelector = $nav.data('submenu-click') || 'expand-icon';

        navMenu.off('click.submenu'); // prevent double bindings in edit mode

        if (submenuClickSelector === 'expand-icon') {
            // Only submenu expander triggers submenu
            navMenu.on('click.submenu', '.submenu-expander', function (e) {
                e.preventDefault();
                $(this).parent().parent().siblings().children('.nav-item-children').slideUp();
                $(this).parent().next('.nav-item-children').stop(true, true).slideToggle(350);
                $(this).toggleClass('sub-menu-open');
            });
        } else {
            // Whole link triggers submenu (for mobile/block layout)
            navMenu.on('click.submenu', '.menu-item-has-children > a', function (e) {
                e.preventDefault();
                const $parentLi = $(this).parent('.menu-item-has-children');

                // Close other submenus
                $parentLi.siblings('.menu-item-has-children').children('.nav-item-children').slideUp();
                $parentLi.siblings('.menu-item-has-children').find('.submenu-expander').removeClass('sub-menu-open');

                // Toggle current submenu
                $(this).next('.nav-item-children').stop(true, true).slideToggle(350);
                $(this).find('.submenu-expander').toggleClass('sub-menu-open');
            });
        }
    }

    function initHeaderMenu($scope) {
        const $nav = $scope.find('.module-primary-nav');
        const $mainNav = $scope.find('.bc-main-menu');
        if (!$nav.length || !$mainNav.length) return;

        // Get breakpoint value and ensure it's valid
        const menuBreakpoint = $nav.data('menu-breakpoint') || 'tablet';
        const breakpoint = breakpoints[menuBreakpoint] || breakpoints['tablet'];

        // Get menu items direction
        const menuItemsDirection = $nav.data('menu-items-direction') || 'bc-menu-items-inline';

        // Get submenu trigger and click selector
        const submenuTrigger = $nav.data('dropdown-tigger') || 'mouse-in-out';
        const submenuClickSelector = $nav.data('submenu-click') || 'expand-icon';

        function initSubmenuBehavior() {
            const windowWidth = $(window).width();
            // Check if mobile conditions are met: either window width is below breakpoint OR menu direction is block
            const isMobile = windowWidth <= breakpoint || menuItemsDirection === 'bc-menu-items-block';

            // Remove existing submenu event handlers
            $mainNav.find('.menu-item-has-children').off('mouseenter.submenu mouseleave.submenu');
            $mainNav.find('.menu-item-has-children > a').off('click.submenu');
            $mainNav.find('.submenu-expander').off('click.submenu');

            if (!isMobile && submenuTrigger === 'mouse-in-out') {
                // Desktop hover behavior
                $mainNav.find('.menu-item-has-children').on('mouseenter.submenu', function() {
                    $(this).addClass('active');
                }).on('mouseleave.submenu', function() {
                    $(this).removeClass('active');
                });
            } else if (!isMobile && submenuTrigger === 'click') {
                // Desktop click behavior
                if (submenuClickSelector === 'expand-icon') {
                    // Only expand icon triggers submenu
                    $mainNav.find('.submenu-expander').on('click.submenu', function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const $parentLi = $(this).closest('.menu-item-has-children');

                        // Close other submenus
                        $parentLi.siblings('.menu-item-has-children').removeClass('active');

                        // Toggle current submenu
                        $parentLi.toggleClass('active');
                    });

                    // Allow parent link to work normally
                    $mainNav.find('.menu-item-has-children > a').on('click.submenu', function(e) {
                        // Don't prevent default - let the link work normally
                        // Only stop if there's no href or it's a hash
                        const href = $(this).attr('href');
                        if (!href || href === '#' || href === '') {
                            e.preventDefault();
                        }
                    });
                } else {
                    // Whole link triggers submenu
                    $mainNav.find('.menu-item-has-children > a').on('click.submenu', function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const $parentLi = $(this).closest('.menu-item-has-children');

                        // Close other submenus
                        $parentLi.siblings('.menu-item-has-children').removeClass('active');

                        // Toggle current submenu
                        $parentLi.toggleClass('active');
                    });
                }
            } else if (isMobile) {
                // Mobile behavior - reinitialize mainMenu for current scope
                mainMenu($scope);
            }
        }

        function toggleNavClasses() {
            const windowWidth = $(window).width();
            // Check if mobile conditions are met: either window width is below breakpoint OR menu direction is block
            const isMobile = windowWidth <= breakpoint || menuItemsDirection === 'bc-menu-items-block';

            $mainNav.toggleClass('mobile-menu', isMobile);
            $nav.toggleClass('mobile-primary-nav', isMobile);
            $mainNav.toggleClass('mobile-nav', isMobile);

            if (!isMobile) {
                closeMobileMenu();
            }

            // Reinitialize submenu behavior when switching between mobile/desktop
            initSubmenuBehavior();
        }

        function handleMobileMenu() {
            const windowWidth = $(window).width();
            // Check if mobile conditions are met: either window width is below breakpoint OR menu direction is block
            const isMobile = windowWidth <= breakpoint || menuItemsDirection === 'bc-menu-items-block';
            const openSelectors = '.mobile-menu-icon, .bc-burger-menu';
            const closeSelectors = '.close-menu, .bc-mobile-menu-close, .mask-overlay';

            // Remove existing event handlers
            $(openSelectors).off('.mobileMenu');
            $('body').off('.mobileMenu');

            if (isMobile) {
                $(openSelectors).on('click.mobileMenu', function (e) {
                    e.preventDefault();
                    if (!$('.mask-overlay').length) {
                        $('<div class="mask-overlay">').hide().appendTo('body').fadeIn('fast');
                    }
                    $('.header-inner, .bc-offcanvas-menu').addClass('menu-open');
                    $('body').addClass('no-scroll');
                    $(this).addClass('active');
                });

                $('body').on('click.mobileMenu', closeSelectors, function (e) {
                    e.preventDefault();
                    closeMobileMenu();
                });
            }
        }

        function closeMobileMenu() {
            $('.header-inner, .bc-offcanvas-menu').removeClass('menu-open');
            $('.mobile-menu-icon, .bc-burger-menu').removeClass('active');
            $('body').removeClass('no-scroll');
            $('.mask-overlay').remove();
        }

        function onResizeOrLoad() {
            toggleNavClasses();
            handleMobileMenu();
        }

        // Use debounced resize for better performance
        let resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(onResizeOrLoad, 100);
        });

        $(window).on('load', onResizeOrLoad);
        onResizeOrLoad(); // Initial call
    }

    // Nav-trigger toggle add class to html
    $('.nav-trigger').on('click', function () {
        $('html').toggleClass('overflow-hidden');
        $(this).toggleClass('is-active');
    });

    // Elementor Frontend Hook
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/tc-navigation-menu.default', function ($scope) {
            initHeaderMenu($scope);
            mainMenu($scope);
        });
    });

    // Fallback for non-Elementor usage
    $(function () {
        initHeaderMenu($(document));
        mainMenu($(document));
    });

})(jQuery);