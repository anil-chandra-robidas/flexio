<?php

echo '</main>';

do_action('_themename_before_page_content');

// Load footer templates
get_template_part('template-parts/footer/site', 'footer');

do_action('_themename_after_page_content');
wp_footer();

?>
</body>

</html>