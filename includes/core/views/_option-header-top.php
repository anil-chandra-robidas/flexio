<?php $_themename_version = _ThemeName_Options::get_option('_themename_version'); ?>
<div class="themepanel-header">
	<div class="themepanel-header-wrap">
		<h2 class="panel-title"><?php echo _themename_get_string('active_licence', 'active_licence_title') ?>
			<span><?php echo _themename_get_string('theme', 'system_themeversion') . ' ' . $_themename_version ?> </b></span>
		</h2>
		<p class="sub-title"><?php echo _themename_get_string('active_licence', 'active_licence_subtitle') ?></p>
	</div>
</div>