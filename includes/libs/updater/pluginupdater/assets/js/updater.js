(function ($) {
  "use strict";
  // Update latest version
  $('body').on('click', '.bc-update-theme-to-latest', function (e) {
    e.preventDefault();
    var $this = $(this),
      themename = $this.data('themename'),
      dataVersion = $this.data('version'),
      dataUrl = $this.data('url'),
      changeurl = $this.data('changeurl'),
      data = {
        action: '_themename_change_theme_version',
        nonce: updateSetting._themename_nonce,
        version: dataVersion,
        url: dataUrl,
      };
    $.ajax({
      url: updateSetting.ajax_url,
      method: "post",
      data: data,
      success: function (response) {
        window.location.replace(changeurl);
      },
      error: function () {
        console.log("Oops! Something wrong, try again!");
      }
    });

    return false;
  });
  // Check latest update
  $('body').on('click', '.bc-check-latest-updates', function (e) {
    e.preventDefault();
    console.log('checking');
    var data = {
      action: '_themename_check_latest_version',
      nonce: updateSetting._themename_nonce,
    };
    $.ajax({
      url: updateSetting.ajax_url,
      method: "post",
      data: data,
      success: function (response) {
        location.reload();
      },
      error: function () {
        console.log("Oops! Something wrong, try again!");
      }
    });
    return false;
  });
})(jQuery);