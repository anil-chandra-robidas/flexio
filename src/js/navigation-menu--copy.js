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
//         const menuBreakpoint = $nav.data('menu-breakpoint');
//         const breakpoint = breakpoints[menuBreakpoint] || 0;
//
//         function toggleNavClasses() {
//             const isMobile = $(window).width() <= breakpoint;
//             $mainNav.toggleClass('mobile-menu', isMobile);
//             $nav.toggleClass('mobile-primary-nav', isMobile);
//             $mainNav.toggleClass('mobile-nav', isMobile);
//             if (!isMobile) closeMobileMenu();
//         }
//
//         function handleMobileMenu() {
//             const isMobile = $(window).width() <= breakpoint;
//             const openSelectors = '.mobile-menu-icon, .bc-burger-menu';
//             const closeSelectors = '.close-menu, .bc-mobile-menu-close, .mask-overlay';
//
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
//         $(window).on('load resize', onResizeOrLoad);
//         onResizeOrLoad();
//     }
//
//     //nav-trigger toggle add class to html
//     $('.nav-trigger').on('click', function () {
//         $('html').toggleClass('overflow-hidden');
//         // Add toggle active class on the clicked element
//         $(this).toggleClass('is-active');
//     });
//
//     // Elementor Frontend Hook
//     $(window).on('elementor/frontend/init', function () {
//         elementorFrontend.hooks.addAction('frontend/element_ready/tc-navigation-menu.default', function ($scope) {
//             initHeaderMenu($scope);
//             mainMenu($scope); // <-- pass scope here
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
//
//



// (function ($) {
//     'use strict';
//
//     class NavigationMenu {
//         constructor() {
//             this.init();
//         }
//
//         init() {
//             // Initialize navigation menu
//             this.initMobileMenu();
//             this.initSubmenuHandler();
//             this.initLocalScroll();
//             this.handleLenisScroll();
//         }
//
//         initSubmenuHandler() {
//             const $navWrapper = $('.module-primary-nav');
//
//             // Get dropdown trigger type
//             const triggerType = $navWrapper.data('dropdown-tigger') || 'mouse-in-out';
//
//             // Get the submenu click selector type (expand-icon or whole-link)
//             const submenuClickSelector = $navWrapper.data('submenu-click') || 'expand-icon';
//
//             if (triggerType === 'click') {
//                 // Handle click events based on submenuClickSelector setting
//                 if (submenuClickSelector === 'expand-icon') {
//                     // Only open submenu when clicking on expand icon
//                     $navWrapper.find('.menu-item-has-children > a > .submenu-expander').on('click', function(e) {
//                         e.preventDefault();
//                         e.stopPropagation();
//                         const $parent = $(this).closest('.menu-item-has-children');
//
//                         $parent.toggleClass('active');
//                         $parent.siblings('.menu-item-has-children.active').removeClass('active');
//                         $parent.find('.nav-item-children').slideToggle(200);
//                         $parent.siblings('.active').find('.nav-item-children').slideUp(200);
//                     });
//
//                     // Allow parent link to work normally when clicked directly
//                     $navWrapper.find('.menu-item-has-children > a').on('click', function(e) {
//                         // Don't prevent default here to allow the link to work
//                         const $expander = $(this).find('.submenu-expander');
//
//                         // Only prevent default if the click was not on the expander
//                         if (e.target !== $expander[0] && !$.contains($expander[0], e.target)) {
//                             // Link should work normally
//                         }
//                     });
//                 } else {
//                     // Open submenu when clicking anywhere on the link
//                     $navWrapper.find('.menu-item-has-children > a').on('click', function(e) {
//                         e.preventDefault();
//                         const $parent = $(this).parent('.menu-item-has-children');
//
//                         $parent.toggleClass('active');
//                         $parent.siblings('.menu-item-has-children.active').removeClass('active');
//                         $parent.find('.nav-item-children').slideToggle(200);
//                         $parent.siblings('.active').find('.nav-item-children').slideUp(200);
//                     });
//                 }
//             } else {
//                 // Mouse hover implementation (unchanged)
//                 $navWrapper.find('.menu-item-has-children').on('mouseenter', function() {
//                     $(this).addClass('active');
//                 }).on('mouseleave', function() {
//                     $(this).removeClass('active');
//                 });
//             }
//         }
//
//         initMobileMenu() {
//             // Mobile menu trigger
//             $('.bc-burger-menu').on('click', function() {
//                 const $offcanvasMenu = $(this).closest('.module-primary-nav').find('.bc-offcanvas-menu');
//                 $offcanvasMenu.addClass('menu-open');
//
//                 // Stop lenis scroll if html has overflow-hidden class
//                 if ($('html').hasClass('overflow-hidden')) {
//                     this.disableLenisScroll();
//                 }
//             });
//
//             // Close button
//             $('.bc-mobile-menu-close').on('click', function() {
//                 $(this).closest('.bc-offcanvas-menu').removeClass('menu-open');
//
//                 // Re-enable lenis scroll
//                 this.enableLenisScroll();
//             });
//         }
//
//         handleLenisScroll() {
//             // Store lenis instance if it exists
//             this.lenis = window.lenis || null;
//
//             // Toggle lenis scroll when mobile menu is opened
//             $('.nav-trigger').on('click', function() {
//                 this.toggleLenisScroll();
//             });
//         }
//
//         disableLenisScroll() {
//             if (this.lenis) {
//                 this.lenis.stop();
//             }
//         }
//
//         enableLenisScroll() {
//             if (this.lenis) {
//                 this.lenis.start();
//             }
//         }
//
//         toggleLenisScroll() {
//             if (this.lenis) {
//                 if ($('html').hasClass('overflow-hidden') || $('.bc-offcanvas-menu').hasClass('menu-open')) {
//                     this.lenis.stop();
//                 } else {
//                     this.lenis.start();
//                 }
//             }
//         }
//
//         initLocalScroll() {
//             // Local scroll implementation (if needed)
//         }
//     }
//
//     // Initialize when document is ready
//     $(document).ready(function () {
//         new NavigationMenu();
//     });
//
// })(jQuery);

