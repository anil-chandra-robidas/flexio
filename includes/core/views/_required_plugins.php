<div class="panel-plugins">
    <?php

    $_themename_tgmpa_plugins = TGM_Plugin_Activation::$instance->is_tgmpa_complete();
    if ($_themename_tgmpa_plugins) {
        TGM_Plugin_Activation::$instance->install_plugins_page();
    }
    ?>
</div>