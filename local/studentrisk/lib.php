<?php
// File: local/studentrisk/lib.php

defined('MOODLE_INTERNAL') || die();

/**
 * Extend the navigation with the Risk Report item.
 */
function local_studentrisk_extend_navigation(global_navigation $nav) {
    global $USER, $PAGE;

    // Only for users who can view this plugin (admin/teacher)
    if (!has_capability('local/studentrisk:view', context_system::instance())) {
        return;
    }

    $url = new moodle_url('/local/studentrisk/index.php');
    $node = navigation_node::create(
        get_string('riskreport', 'local_studentrisk'), // Menu title
        $url,
        navigation_node::TYPE_CUSTOM,
        null,
        'local_studentrisk',
        new pix_icon('i/report', '') // You can change the icon here
    );

    $nav->add_node($node);
}
