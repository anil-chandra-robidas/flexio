<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

?>
<div class="themepanel-content">
	<div class="themepanel-plugins">
		<div class="themepanle-plugins-item">
			<?php if (current_user_can('activate_plugins')) {
				// Check for Plugin updates
				wp_update_plugins();
				//Activate
				if (isset($_GET['active_plugin_slug'])) {
					if (empty($_GET['api_plugin_update_nonce']) || wp_verify_nonce($_GET['api_plugin_update_nonce'],'bc-plugins-nonce') === false) {
						echo 'Permission denied';
						die;
					}

					$active_plugin_slug = $_GET['active_plugin_slug'];
					if (!empty($active_plugin_slug)) {
						$plugins = TGM_Plugin_Activation::$instance->plugins;

						foreach ( $plugins as $plugin ) {
							if ($plugin['slug'] == $active_plugin_slug) {
								activate_plugins($plugin['file_path']);
			                    ?>
								<script type="text/javascript">
									window.location = "admin.php?page=_panelsubslug_plugins";
								</script>
							<?php
								break;
							}
						}
					}
				}
				//Deactivate
				if (isset($_GET['deactivate_plugin_slug'])) {

					if (empty($_GET['api_plugin_update_nonce']) || wp_verify_nonce($_GET['api_plugin_update_nonce'],'bc-plugins-nonce' ) === false) {
						echo 'Permission denied';
						die;
					}

					$deactivate_plugin_slug = $_GET['deactivate_plugin_slug'];
					if (!empty($deactivate_plugin_slug)) {
						$plugins = TGM_Plugin_Activation::$instance->plugins;
						foreach (
							$plugins as $plugin ) {
							if ($plugin['slug'] == $deactivate_plugin_slug) {
								deactivate_plugins($plugin['file_path']);
							?>
								<script type="text/javascript">
									window.location = "admin.php?page=_panelsubslug_plugins";
								</script>
				            <?php
								break;
							}
						}
					}
				}
			}

			$_themename_tgma_obj = TGM_Plugin_Activation::$instance;
			$_themename_tgma_plugins = $_themename_tgma_obj->plugins;
			$sorted_plugins = array();

			foreach ($_themename_tgma_plugins as $key => $_themename_tgmp_plugin) {
				$sorted_plugins[] = $_themename_tgmp_plugin;
			}

			$_themename_tgma_plugins = array_merge($sorted_plugins, []);


