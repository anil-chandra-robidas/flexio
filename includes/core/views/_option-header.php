<div class="nav-tabs">
    <ul>
        <?php
        $tab = isset($_GET['page']) ? $_GET['page'] : '_themename';
        ?>
        <li class="<?php echo '_themename' == $tab ? 'tab-active' : ''; ?>"><a href="?page=saasiva"><?php echo _themename_get_string('options_tab', 'tab_welcome'); ?></a></li>
        <li class="<?php echo '_panelsubslug_plugins' == $tab ? 'tab-active _panelsubslug_plugins_notification' : ' _panelsubslug_plugins_notification'; ?>"><a href="?page=_panelsubslug_plugins"><?php echo _themename_get_string('options_tab', 'tab_plugins'); ?></a></li>
        <li class="<?php echo '_panelsubslug_update_status' == $tab ? 'tab-active _themename_theme_notification' : ' _themename_theme_notification'; ?>"><a href="?page=_panelsubslug_update_status"><?php echo _themename_get_string('options_tab', 'tab_update_status'); ?><?php echo !empty(_themename_db_latest_version()) ? 1 : ''; ?></a></li>
        <li class="<?php echo '_panelsubslug_options' == $tab ? 'tab-active' : ''; ?>"><a href="?page=_panelsubslug_options"><?php echo _themename_get_string('options_tab', 'tab_theme_options'); ?></a></li>
    </ul>
</div>