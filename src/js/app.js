var FOLIOCRAVE = FOLIOCRAVE || {};

(function ($) {

    /*!----------------------------------------------
        # This beautiful code written with heart
        # by Mominul Islam <hello@mominul.me>
        # In Dhaka, BD at the ThemeCrave workstation.
        ---------------------------------------------*/

    // USE STRICT
    "use strict";

    window.RATLI = {
        init: function () {
            // Header
            this.header = $('.header-fixed');
            this.body = $('body');
            this.wpadminbar = $('#wpadminbar');

            this.headerFixed = {
                initialOffset: parseInt(this.header.attr('data-fixed-initial-offset')) || 100,

                enabled: $('[data-header-fixed]').length,
                value: false,

                mobileEnabled: $('[data-mobile-header-fixed]').length,
                mobileValue: false
            };

            // Logos
            this.siteTitle = this.header.find('.site-title');
            this.logo = this.header.find('.main-logo');
            this.logoForOnepage = this.header.find('.for-onepage');
            this.logoForOnepageLight = this.logoForOnepage.find('.light');

            // Menus
            this.megaMenu = this.header.find('#mega-menu-wrap');
            this.mobileMenu = $('[data-mobile-menu-resolution]').data('mobile-menu-resolution');


            this.resize();
        },

        resize: function () {
            this.isDesktop = $(window).width() >= 991;
            this.isMobile = $(window).width() <= 991;
            this.isPad = $(window).width() <= 1024;
            this.isMobileMenu = $(window).width() <= RATLI.mobileMenu
        }
    };

    FOLIOCRAVE.initialize = {
        init: function () {
            FOLIOCRAVE.initialize.general();
            FOLIOCRAVE.initialize.stickyHeader();
            FOLIOCRAVE.initialize.sectionSwitch();
            FOLIOCRAVE.initialize.ContactFrom();
            FOLIOCRAVE.initialize.HandleMobileHeader();
            FOLIOCRAVE.initialize.ReturnToTop();
            FOLIOCRAVE.initialize.OnClickCallActionAnchor();
            FOLIOCRAVE.initialize.swiperInit();
        },

        /*========================================================*/
        /*=           Collection of snippet and tweaks           =*/
        /*========================================================*/

        general: function () {

            let lenis;
            function initLenis() {
                if (typeof Lenis !== 'undefined') {
                    lenis = new Lenis({
                        duration: .7,
                        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                        infinite: false,
                    });

                    gsap.registerPlugin(ScrollTrigger);

                    const update = (time, deltaTime, frame) => {
                        lenis.raf(time * 1000);
                    };

                    const resize = () => {
                        ScrollTrigger.refresh();
                    };

                    lenis.on('scroll', ({ scroll, limit, velocity, direction, progress }) => {
                        ScrollTrigger.update();
                    });

                    gsap.ticker.add(update);

                    ScrollTrigger.scrollerProxy(document.body, {
                        scrollTop(value) {
                            if (arguments.length) {
                                // lenis.scroll is getter-only in some Lenis versions — use scrollTo if available
                                if (lenis && typeof lenis.scrollTo === 'function') {
                                    lenis.scrollTo(value);
                                } else {
                                    // fallback to native scroll if Lenis doesn't expose scrollTo
                                    window.scrollTo({ top: value, behavior: 'auto' });
                                }
                            }
                            return (lenis && typeof lenis.scroll === 'number') ? lenis.scroll : (window.scrollY || document.documentElement.scrollTop);
                        },
                        getBoundingClientRect() {
                            return { top: 0, left: 0, width: window.innerWidth, height: window.innerHeight };
                        }
                    });

                    ScrollTrigger.defaults({ scroller: document.body });

                    window.addEventListener('resize', resize);

                    // Toggle Lenis scroll on nav-trigger click
                    const navTrigger = document.querySelector('.nav-trigger');
                    if (navTrigger) {
                        let isStopped = false;
                        navTrigger.addEventListener('click', () => {
                            if (isStopped) {
                                lenis.start();
                            } else {
                                lenis.stop();
                            }
                            isStopped = !isStopped;
                        });
                    }
                }
            }

            // Initialize Lenis for smooth scrolling
            initLenis();

            //Popup Search
            $('#search-menu-wrapper').removeClass('toggled');

            $('#search-icon').on('click', function (e) {
                e.stopPropagation();
                $('#search-menu-wrapper').toggleClass('toggled');
                $("#popup-search").focus();
            });

            $('#search-menu-wrapper input').on('click', function (e) {
                e.stopPropagation();
            });

            $('#search-menu-wrapper, body').on('click', function () {
                $('#search-menu-wrapper').removeClass('toggled');
            });

            if ($('body').hasClass("admin-bar")) {
                $('body').addClass('header-position');
            }

            var $body = $('body');
            var $popup = $('.canvas-menu-wrapper');

            $("#page-open-main-menu").on('click', function (e) {
                e.preventDefault();
                $popup.addClass('open');
                $(".bc-hamburger").addClass('active');
                $body.addClass('page-popup-open');
                $("html").addClass("no-scroll sidebar-open").height(window.innerHeight + "px");
            });

            $("#page-close-main-menu").on('click', function (e) {
                e.preventDefault();
                $('.mask-overlay').remove();
                $body.removeClass('page-popup-open');
                $popup.removeClass('open');
                $('.sub-menu, .sub-menu-wide').removeAttr('style');
                $("html").removeClass("no-scroll sidebar-open").height("auto");
                $(".bc-hamburger").removeClass('active');
                $('.sub-menu, .sub-menu-wide').removeAttr('style');
                $('.has-submenu .menu-link').removeClass('active');
            });

            $('.mobile-menu-icon').on('click', function (event) {
                event.preventDefault();

                var mask = '<div class="mask-overlay">';
                $(mask).hide().appendTo('body').fadeIn('fast');
                $('.header-inner').addClass('menu-open');
                $('body').addClass('no-scroll');
                $(this).addClass('active');

            });


            // Close menu
            $('#site-content').on('click', '.close-menu', function (event) {
                event.preventDefault();

                $('.header-inner').removeClass('menu-open');
                $('.mobile-menu-icon').removeClass('active');
                $('body').removeClass('no-scroll');

                // Remove mask
                $('.mask-overlay').remove();
            });


            if ($("#wpadminbar").length && $(window).width() < 768) {
                $("#wpadminbar").css({
                    position: "fixed",
                    top: "0"
                })
            }

            $('.quantity .input-text').on('keyup', function () {
                var $button = $(this).parent().next().next(),
                    $max = parseInt($(this).attr('max')),
                    $val = parseInt($(this).val());
                if ($val <= $max) {
                    $button.attr('data-quantity', $val);
                }
            });

            $('body').on('click', '.quantity .plus-button', function (e) {
                var $input = $(this).parent().parent().find('input.input-text'),
                    $quantity = parseInt($input.attr('max')),
                    $step = parseInt($input.attr('step')),
                    $val = parseInt($input.val()),
                    $button = $(this).parent().parent().next().next();
                if (($quantity !== '') && ($quantity <= $val + $step)) {
                    $('.quantity .plus-button').css('pointer-events', 'none');
                }
                if ($val + $step > $quantity) return;
                $input.val($val + $step);

                $input.trigger('change');
                if ($('.btn-atc').hasClass('atc-popup')) {
                    $button.attr('data-quantity', $val + $step);
                }
            });

            $('body').on('click', '.quantity .minus-button', function (e) {
                var $input = $(this).parent().parent().find('input.input-text'),
                    $step = parseInt($input.attr('step')),
                    $val = parseInt($input.val()) - $step,
                    $button = $(this).parent().parent().next().next();

                if ($val < $step) $val = $step;
                $input.val($val);

                $('.quantity .plus-button').removeAttr('style');

                $input.trigger('change');
                if ($('.btn-atc').hasClass('atc-popup')) {
                    $button.attr('data-quantity', $val);
                }
            });


        },

        /*===========================================*/
        /*=           Handle Sticky Header          =*/
        /*===========================================*/

        stickyHeader: function () {
            var $header = $('.main-header');

            if (!$header.length) return;

            var isStickyEnabled = $header.data('sticky-header') === true;
            var options = $header.data('sticky-options') || {};
            var disableOnMobile = options.disableOnMobile === true;

            function isMobile() {
                return $(window).width() <= 1024;
            }

            let lastScrollTop = 0;

            function handleSticky() {
                if (!isStickyEnabled) return;

                var scrollTop = $(window).scrollTop();

                // Mobile disable check
                if (disableOnMobile && isMobile()) {
                    $header.removeClass('is-stuck').addClass('is-not-stuck');
                    return;
                }

                // Basic sticky toggle
                if (scrollTop >= 150) {
                    $header.removeClass('is-not-stuck').addClass('is-stuck');
                } else {
                    $header.removeClass('is-stuck').addClass('is-not-stuck');

                }

                // Smart sticky scroll direction toggle
                if ($header.hasClass('bc-smart-sticky-header')) {
                    if (scrollTop > lastScrollTop) {
                        // Scrolling down
                        $header.removeClass('bc-smart-sticky-show').addClass('bc-smart-sticky-hide');
                    } else {
                        // Scrolling up
                        $header.removeClass('bc-smart-sticky-hide').addClass('bc-smart-sticky-show');
                    }
                }

                lastScrollTop = scrollTop;
            }

            $(window).on('scroll resize', handleSticky);
            handleSticky(); // Initial call
        },

        /*===========================================*/
        /*=           handle Mobile Header          =*/
        /*===========================================*/

        HandleMobileHeader: function () {

            if (RATLI.header && RATLI.header.length) {

                if (RATLI.isMobileMenu) {
                    RATLI.header.addClass('mobile-header');
                    RATLI.body.addClass('is-mobile-menu');
                    setTimeout(function () {
                        $('.main-nav').addClass('unhidden');
                    }, 300);
                } else {
                    RATLI.header.removeClass('mobile-header');
                    RATLI.body.removeClass('is-mobile-menu');
                    $('.main-nav').addClass('visible');
                }
            }
        },

        /*===========================================*/
        /*=           Return to Top Button         =*/
        /*===========================================*/

        ReturnToTop: function () {
            var mptScrollTop = document.querySelector(".bc-scroll-top");
            if (mptScrollTop != null) {
                var scrollProgressPatch = document.querySelector(".bc-scroll-top path");
                var pathLength = scrollProgressPatch.getTotalLength();
                var offset = 50;
                scrollProgressPatch.style.transition = scrollProgressPatch.style.WebkitTransition = "none";
                scrollProgressPatch.style.strokeDasharray = pathLength + " " + pathLength;
                scrollProgressPatch.style.strokeDashoffset = pathLength;
                scrollProgressPatch.getBoundingClientRect();
                scrollProgressPatch.style.transition = scrollProgressPatch.style.WebkitTransition =
                    "stroke-dashoffset 10ms linear";
                window.addEventListener("scroll", function (event) {
                    var scroll = document.body.scrollTop || document.documentElement.scrollTop;
                    var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                    var progress = pathLength - (scroll * pathLength) / height;
                    scrollProgressPatch.style.strokeDashoffset = progress;
                    var scrollElementPos = document.body.scrollTop || document.documentElement.scrollTop;
                    if (scrollElementPos >= offset) {
                        mptScrollTop.classList.add("progress-done");
                    } else {
                        mptScrollTop.classList.remove("progress-done");
                    }
                });
                mptScrollTop.addEventListener("click", function (e) {
                    e.preventDefault();
                    window.scroll({
                        top: 0,
                        left: 0,
                        behavior: "smooth",
                    });
                });
            }
        },

        OnClickCallActionAnchor: function () {
            let anchorButtons = $('.bc-btn-local-scroll');
            if (!anchorButtons.length) return
            $(anchorButtons).on('click', function (e) {
                e.preventDefault();
                let target = $(this).attr('href');
                let offset = parseInt($(this).attr('data-target-offset'));
                if ($(target).length) {
                    $('html, body').animate({
                        scrollTop: $(target).offset().top + offset
                    }, 1000);
                }
            });
        },

        /*==========================================*/
        /*=           handle Fixed Header          =*/
        /*==========================================*/

        HandleFixedHeader: function () {

            RATLI.init();
            var fixed = RATLI.headerFixed;

            if ($(document).scrollTop() > fixed.initialOffset) {

                if ((!RATLI.isMobileMenu && fixed.enabled && !fixed.value) ||
                    (RATLI.isMobileMenu && fixed.mobileEnabled && !fixed.mobileValue)) {

                    if (RATLI.isMobileMenu) {
                        fixed.mobileValue = true;
                    } else {
                        fixed.value = true;
                    }
                    RATLI.header.addClass('header-fixed no-transition');
                }

            } else if (fixed.value || fixed.mobileValue) {

                fixed.value = false;
                fixed.mobileValue = false;

                RATLI.header.removeClass('header-fixed');

            }

            // Effect appearance
            if ($(document).scrollTop() > fixed.initialOffset + 50) {
                RATLI.header.removeClass('no-transition').addClass('showed');
            } else {
                RATLI.header.removeClass('showed').addClass('no-transition');
            }
        },

        /*==================================*/
        /*=           Progressbar          =*/
        /*==================================*/
        progressBar: function () {
            if ($('.skill-wrapper').length) {
                $('.skills').not('.active').each(function () {
                    if ($(window).scrollTop() >= $(this).offset().top - $(window).height() * 1) {
                        $(this).addClass('active');
                        $(this).find('.skill').each(function () {
                            var procent = $(this).attr('data-value');
                            $(this).find('.active-line').css('width', procent + '%');
                        });
                    }
                });
            }
        },

        /*=====================================*/
        /*=           Section Switch          =*/
        /*=====================================*/

        sectionSwitch: function () {
            $('.page-scroll, .site-header .menu li a, .canvas-nav .site-main-menu li a').on('click', function () {
                if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
                    var target = $(this.hash);
                    if (target.length > 0) {

                        target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                        $('html,body').animate({
                            scrollTop: target.offset().top - 130
                        }, 1000);
                        return false;
                    }
                }
            });

            $('[data-type="section-switch"], .gp-btn, .saasiva-main-menu li a, .site-main-menu > li > a').on('click', function () {
                if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
                    var target = $(this.hash);
                    if (target.length > 0) {

                        target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                        $('html,body').animate({
                            scrollTop: target.offset().top
                        }, 1000);
                        return false;
                    }
                }
            });
        },

        /*=========================================*/
        /*=           Swiper Slider Init          =*/
        /*=========================================*/

        swiperInit: function () {
            if ($('.related-product-swiper').length) {
                $('.related-product-swiper').each(function () {
                    var $this = $(this);
                    var swiper = new Swiper($this, {
                        loop: true,
                        speed: 1000,
                        autoplay: {
                            delay: 5000,
                            disableOnInteraction: false
                        },
                        pagination: {
                            el: '.swiper-pagination',
                            clickable: true,
                        },
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        breakpoints: {
                            0: {
                                slidesPerView: 1.25,
                                spaceBetween: 16
                            },
                            768: {
                                slidesPerView: 2,
                                spaceBetween: 20
                            },
                            992: {
                                slidesPerView: 4,
                                spaceBetween: 30
                            }
                        }
                    });
                });
            }


            var swiper = new Swiper('.related-post-slider', {
                loop: false,
                speed: 1000,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false
                },
                pagination: {
                    el: '.post-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.post-button-next',
                    prevEl: '.post-button-prev',
                },
                breakpoints: {
                    0: {
                        slidesPerView: 1.25,
                        spaceBetween: 16
                    },
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 20
                    },
                    992: {
                        slidesPerView: 3,
                        spaceBetween: 30
                    }
                }
            });

            $('.related-post-slider').each(function () {
                var $this = $(this);
                var swiper = new Swiper($this, {
                    loop: true,
                    speed: 1000,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    breakpoints: {
                        0: {
                            slidesPerView: 1.25,
                            spaceBetween: 16
                        },
                        768: {
                            slidesPerView: 2,
                            spaceBetween: 20
                        },
                        992: {
                            slidesPerView: 4,
                            spaceBetween: 30
                        }
                    }
                });
            });

            var swiper = new Swiper('.product-description-slider', {
                slidesPerView: 1,
                loop: true,
                speed: 1000,
                autoplay: {
                    delay: 9000,
                    disableOnInteraction: false
                },
                navigation: {
                    nextEl: '.product-des-next',
                    prevEl: '.product-des-prev',
                },
            });
        },

        /*=================================*/
        /*=           Contact Form         =*/
        /*=================================*/
        ContactFrom: function () {
            $('[data-saasiva-form]').each(function () {
                var $this = $(this);
                $('.form-result', $this).css('display', 'none');

                $this.submit(function () {
                    $('button[type="submit"]', $this).addClass('clicked');
                    // Create a object and assign all fields name and value.
                    var values = {};
                    const security = $('.saasiva-newsletter-security').data('security');
                    values["nonce"] = security;

                    $('[name]', $this).each(function () {
                        var $this = $(this),
                            $name = $this.attr('name'),
                            $value = $this.val();
                        values[$name] = $value;
                    });

                    // Make Request
                    $.ajax({
                        url: $this.attr('action'),
                        type: 'POST',
                        data: values,
                        success: function success(data) {

                            if (data.error == true) {
                                $('.form-result', $this).addClass('alert-warning').removeClass('alert-success alert-danger').css('display', 'block');
                            } else {
                                $('.form-result', $this).addClass('alert-success').removeClass('alert-warning alert-danger').css('display', 'block');
                            }
                            $('.form-result > .content', $this).html(data.message);
                            $('button[type="submit"]', $this).removeClass('clicked');
                        },
                        error: function error() {
                            $('.form-result', $this).addClass('alert-danger').removeClass('alert-warning alert-success').css('display', 'block');
                            $('.form-result > .content', $this).html('Sorry, an error occurred.');
                            $('button[type="submit"]', $this).removeClass('clicked');
                        }
                    });
                    return false;
                });

            });
        }
    };

    FOLIOCRAVE.documentOnReady = {
        init: function () {
            FOLIOCRAVE.initialize.init();
        },
    };

    FOLIOCRAVE.documentOnLoad = {
        init: function () {
            RATLI.init();
            FOLIOCRAVE.initialize.HandleMobileHeader();
            $("#preloader").fadeOut("slow");
        },
    };

    FOLIOCRAVE.documentOnResize = {
        init: function () {
            if ($("#wpadminbar").length && $(window).width() < 768) {
                $("#wpadminbar").css({
                    position: "fixed",
                    top: "0"
                })
            }
            RATLI.resize();
            FOLIOCRAVE.initialize.HandleMobileHeader();
            FOLIOCRAVE.initialize.HandleFixedHeader();
        },
    };

    FOLIOCRAVE.documentOnScroll = {
        init: function () {
            FOLIOCRAVE.initialize.HandleFixedHeader();

            if ($(window).scrollTop() > 300) {
                $('.return-to-top').addClass('back-top');
            } else {
                $('.return-to-top').removeClass('back-top');
            }

        },
    };

    // Initialize Functions
    $(document).ready(FOLIOCRAVE.documentOnReady.init);
    $(window).on('load', FOLIOCRAVE.documentOnLoad.init);
    $(window).on('resize', FOLIOCRAVE.documentOnResize.init);
    $(window).on('scroll', FOLIOCRAVE.documentOnScroll.init);

})(jQuery);
