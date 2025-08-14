<?php
require_once(__DIR__ . '/../../config.php');
require_login();

$courseid = required_param('courseid', PARAM_INT);
require_capability('local/studentrisk:view', context_course::instance($courseid));

$login = required_param('login_threshold', PARAM_INT);
$assign = required_param('assign_threshold', PARAM_INT);
$quiz = required_param('quiz_threshold', PARAM_INT);

// Save values per course
set_config('login_threshold_' . $courseid, $login, 'local_studentrisk');
set_config('assign_threshold_' . $courseid, $assign, 'local_studentrisk');
set_config('quiz_threshold_' . $courseid, $quiz, 'local_studentrisk');

// Redirect back to index with notification
redirect(new moodle_url('/local/studentrisk/index.php', ['courseid' => $courseid]), 'Risk thresholds saved successfully.', 2);
