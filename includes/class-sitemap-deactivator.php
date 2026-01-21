<?php

/**
 * Fired during plugin deactivation
 */
class Sitemap_Deactivator {

    /**
     * Short Description. (use period)
     *
     * Long Description.
     */
    public static function deactivate() {
        // Add any deactivation code here
        // For example, clean up temporary data, etc.
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}