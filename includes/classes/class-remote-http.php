<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}
class _ThemeName_Remote_HTTP
{

	const http_request_timeout = 30;
	const run_test_on_fail_after = 10;

	private static $get_url_channels = array(
		'wordpress'
	);

	static function get_page($url, $caller_id = '')
	{
		$_themename_remote_http = _ThemeName_Options::get_array('_themename_remote_http');

		// see if we have a manual channel
		if (!empty($_themename_remote_http['manual_channel'])) {
			//return here
			return self::get_page_via_channel($url, $caller_id, $_themename_remote_http['manual_channel']);
		}

		// check if the test ran
		if (isset($_themename_remote_http['test_status'])) {
			// the test ran

			if ($_themename_remote_http['test_status'] == 'all_fail') {
				// all the tests fail, see if the requiered time passed to run all of them again
				if (time() - $_themename_remote_http['test_time'] > self::run_test_on_fail_after) {
					// run the test again
					$channel_that_passed = '';
					$test_result = self::run_test($url, $caller_id, $channel_that_passed);

					$_themename_remote_http['test_time'] = time();
					if ($test_result !== false) {

						$_themename_remote_http['test_status'] = $channel_that_passed;
						_ThemeName_Options::update_array('_themename_remote_http', $_themename_remote_http); // save new status
						return $test_result;
					} else {
						$_themename_remote_http['test_status'] = 'all_fail';
						_ThemeName_Options::update_array('_themename_remote_http', $_themename_remote_http); // save new status
						return false;
					}
				} else {
					return false; // no working channels, and we have to wait more
				}
			} else {
				return self::get_page_via_channel($url, $caller_id, $_themename_remote_http['test_status']);
			}
		} else {
			// the test was not run
			$channel_that_passed = '';
			$test_result = self::run_test($url, $caller_id, $channel_that_passed);

			$_themename_remote_http['test_time'] = time();
			if ($test_result !== false) {
				$_themename_remote_http['test_status'] = $channel_that_passed;
				_ThemeName_Options::update_array('_themename_remote_http', $_themename_remote_http); //save
				return $test_result;
			} else {
				$_themename_remote_http['test_status'] = 'all_fail';
				_ThemeName_Options::update_array('_themename_remote_http', $_themename_remote_http); //save
				return false;
			}
		}
	}

	private static function run_test($url, $caller_id, &$channel_that_passed)
	{
		if (!isset($caller_id)) {
			$caller_id = '';
		}
		foreach (self::$get_url_channels as $channel) {
			$response = self::get_page_via_channel($url, $caller_id, $channel);
			if ($response !== false) {
				$channel_that_passed = $channel;
				return $response;
			}
		}

		return false;
	}

	private static function get_page_via_channel($url, $caller_id = '', $channel = '')
	{
		switch ($channel) {
			case 'wordpress':
				return self::get_url_wordpress($url, $caller_id);
				break;
		}

		return false;
	}

	private static function get_url_wordpress($url, $caller_id = '')
	{
		$response = wp_remote_get($url, array(
			'timeout' => self::http_request_timeout,
			'sslverify' => false,
			'headers' => array('Accept-language' => 'en'),
			'user-agent' => 'Mozilla/5.0 (Windows NT 6.3; WOW64; rv:35.0) Gecko/20100101 Firefox/35.0'
		));

		if (is_wp_error($response)) {
			return false;
		}

		$_themename_request_result = wp_remote_retrieve_body($response);
		if ($_themename_request_result == '') {
			return false;
		}
		return $_themename_request_result;
	}
}
