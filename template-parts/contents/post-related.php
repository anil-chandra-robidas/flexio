<?php
$rel_section_show = _themename_option('rel_section_show', 'hide');
if ('show' !== $rel_section_show) {
	return;
}

$slider_nav = _themename_option('related_slider_arrows', 'yes');
$order = _themename_option('related_order', 'DESC');
$post_per_page = _themename_option('related_post_per_page', 3);
$container_class = in_array(_themename_option('related_container_type'), ['container-fluid', 'container']) ? _themename_option('related_container_type') : 'container';
$rel_title = _themename_option('rel_title', 'Related Post');


$category = get_the_category();
if (empty($category)) {
	return;
}
$slugs = array_map(function($cat) { return $cat->slug; }, $category);

$args = [
	'post_type'           => 'post',
	'order'               => $order,
	'posts_per_page'      => $post_per_page,
	'post__not_in'        => [get_the_ID()],
	'ignore_sticky_posts' => 1,
	'post_status'         => 'publish',
	'tax_query'           => [
		'relation' => 'AND',
		[
			'taxonomy' => 'post_format',
			'field'    => 'slug',
			'terms'    => ['post-format-quote', 'post-format-link'],
			'operator' => 'NOT IN'
		],
		[
			'taxonomy' => 'category',
			'field'    => 'slug',
			'terms'    => $slugs
		],
	]
];

$related = new WP_Query($args);
$count = $related->post_count;

if ($related->have_posts()) : ?>
    <section class="related-post-wrapper">
        <div class="<?php echo esc_attr($container_class); ?>">
			<?php if (!empty($rel_title)) : ?>
                <div class="related--header">
                    <div class="related--header-content">
                        <h2 class="related-title"><?php echo esc_html($rel_title); ?></h2>
                    </div>
                </div>
			<?php endif; ?>
            <div class="related-post-slider-wrapper">
                <div class="swiper-container related-post-slider">
					<?php if ($slider_nav === 'yes' && $count >= 3) : ?>
                        <div class="slider-nav post-button-prev">
                            <i class="fa fa-angle-left" aria-hidden="true"></i>
                        </div>
					<?php endif; ?>
                    <div class="swiper-wrapper">
						<?php while ($related->have_posts()) : $related->the_post(); ?>
                            <div class="swiper-slide">
								<?php get_template_part('template-parts/contents/archive/post', 'grid'); ?>
                            </div>
						<?php endwhile; ?>
                    </div>
					<?php if ($slider_nav === 'yes' && $count >= 3) : ?>
                        <div class="slider-nav post-button-next">
                            <i class="fa fa-angle-right" aria-hidden="true"></i>
                        </div>
					<?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php
endif;
wp_reset_postdata();
?>