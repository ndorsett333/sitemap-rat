<?php

/**
 * Fired during plugin activation
 */
class Sitemap_Activator {

    /**
     * Short Description. (use period)
     *
     * Long Description.
     */
    public static function activate() {
        // Add any activation code here
        // For example, create database tables, set default options, etc.
        
        // Flush rewrite rules to ensure custom post types and taxonomies are registered
        flush_rewrite_rules();
    }
}