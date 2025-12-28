<?php

/**
 * Plugin Name:     Division, District and Upazila News
 * Plugin URI:      https://webnewsdesign.com
 * Description:     Show location-based news after single post content and on top of category pages.
 * Version:         1.0.0
 * Author:          S A Faroque
 * Author URI:      https://webnewsdesign.com
 * License:         GPL v2 or later
 */

if (! defined('ABSPATH')) {
    exit; // Prevent direct access
}

/**
 * Add Admin Menu
 */
add_action('admin_menu', 'ddun_add_admin_menu');
function ddun_add_admin_menu()
{
    add_menu_page(
        'Location Based News',      // Page Title
        'Location News',            // Menu Title
        'manage_options',           // Capability
        'ddun-location-news',       // Menu Slug
        'ddun_admin_page_content',  // Callback Function
        'dashicons-location',       // Icon
        25                          // Position
    );
}

/**
 * Admin Page Content
 */
function ddun_admin_page_content()
{ ?>
    <div class="wrap">
        <h1>Division, District & Upazilla News</h1>
        <p>Here you can manage your location-based news settings.</p>
    </div>
<?php }
