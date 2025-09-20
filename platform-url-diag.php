<?php
/*
Plugin Name: Platform.sh URL Diagnostics
Description: Temporary plugin to debug URL routing issues
*/

// Only enable in development/staging
if (defined('WP_DEBUG') && WP_DEBUG) {
    // Log all admin page requests
    add_action('admin_init', function() {
        $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        error_log('Admin page accessed: ' . $current_url);
        error_log('Blog ID: ' . get_current_blog_id());
        error_log('Admin URL: ' . admin_url());
        error_log('Site URL: ' . site_url());
        error_log('Home URL: ' . home_url());
    }, 1);
    
    // Add diagnostic info to admin footer
    add_action('admin_footer', function() {
        echo '<div style="margin-top: 20px; padding: 10px; background: #f8f8f8; border-top: 1px solid #ddd;">';
        echo '<h3>URL Diagnostics</h3>';
        echo '<p>Current Blog ID: ' . get_current_blog_id() . '</p>';
        echo '<p>Site URL: ' . site_url() . '</p>';
        echo '<p>Home URL: ' . home_url() . '</p>';
        echo '<p>Admin URL: ' . admin_url() . '</p>';
        echo '<p>Request URI: ' . esc_html($_SERVER['REQUEST_URI']) . '</p>';
        echo '</div>';
    });
    
    // Add troubleshooting links to admin bar
    add_action('admin_bar_menu', function($admin_bar) {
        $admin_bar->add_node([
            'id'    => 'platform-debug',
            'title' => 'Debug Links',
            'href'  => '#',
        ]);
        
        $admin_bar->add_node([
            'id'    => 'platform-debug-my-sites',
            'parent' => 'platform-debug',
            'title' => 'My Sites',
            'href'  => site_url('/wp/wp-admin/my-sites.php'),
        ]);
        
        $admin_bar->add_node([
            'id'    => 'platform-debug-admin',
            'parent' => 'platform-debug',
            'title' => 'Direct Admin',
            'href'  => site_url('/wp/wp-admin/'),
        ]);
    }, 100);
}
