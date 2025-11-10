<?php if (defined('TH_UPDATER_LOAD')) : ?>
    <div class="themepanel-content">
        <?php
        $current_version = _ThemeName_Options::get_option('_themename_version');
        $new_update_available = false;
        $latest_version = _ThemeName_Options::get_option('theme_update_latest_version');

        if (!empty($latest_version)) {
            $latest_version = json_decode($latest_version, true);

            $latest_version_keys = array_keys($latest_version);
            if (is_array($latest_version_keys) && count($latest_version_keys)) {
                $latest_version_serial = $latest_version_keys[0];
                $latest_version_url = $latest_version[$latest_version_keys[0]];
                if (1 == version_compare($latest_version_serial, $current_version)) {
                    $new_update_available = true;
                }
            }
        }

        ?>
        <div class="bc-update-wrap">
            <div class="bc-updater-summery">
                <div class="bc-updater-summery-details width-30 bc-updater-summery-left">
                    <div class="panel_s">
                        <div class="panel-body">
                            <?php if ($new_update_available) : ?>
                                <h1 class="upgrade-title">Update is Available</h1>
                                <p>A new version of the <b><?php echo esc_html(CONSTANT_THEME) ?> Theme</b> is ready to be installed. See what's new
                                    here: <a href="https://api.themecrave.com/changelog/<?php echo CONSTANT_THEME ?>/" target="_blank">Changelog</a></p>
                                <div class="bc-update-version">
                                    <div class="bc-current-version bc-upgrade">
                                        <p>Current Version:</p>
                                        <span><?php echo esc_html($current_version); ?></span>
                                    </div>
                                    <div class="bc-updated-version bc-upgrade">
                                        <p><b>New Version:</b></p>
                                        <span><b class="version-notif"><?php echo esc_html($latest_version_serial); ?></b></span>
                                    </div>
                                </div>
                                <a class="button button-large button-primary bc-check-latest-updates" href="#">Check Updates</a>
                                <a class="button button-large button-primary bc-update-theme-to-latest" href="#" data-url="<?php echo esc_url($latest_version_url); ?>" data-changeurl="<?php echo esc_url(admin_url('update-core.php')) . '?action=do-theme-upgrade&update_theme=' . strtolower(preg_replace('~[\\\\/:*?"<>|/\s+/-]~', '', CONSTANT_THEME)) ?>" data-themename="<?php echo esc_html(CONSTANT_THEME); ?>" data-version="<?php echo esc_attr($latest_version_serial); ?>"><?php echo esc_html__('Install Update', '_themename'); ?></a>
                            <?php else : ?>
                                <h1 class="upgrade-title">You're up to date!</h1>
                                <p><?php echo CONSTANT_THEME . ' <b>' . CONSTANT_VERSION . '</b>' ?> is the newest version available.</p>
                                <a class="button button-large button-primary bc-check-latest-updates" href="#">Check Updates</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="bc-updater-summery-details width-70">
                    <?php
                    $versions = _ThemeName_Options::get_option('theme_update_versions');
                    if (!empty($versions)) :
                        $versions = json_decode($versions, true);
                    ?>
                        <div class="panel_s">
                            <div class="panel-body">
                                <table id="fcTable" class="table">
                                    <thead>
                                        <tr>
                                            <th width="10"><?php esc_html_e('#', '_themename'); ?></th>
                                            <th><?php esc_html_e('Title', '_themename'); ?></th>
                                            <th><?php esc_html_e('Version', '_themename'); ?></th>
                                            <th><?php esc_html_e('Actions', '_themename'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 0;
                                        foreach ($versions as $version) :
                                            foreach ($version as $version_id => $version_url) : $i++;
                                                $class = 'version-item ';
                                                if ($version_id === CONSTANT_VERSION) {
                                                    $class .= 'skip-version';
                                                }
                                        ?>
                                                <tr id="<?php echo esc_attr($i); ?>" class="<?php echo esc_attr($class); ?>">
                                                    <td width="10">
                                                        <?php echo esc_attr($i); ?>
                                                    </td>
                                                    <td><?php echo CONSTANT_THEME . '-' . $version_id ?></td>
                                                    <td><?php echo esc_html($version_id); ?></td>
                                                    <td>
                                                        <a href="#" data-url="<?php echo esc_url($version_url); ?>" data-changeurl="<?php echo esc_url(admin_url('update-core.php')) . '?action=do-theme-upgrade&update_theme=' . strtolower(preg_replace('~[\\\\/:*?"<>|/\s+/-]~', '', CONSTANT_THEME)) ?>" data-themename="<?php echo esc_html(CONSTANT_THEME); ?>" data-version="<?php echo esc_attr($version_id); ?>" class="button button-large button-primary bc-theme-to-rollback bc-update-theme-to-latest" title="Rollback">Roll Back</a>
                                                    </td>
                                                </tr>
                                        <?php endforeach;
                                        endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>