//			echo '<pre>';
//			print_r($_themename_tgma_plugins);
//			echo '</pre>';
//
//            wp_die();

			foreach ($_themename_tgma_plugins as $_key => $_themename_tgmp_plugin) :
				$pl_status_class = 'bc-plugins-status-not-installed';

				if ($_themename_tgma_obj->is_plugin_installed($_themename_tgmp_plugin['slug'])) {
					if ($_themename_tgma_obj->is_plugin_installed($_themename_tgmp_plugin['slug'])) {
						$pl_status_class = 'bc-plugins-status-active';
					}
					if (!$_themename_tgma_obj->is_plugin_active($_themename_tgmp_plugin['slug'])) {
						$pl_status_class = 'bc-plugins-status-inactive';
					}

					if ($_themename_tgma_obj->does_plugin_require_update($_themename_tgmp_plugin['slug']) && $_themename_tgma_obj->does_plugin_have_update($_themename_tgmp_plugin['slug'])) {
						$pl_status_class = 'bc-plugins-status-update';
					}
				} else {
					$pl_status_class = 'bc-plugins-status-not-installed';
				}
				?>
				<div class="themepanle-plugin <?php echo esc_attr($pl_status_class) ?>">
					<?php
					$_themename_tgmp_plugin_source = '';
					if (isset($_themename_tgmp_plugin['source'])) {
						$_themename_tgmp_plugin_source = $_themename_tgmp_plugin['name'];
					}
					?>
					<?php if (!empty($_themename_tgmp_plugin['img'])) : ?>
						<div class="plugin-thumb">
							<img class="plugin-image" src="<?php echo esc_url($_themename_tgmp_plugin['img']); ?>"
								alt="<?php echo esc_html($_themename_tgmp_plugin['name']); ?>">
						</div>
					<?php endif; ?>

					<div class="plugin-information">
						<div class="plugin-status plugin-small-status">
							<?php
							if ($_themename_tgma_obj->is_plugin_installed($_themename_tgmp_plugin['slug']) && !$_themename_tgma_obj->is_plugin_active($_themename_tgmp_plugin['slug'])) : ?>
								<div class="plugin-status-content plugin-tag status-deactive">
									<?php echo esc_html__('Deactive', '_themename'); ?>
								</div>
							<?php elseif ($_themename_tgma_obj->is_plugin_installed($_themename_tgmp_plugin['slug']) && $_themename_tgma_obj->is_plugin_active($_themename_tgmp_plugin['slug'])): ?>
								<div class="plugin-status-content plugin-tag status-active">
									<?php echo esc_html__('Active', '_themename'); ?>
								</div>
							<?php endif; ?>
							<?php if ($_themename_tgmp_plugin['required']) : ?>
								<div class="plugin-status-content plugin-tag status-required">
									<?php echo esc_html__('Required', '_themename'); ?>
								</div>
							<?php else : ?>
								<div class="plugin-status-content plugin-tag status-optional">
									<?php echo esc_html__('Optional', '_themename'); ?>
								</div>
							<?php endif; ?>

						</div>
						<?php
						$plugins_icon = _themename_get_plugins_versions_icons($_themename_tgmp_plugin['file_path']);
						?>
						<?php if (isset($plugins_icon) && !empty($plugins_icon)) : ?>
							<div class="plugins-overlay">
								<img src="<?php echo esc_url($plugins_icon); ?>" alt="icon">
							</div>
						<?php endif; ?>
						<h3 class="plugin-title"><?php echo esc_html($_themename_tgmp_plugin['name']); ?></h3>
						<?php if (isset($_themename_tgmp_plugin['file_path'])) :
							$current_version = _themename_get_plugins_current_versions($_themename_tgmp_plugin['file_path']);
							//$update_version = _themename_get_plugins_update_versions($_themename_tgmp_plugin['file_path']);
							$update_version = $_themename_tgmp_plugin['version'];
						?>
							<div class="plugins-versions">
								<?php if (!empty($current_version)) : ?>
									<p class="plugin-version current-versions">Current(v): <?php echo esc_attr($current_version); ?></p>
								<?php endif; ?>
								<?php if (!empty($update_version)) :

									if (current_user_can('update_plugins') && $_themename_tgma_obj->is_plugin_active($_themename_tgmp_plugin['slug']) && version_compare(
										$current_version,
										$update_version,
										'<'
									)):
								?>
										<p class="plugin-version update-versions"><a href="<?php
																																				echo esc_url(wp_nonce_url(
																																					add_query_arg(
																																						array(
																																							'page'          => urlencode(TGM_Plugin_Activation::$instance->menu),
																																							'plugin'        => urlencode($_themename_tgmp_plugin['slug']),
																																							'plugin_name'   => urlencode($_themename_tgmp_plugin['name']),
																																							'plugin_source' => urlencode($_themename_tgmp_plugin_source),
																																							'tgmpa-update'  => 'update-plugin',
																																							'return_url'    => '_panelsubslug_plugins'
																																						),
																																						admin_url('themes.php')
																																					),
																																					'tgmpa-update',
																																					'tgmpa-nonce'
																																				));
																																				?>" class="plugin-version-updates">Update(v): <?php echo esc_attr($update_version); ?></a></p>
								<?php endif;
								endif; ?>
							</div>
						<?php endif; ?>
					</div>
					<div class="plugin-actions">
						<?php if (!empty($update_version)) : if (current_user_can('update_plugins') && $_themename_tgma_obj->is_plugin_active($_themename_tgmp_plugin['slug']) && version_compare(
								$current_version,
								$update_version,
								'<'
							)) : ?>
								<a href="<?php
													echo esc_url(wp_nonce_url(
														add_query_arg(
															array(
																'page'          => urlencode(TGM_Plugin_Activation::$instance->menu),
																'plugin'        => urlencode($_themename_tgmp_plugin['slug']),
																'plugin_name'   => urlencode($_themename_tgmp_plugin['name']),
																'plugin_source' => urlencode($_themename_tgmp_plugin_source),
																'tgmpa-update'  => 'update-plugin',
																'return_url'    => '_panelsubslug_plugins'
															),
															admin_url('themes.php')
														),
														'tgmpa-update',
														'tgmpa-nonce'
													));
													?>" class="plugins-button plugins-update"><span><?php echo esc_html__('Update to ', '_themename') . esc_attr($update_version); ?></span></a>
						<?php endif;
						endif; ?>
						<?php if (current_user_can('install_plugins') && !$_themename_tgma_obj->is_plugin_installed($_themename_tgmp_plugin['slug'])) : ?>
							<a href="<?php
												echo esc_url(wp_nonce_url(
													add_query_arg(
														array(
															'page'          => urlencode(TGM_Plugin_Activation::$instance->menu),
															'plugin'        => urlencode($_themename_tgmp_plugin['slug']),
															'plugin_name'   => urlencode($_themename_tgmp_plugin['name']),
															'plugin_source' => urlencode($_themename_tgmp_plugin_source),
															'tgmpa-install' => 'install-plugin',
															'return_url'    => '_panelsubslug_plugins'
														),
														admin_url('themes.php')
													),
													'tgmpa-install',
													'tgmpa-nonce'
												));
												?>" class="plugins-button plugins-install"><span><?php echo esc_html__('Install', '_themename'); ?></span></a>
						<?php endif; ?>
						<?php if (current_user_can('activate_plugins') && !$_themename_tgma_obj->is_plugin_active($_themename_tgmp_plugin['slug'])) : ?>
							<a href="<?php
												echo esc_url(
													add_query_arg(
														array(
															'page'                    => urlencode('_panelsubslug_plugins'),
															'active_plugin_slug'      => urlencode($_themename_tgmp_plugin['slug']),
															'api_plugin_update_nonce' => wp_create_nonce('bc-plugins-nonce')
														),
														admin_url('admin.php')
													)
												);
												?>" class="plugins-button plugins-activate"><span><?php echo esc_html__('Activate', '_themename'); ?></span></a>
						<?php endif; ?>
						<?php if (current_user_can('activate_plugins') && $_themename_tgma_obj->is_plugin_active($_themename_tgmp_plugin['slug'])) : ?>
							<a href="<?php
												echo esc_url(
													add_query_arg(
														array(
															'page'                    => urlencode('_panelsubslug_plugins'),
															'deactivate_plugin_slug'  => urlencode($_themename_tgmp_plugin['slug']),
															'api_plugin_update_nonce' => wp_create_nonce('bc-plugins-nonce')
														),
														admin_url('admin.php')
													)
												);
												?>" class="plugins-button plugins-deactivate"><span><?php echo esc_html__('Deactivate', '_themename'); ?></span></a>
						<?php endif; ?>


					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>