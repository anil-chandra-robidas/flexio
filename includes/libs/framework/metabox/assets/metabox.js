let postFormat = $("input[name='post_format']:checked").val();
postFormtSwitcher(postFormat);
$('.post-format').on('change', function (event) {
  let postFormat = $("input[name='post_format']:checked").val();
  postFormtSwitcher(postFormat);
});
function postFormtSwitcher(postFormat) {
  if (postFormat == 0 || postFormat == 'image') {
    $('.csf-nav .format-audio').hide();
    $('.csf-nav .format-audio').hide();
    $('.csf-nav .format-video').hide();
    $('.csf-nav .format-gallery').hide();
    $('.csf-nav .format-quote').hide();
    $('.csf-nav .format-link').hide();
  }
  else {
    if (postFormat == 'audio') {
      $('.csf-nav .format-audio').show();
      $('.csf-nav .format-video, .csf-nav .format-gallery, .csf-nav .format-quote, .csf-nav .format-link').hide();
    }
    else if (postFormat == 'video') {
      $('.csf-nav .format-video').show();
      $('.csf-nav .format-audio, .csf-nav .format-gallery, .csf-nav .format-quote, .csf-nav .format-link').hide();
    }
    else if (postFormat == 'gallery') {
      $('.csf-nav .format-gallery').show();
      $('.csf-nav .format-audio, .csf-nav .format-video, .csf-nav .format-quote, .csf-nav .format-link').hide();
    }
    else if (postFormat == 'quote') {
      $('.csf-nav .format-quote').show();
      $('.csf-nav .format-audio, .csf-nav .format-video, .csf-nav .format-gallery, .csf-nav .format-link').hide();
    }
    else if (postFormat == 'link') {
      $('.csf-nav .format-link').show();
      $('.csf-nav .format-audio, .csf-nav .format-video, .csf-nav .format-gallery, .csf-nav .format-quote').hide();
    }
  }
}