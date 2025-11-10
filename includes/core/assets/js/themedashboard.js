(function ($) {
    "use strict";
    $(window).on("load", function () {
        _themename_settings.settings_tab();
        _themename_settings.handleSettingsSave();
        _themename_settings._themename_settings_disable();
    });

    var _themename_settings = {
        settings_tab: function () {
            $(document).on("click", ".settings-sidebar .sidebar-item", function () {
                var numberIndex = $(this).index();
                if (!$(this).is("active")) {
                    $(".settings-sidebar .sidebar-item").removeClass("active");
                    $(".sidebar-content .content-item").removeClass("active");

                    $(this).addClass("active");
                    $(".sidebar-content").find(".content-item:eq(" + numberIndex + ")").addClass("active");
                }
            });
        },
        _themename_settings_disable: function () {
            $(document).on("click", "._disabled_remove", function () {
                $(".save_extention").addClass("save-instant").removeAttr("disabled").css("cursor", "pointer");
            });
        },

        integration_elements: function () {
            $('.save_integration').on('click', function (e) {
                e.preventDefault();
                var $this = $(this),
                    $type = $this.data('layout'),
                    $form = $("#_themename_integration input[type=text]"),
                    data = {
                        action: '_themename__integration',
                        type: $type,
                        nonce: themeDashboard.nonce,
                        fields: $form.serialize()
                    };
                console.log($type);
                $.ajax({
                    url: themeDashboard.ajax_url,
                    type: "POST",
                    data: data,
                    beforeSend: function () {
                        $this.addClass('visible-ring');
                    },
                    success: function (res) {
                        console.log(res);
                        1 == res.success
                            ? _themename_settings._themename_settings_message("Success", "Setting successfully saved.", "success_popup")
                            : -1 == res.success
                                ? _themename_settings._themename_settings_message("Warning!", "Nonce Verification is incorrect.", "warning_popup")
                                : _themename_settings._themename_settings_message("Error!", "Settings could not be saved successfully.", "error_popup");
                        $(".save_extention").removeClass("save-instant");
                        $this.removeClass('visible-ring');
                    },
                    error: function () {
                        console.log("Oops! Something wrong, try again!");
                    }
                })
            });
        },
        save_elements_settings: function (action) {
            var $form = null;
            if ('extentions' === action) {
                $form = $('form#_themename_settings');
                action = '_themename__extention';
            } else if ('integration' === action) {
                $form = $('form#_themename_integration');
                action = '_themename__integration';
            }
            $.ajax({
                url: themeDashboard.ajax_url,
                type: "POST",
                data: {
                    action: action,
                    nonce: themeDashboard.nonce,
                    fields: $form.serialize(),
                },
                success: function (res) {
                    console.log('settings saved');
                },
                error: function (err) {
                    console.log(err);
                }
            })
        },
        handleSettingsSave: function () {

            $(" #_themename_settings .switcher input").on(
                'change',
                function () {
                    _themename_settings.save_elements_settings('extentions');
                }
            )

            $("#_themename_integration input, #_themename_integration select").change(
                function () {
                    _themename_settings.save_elements_settings('integration');
                }
            );

            $("#_themename_integration input[type=text]").on(
                'keyup',
                function () {
                    _themename_settings.save_elements_settings('integration');
                }
            )

        },
        _themename_settings_message: function (b, c, d) {
            b = void 0 === b ? "Thank You!" : b;
            c = void 0 === c ? "The changes were made successfully." : c;
            d = void 0 === d ? "success_popup" : d;
            $("._themename_settings_alert").addClass("popup-visible");
            $("body").addClass("_themename_alert_popup_close");
            $("._themename_settings_alert").addClass(d);
            $("#message").text(b);
            $("#message_text").text(c);
            $(document).on("click", "._themename_alert_popup_close .popup-visible", function () {
                $("._themename_settings_alert").removeClass("popup-visible");
            });

            setTimeout(function () {
                $("._themename_settings_alert").removeClass("popup-visible");
            }, 3e3);
        }
    }

}(jQuery));

