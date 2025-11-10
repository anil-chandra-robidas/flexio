<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}
?>
<div class="themepanel-wrapper">
	<?php require_once(CONSTANT_FRAMEWORK . '/core/views/_option-header-top.php'); ?>
	<?php require_once(CONSTANT_FRAMEWORK . '/core/views/_option-header.php'); ?>

	<?php if ('saasiva' == $tab) : ?>
		<div class="themepanel-content">
			<h2>Welcome</h2>
		</div>
	<?php endif; ?>

	<?php
	if ('_panelsubslug_demos' == $tab) {
		if (defined('_themename_DEMO_LOAD')) {
			echo _themename_demo_views();
		}
	}
	?>

	<?php
	if ('_panelsubslug_update_status' == $tab && defined('TH_UPDATER_LOAD')) {
		_themename_update_views();
	}
	?>
	<?php
	if ('_panelsubslug_plugins' == $tab && defined('PL_UPDATER_LOAD')) {
		api_plugin_update_views();
	}
	?>

</div>