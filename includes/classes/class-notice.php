<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class _ThemeName_Notice
{
    static function error($file, $message, $more_data = '')
    {
        ob_start();


        echo '<strong class="bc-error-title">error error:</strong><br>' . $message;

        echo '<br>' . $file;
        if (!empty($more_data)) {
            echo '<br><br><pre>';
            echo 'more data:' . PHP_EOL;
            print_r($more_data);
            echo '</pre>';
        }

        $buffer = ob_get_clean();

        if (is_user_logged_in() and current_user_can('switch_themes')) {
?>
            <style>
                .bc-error-title {
                    color: #ee5734;
                }

                .bc-wp-error {
                    background-color: #e4e4e4;
                    font-size: 12px;
                    padding: 10px;
                    white-space: pre-wrap;
                    word-break: break-all;
                }

                .bc-wp-error a {
                    background-color: #ee5734;
                    color: white;
                    font-size: 12px;
                    padding: 5px 10px;
                    margin-top: 5px;
                    margin-bottom: 5px;
                    display: inline-block;
                }

                .bc-wp-error pre {
                    display: none;
                    font-size: 12px;
                    line-height: 13px;
                }

                .bc-wp-error-show {
                    display: block !important;
                }
            </style>


            <div class="bc-wp-error">
                <?php printf('%1$s', $buffer) ?>
                <pre>
                        <?php print_r(@debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 7)); ?>
                    </pre>

            </div>
        <?php } else {
            echo '
		    <!--
		        Error: ' . $buffer . ' (rara-error)
		    -->
		    ';
        }
    }
}
