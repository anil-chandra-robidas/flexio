<?php
// Control core classes for avoid errors
if (class_exists('CSF')) {

    //
    // Create a widget 1
    //
    CSF::createWidget('fc_reccent_post_widget', array(
        'title'       => __('Saasiva Posts', '_themename'),
        'classname'   => 'bc-recent-post-widget',
        'description' => __('Place the Recent Posts widget in the sidebar.', '_themename'),
        'fields'      => array(

            array(
                'id'      => 'title',
                'type'    => 'text',
                'title'   => 'Title',
            ),

            // Posts per page
            array(
                'id'      => 'post_per_page',
                'type'    => 'number',
                'title'   => 'Text',
                'default' => 3,
            ),

            // Post Limit
            array(
                'id'      => 'title_limit',
                'type'    => 'number',
                'title'   => __('Title Limit', '_themename'),
                'default' => 10,
            ),

            // Order
            array(
                'id'          => 'order',
                'type'        => 'select',
                'title'       => __('Order', '_themename'),
                'placeholder' => 'Select an option',
                'options'     => array(
                    'asc'  => __('ASC', '_themename'),
                    'desc' => __('DESC', '_themename'),
                ),
                'default'     => 'asc',
            ),

            // Order By
            array(
                'id'          => 'orderby',
                'type'        => 'select',
                'title'       => __('Order By', '_themename'),
                'placeholder' => 'Select an option',
                'options'     => array(
                    'id'         => __('ID', '_themename'),
                    'title'      => __('Title', '_themename'),
                    'name'       => __('Name', '_themename'),
                    'date'       => __('Date', '_themename'),
                    'rand'       => __('Random', '_themename'),
                    'menu_order' => __('Menu Order', '_themename'),
                ),
                'default'     => 'title',
            ),

            array(
                'type'    => 'subheading',
                'content' => esc_html__('Style', '_themename'),
            ),
        )
    ));

    //
    // Front-end display of widget example 1
    // Attention: This function named considering above widget base id.
    //
    if (!function_exists('fc_reccent_post_widget')) {
        function fc_reccent_post_widget($args, $instance)
        {
            $before_widget = isset($args['before_widget']) ? $args['before_widget'] : '<div class="widget">';
            $after_widget  = isset($args['after_widget']) ? $args['after_widget'] : '</div>';
            $before_title  = isset($args['before_title']) ? $args['before_title'] : '<h3 class="widget-title">';
            $after_title   = isset($args['after_title']) ? $args['after_title'] : '</h3>';

            echo wp_kses_post($before_widget);

            if (!empty($instance['title'])) {
                //			    echo $before_title . apply_filters('widget_title', $instance['title']) . $after_title;
                echo wp_kses_post($args['before_title']) . apply_filters('widget_title', $instance['title']) . wp_kses_post($args['after_title']);
            }

            $posts_per_page = !empty($instance['post_per_page']) ? $instance['post_per_page'] : 5;
            $title_limit = !empty($instance['title_limit']) ? $instance['title_limit'] : 10;
            $order = !empty($instance['order']) ? $instance['order'] : 'asc';
            $orderby = !empty($instance['orderby']) ? $instance['orderby'] : 'date';

            $query_args = array(
                'posts_per_page' => $posts_per_page,
                'order'          => $order,
                'orderby'        => $orderby,
            );

            $recent_posts = new WP_Query($query_args);

            if ($recent_posts->have_posts()) {
                echo '<div class="bc-recent-post-list">';
                while ($recent_posts->have_posts()) {
                    $recent_posts->the_post();
                    echo '<article class="bc-recent-post">';
                    echo '<div class="bc-recent-post__thumbnail">';
                    if (has_post_thumbnail()) {
                        echo '<a href="' . get_the_permalink() . '">' . get_the_post_thumbnail(get_the_ID(), 'thumbnail') . '</a>';
                    }
                    echo '</div>';
                    echo '<div class="bc-recent-post__content">';
                    echo '<div class="bc-recent-post__meta">';
                    echo '<span class="bc-recent-post__date">' . get_the_date() . '</span>';
                    echo '</div>';
                    $post_title = get_the_title();
                    if (mb_strlen($post_title) > $title_limit) {
                        $post_title = mb_substr($post_title, 0, $title_limit) . '...';
                    }
                    echo '<h4 class="bc-recent-post__title"><a href="' . get_the_permalink() . '">' . esc_html($post_title) . '</a></h4>';
                    echo '</div>';
                    echo '</article>';
                }
                echo '</div>';
                wp_reset_postdata();
            } else {
                echo '<p>' . esc_html__('No recent posts found.', '_themename') . '</p>';
            }

            echo wp_kses_post($after_widget);
        }
    }
}
