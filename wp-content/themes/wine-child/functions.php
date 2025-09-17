<?php
/**
 * Child-Theme functions and definitions
 */
add_action('woocommerce_archive_description', 'woocommerce_taxonomy_archive_thumbnail', 9);
if (!function_exists('woocommerce_taxonomy_archive_thumbnail')) {

    /**
     * Show an archive description on taxonomy archives.
     *
     * @subpackage	Archives
     */
    function woocommerce_taxonomy_archive_thumbnail() {
        if (is_tax(array('product_cat', 'product_tag')) && 0 === absint(get_query_var('paged'))) {
            $prod_cat = get_queried_object();
            $cat_thumb_id = get_woocommerce_term_meta($prod_cat->term_id, 'thumbnail_id', true);
            $shop_catalog_img = wp_get_attachment_image_src($cat_thumb_id, 'shop_catalog');
            $term_link = get_term_link($prod_cat, 'product_cat');
            if ($shop_catalog_img[0] != ''):
                ?>
                <div class="term-thumbnail">
                    <a href="<?php echo $term_link; ?>"><img src="<?php echo $shop_catalog_img[0]; ?>" alt="<?php echo $prod_cat->name; ?>" /></a>
                </div>
                <?php
            endif;
        }
    }

}

function uvl_enqueue_front_end_script() {
    // wp_enqueue_style("bn-style", get_stylesheet_directory_uri() . "/assets/css/style.css", array(), "1.0", "all");
    wp_enqueue_script("bn-scripts",  get_stylesheet_directory_uri() . '/assets/js/scripts.js', array('jquery'), "1.0",true);
}
add_action('wp_enqueue_scripts', 'uvl_enqueue_front_end_script');

function uvl_add_slug_body_class( $classes ) {
    global $post;
    if ( isset( $post ) ) {
        $classes[] = $post->post_type . '-' . $post->post_name;
    }
    return $classes;
}
add_filter( 'body_class', 'uvl_add_slug_body_class' );

function uvl_parent_class($classes) {
    global $wpdb, $post;
    if (is_page()) {
        if ($post->post_parent) {
            $parent  = end(get_post_ancestors($current_page_id));
        } else {
            $parent = $post->ID;
        }
        $post_data = get_post($parent, ARRAY_A);
        $classes[] = 'parent-' . $post_data['post_name'];
    }
    return $classes;
}
add_filter('body_class','uvl_parent_class');