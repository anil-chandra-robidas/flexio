jQuery(document).ready(function($) {
    $('.post-like-toggle-btn').each(function() {
        var button = $(this);
        var postID = button.data('postid');

        // On page load, check localStorage and add "liked" class if already liked
        if (localStorage.getItem('liked_post_' + postID)) {
            button.addClass('liked');
        }
    });

    $('.post-like-toggle-btn').click(function() {
        var button = $(this);
        var postID = button.data('postid');
        var alreadyLiked = localStorage.getItem('liked_post_' + postID);


        $.ajax({
            type: 'POST',
            url: fc_ajax_obj.ajaxurl,
            data: {
                action: 'handle_post_like',
                post_id: postID,
                nonce: fc_ajax_obj.nonce,
                unlike: alreadyLiked ? 1 : 0,
            },
            success: function(response) {
                if (response.success) {
                    var likeCount = response.data.like_count;
                    button.find('.like-count').text(likeCount);

                    if (alreadyLiked) {
                        localStorage.removeItem('liked_post_' + postID); // Unlike
                        button.removeClass('liked'); // Remove "liked" class
                    } else {
                        localStorage.setItem('liked_post_' + postID, true); // Like
                        button.addClass('liked'); // Add "liked" class
                    }
                } else {
                    alert(response.data.message);
                }
            }
        });
    });
});
