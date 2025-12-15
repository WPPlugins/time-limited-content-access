<?php
/*
Plugin Name: Time-Limited Content Access
Plugin URI: https://profiles.wordpress.org/usamakhalid14/
Description: Show or hide content based on a date/time range using a simple shortcode.
Version: 1.0
Requires at least: 5.0
Requires PHP: 7.4
Author: Usama Khalid
Author URI: https://www.linkedin.com/in/usama-khalid-84677720b/
License: GPL-2.0+
License URI: https://opensource.org/licenses/GPL-2.0
Text Domain: time-limited-content-access
*/

defined('ABSPATH') || exit;

// === Shortcode Function ===
function timecoac_shortcode_handler($atts, $content = null) {
    $a = shortcode_atts([
        'start' => '',
        'end' => ''
    ], $atts);

    $start = strtotime($a['start']);
    $end = strtotime($a['end']);
    $now = current_time('timestamp'); // WordPress timezone

    if (($start && $now < $start) || ($end && $now > $end)) {
        return ''; // Hide content
    }

    return do_shortcode($content); // Show content
}
add_shortcode('timecoac_timed_content', 'timecoac_shortcode_handler');


// === Add "How to Use" Link to Plugin Row ===
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function($links) {
    $help_link = '<a href="' . esc_url(admin_url('options-general.php?page=timecoac-plugin-help')) . '">How to Use</a>';
    array_unshift($links, $help_link);
    return $links;
});


// === Register Help Page Under "Settings" Menu ===
function timecoac_register_admin_menu() {
    add_options_page(
        'Time-Limited Content Access - Help',  // Page title shown on the Help page itself
        'TimeCoAc Help',                      // Menu title shown under "Settings"
        'manage_options',
        'timecoac-plugin-help',
        'timecoac_render_help_page'
    );
}
add_action('admin_menu', 'timecoac_register_admin_menu');


// === Help Page HTML Output ===
function timecoac_render_help_page() {
    ?>
    <div class="wrap">
        <h1>🕒 Time-Limited Content Access</h1>
        <p>This plugin lets you restrict content visibility using a shortcode based on date/time.</p>
        
        <h2>📌 Shortcode Usage</h2>
        <code>[timecoac_timed_content start="2025-06-01 09:00" end="2025-06-15 18:00"]Your content here[/timecoac_timed_content]</code>
        <p><strong>Note:</strong> Time format is <code>YYYY-MM-DD HH:MM</code>. Timezone is based on your WordPress settings.</p>

        <h2>🎬 Video Guide</h2>
        <video width="700" controls>
            <source src="<?php echo esc_url( plugin_dir_url(__FILE__) . 'guide.mp4' ); ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <h2>💡 Tips</h2>
        <ul>
            <li>Use only <code>start</code> to show content from a specific time onward.</li>
            <li>Use only <code>end</code> to hide content after a certain time.</li>
            <li>Use both to set a time range.</li>
        </ul>

        <p>Need help? Reach out via the WordPress support forum or contact the plugin author.</p>
    </div>
    <?php
}