<?php

/**
 * The shortcode functionality for the sitemap.
 */
class Sitemap_Shortcode {

    /**
     * Register the shortcode.
     */
    public function init() {
        add_shortcode('easy_sitemap', array($this, 'display_sitemap'));
    }

    /**
     * Display the sitemap shortcode.
     *
     * @param array $atts Shortcode attributes.
     * @return string The sitemap HTML output.
     */
    public function display_sitemap($atts = array()) {
        // Parse shortcode attributes
        $atts = shortcode_atts(array(
            'show_pages' => 'true',
            'show_posts' => 'true',
            'show_cpts' => 'true',
            'exclude' => '',
        ), $atts);

        $output = '<div class="sitemap-wrapper">';
        
        // Display Pages
        if ($atts['show_pages'] === 'true') {
            $output .= $this->get_pages_sitemap($atts['exclude']);
        }

        // Display Posts
        if ($atts['show_posts'] === 'true') {
            $output .= $this->get_posts_sitemap($atts['exclude']);
        }

        // Display Custom Post Types
        if ($atts['show_cpts'] === 'true') {
            $output .= $this->get_cpts_sitemap($atts['exclude']);
        }

        $output .= '</div>';

        return $output;
    }

    /**
     * Get pages sitemap section.
     *
     * @param string $exclude Comma-separated list of IDs to exclude.
     * @return string HTML output for pages.
     */
    private function get_pages_sitemap($exclude = '') {
        $exclude_array = !empty($exclude) ? explode(',', $exclude) : array();
        
        $pages = get_pages(array(
            'sort_column' => 'menu_order, post_title',
            'exclude' => $exclude_array,
            'post_status' => 'publish'
        ));

        if (empty($pages)) {
            return '';
        }

        $output = '<div class="sitemap-section sitemap-pages">';
        $output .= '<h3 class="sitemap-title">' . __('Pages', 'sitemap-rat') . '</h3>';
        $output .= '<ul class="sitemap-list">';

        foreach ($pages as $page) {
            $output .= '<li><a href="' . get_permalink($page->ID) . '">' . esc_html($page->post_title) . '</a></li>';
        }

        $output .= '</ul></div>';

        return $output;
    }

    /**
     * Get posts sitemap section.
     *
     * @param string $exclude Comma-separated list of IDs to exclude.
     * @return string HTML output for posts.
     */
    private function get_posts_sitemap($exclude = '') {
        $exclude_array = !empty($exclude) ? explode(',', $exclude) : array();
        
        $posts = get_posts(array(
            'numberposts' => -1,
            'post_status' => 'publish',
            'exclude' => $exclude_array,
            'orderby' => 'date',
            'order' => 'DESC'
        ));

        if (empty($posts)) {
            return '';
        }

        $output = '<div class="sitemap-section sitemap-posts">';
        $output .= '<h3 class="sitemap-title">' . __('Posts', 'sitemap-rat') . '</h3>';
        $output .= '<ul class="sitemap-list">';

        foreach ($posts as $post) {
            $output .= '<li><a href="' . get_permalink($post->ID) . '">' . esc_html($post->post_title) . '</a></li>';
        }

        $output .= '</ul></div>';

        return $output;
    }

    /**
     * Get custom post types sitemap section.
     *
     * @param string $exclude Comma-separated list of IDs to exclude.
     * @return string HTML output for custom post types.
     */
    private function get_cpts_sitemap($exclude = '') {
        $exclude_array = !empty($exclude) ? explode(',', $exclude) : array();
        
        // Get all public custom post types (excluding built-in types)
        $post_types = get_post_types(array(
            'public' => true,
            '_builtin' => false
        ), 'objects');

        $output = '';

        foreach ($post_types as $post_type) {
            $posts = get_posts(array(
                'post_type' => $post_type->name,
                'numberposts' => -1,
                'post_status' => 'publish',
                'exclude' => $exclude_array,
                'orderby' => 'date',
                'order' => 'DESC'
            ));

            if (!empty($posts)) {
                $output .= '<div class="sitemap-section sitemap-cpt sitemap-' . $post_type->name . '">';
                $output .= '<h3 class="sitemap-title">' . esc_html($post_type->label) . '</h3>';
                $output .= '<ul class="sitemap-list">';

                foreach ($posts as $post) {
                    $output .= '<li><a href="' . get_permalink($post->ID) . '">' . esc_html($post->post_title) . '</a></li>';
                }

                $output .= '</ul></div>';
            }
        }

        return $output;
    }
}