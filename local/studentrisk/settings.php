<?php
// File: local/studentrisk/settings.php

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $ADMIN->add('reports', new admin_externalpage(
        'local_studentrisk',
        get_string('riskreport', 'local_studentrisk'),
        $CFG->wwwroot . '/local/studentrisk/index.php',
        'local/studentrisk:view'
    ));
}
