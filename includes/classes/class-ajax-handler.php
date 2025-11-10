<?php
if (! defined('ABSPATH')) {
	exit;
}

/**
 * _ThemeName AJAX Handler
 *
 *
 * @class        _ThemeName_Ajax_Handler
 * @version      1.0
 * @category     Class
 * @author       ThemeCrave
 */

if (! class_exists('_ThemeName_Ajax_Handler')) {
	class _ThemeName_Ajax_Handler
	{
		private static $instance = null;

		public static function get_instance()
		{
			if (null == self::$instance) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		public function __construct()
		{
			add_action('wp_ajax_handle_post_like', [$this, 'handle_post_like']);
			add_action('wp_ajax_nopriv_handle_post_like', [$this, 'handle_post_like']);
		}


		public function handle_post_like() {
			check_ajax_referer('_themename_nonce', 'nonce');

			$post_id = intval($_POST['post_id']);
			if (!$post_id || get_post_status($post_id) != 'publish') {
				wp_send_json_error(['message' => 'Invalid post.']);
			}

			$like_count = get_post_meta($post_id, '_like_count', true);
			$like_count = $like_count ? intval($like_count) : 0;

			$is_unlike = isset($_POST['unlike']) && $_POST['unlike'] == 1;

			if ($is_unlike) {
				$like_count = max(0, $like_count - 1); // Unlike (but not less than 0)
			} else {
				$like_count++; // Like
			}

			update_post_meta($post_id, '_like_count', $like_count);

			wp_send_json_success(['like_count' => $like_count]);
		}
	}

	_ThemeName_Ajax_Handler::get_instance();
}