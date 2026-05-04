<?php
/**
 * Plugin Name: Dev disable patterns cache
 * Description: Forces WordPress to clear theme caches and update transients on every admin page load. Use ONLY in development.
 * Version: 1.0.0
 * Author: LityS
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

add_action(
  'admin_init',
  function () {
    // Force WP to re-check for theme updates
    delete_site_transient( 'update_themes' );

    // Clear the general themes cache
    wp_clean_themes_cache();

    // Clear the cache for the currently active theme object
    if ( function_exists( 'wp_get_theme' ) ) {
      wp_get_theme()->cache_delete();
    }
  }
);