//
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
//         console.log('Menu breakpoint:', menuBreakpoint, 'Breakpoint value:', breakpoint); // Debug log
//
//         function toggleNavClasses() {
//             const windowWidth = $(window).width();
//             const isMobile = windowWidth <= breakpoint;
//
//             console.log('Window width:', windowWidth, 'Is mobile:', isMobile); // Debug log
//
//             $mainNav.toggleClass('mobile-menu', isMobile);
//             $nav.toggleClass('mobile-primary-nav', isMobile);
//             $mainNav.toggleClass('mobile-nav', isMobile);
//             if (!isMobile) closeMobileMenu();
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
//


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

        navMenu.off('click.submenu'); // prevent double bindings in edit mode
        navMenu.on('click.submenu', '.submenu-expander', function (e) {
            e.preventDefault();
            $(this).parent().parent().siblings().children('.nav-item-children').slideUp();
            $(this).parent().next('.nav-item-children').stop(true, true).slideToggle(350);
            $(this).toggleClass('sub-menu-open');
        });
    }

    function initHeaderMenu($scope) {
        const $nav = $scope.find('.module-primary-nav');
        const $mainNav = $scope.find('.bc-main-menu');
        if (!$nav.length || !$mainNav.length) return;

        // Get breakpoint value and ensure it's valid
        const menuBreakpoint = $nav.data('menu-breakpoint') || 'tablet';
        const breakpoint = breakpoints[menuBreakpoint] || breakpoints['tablet'];

        // Get submenu trigger and click selector
        const submenuTrigger = $nav.data('dropdown-tigger') || 'mouse-in-out';
        const submenuClickSelector = $nav.data('submenu-click') || 'expand-icon';

        function initSubmenuBehavior() {
            const windowWidth = $(window).width();
            const isMobile = windowWidth <= breakpoint;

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
                        const $submenu = $parentLi.find('.nav-item-children').first();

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
            }
            // Mobile behavior is handled by mainMenu function
        }

        function toggleNavClasses() {
            const windowWidth = $(window).width();
            const isMobile = windowWidth <= breakpoint;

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
            const isMobile = windowWidth <= breakpoint;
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
