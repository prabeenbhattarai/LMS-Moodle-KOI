<?php
// File: db/access.php

defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'local/studentrisk:view' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'teacher' => CAP_ALLOW
        ]
    ],
];
