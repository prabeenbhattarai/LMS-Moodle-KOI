<?php
require_once(__DIR__ . '/../../config.php');
require_login();

$PAGE->set_context(context_system::instance());
$PAGE->set_url(new moodle_url('/local/studentrisk/settingsform.php'));
$PAGE->set_title('Risk Threshold Settings');
$PAGE->set_heading('Risk Threshold Settings');
$PAGE->requires->css(new moodle_url('/local/studentrisk/styles.css'));

echo $OUTPUT->header();
echo '<div class="studentrisk-container fullwidth">';
echo '<h3>Select Course to Configure Risk Thresholds</h3>';

// Get all teacher courses
$courses = enrol_get_users_courses($USER->id, true, '*');
$courseid = optional_param('courseid', 0, PARAM_INT);

// Step 1: Show course dropdown
echo '<form method="get" class="studentrisk-form">';
echo '<label for="courseid">Select Course:</label>';
echo '<select name="courseid" id="courseid" onchange="this.form.submit()">';
echo '<option value="">-- Select a Course --</option>';
foreach ($courses as $course) {
    $selected = ($courseid == $course->id) ? 'selected' : '';
    echo '<option value="'.$course->id.'" '.$selected.'>'.format_string($course->fullname).'</option>';
}
echo '</select>';
echo '</form>';

// Step 2: Show threshold settings only after course is selected
if ($courseid) {
    $context = context_course::instance($courseid);
    require_capability('local/studentrisk:view', $context);

    // Fetch existing values
    $login_threshold = get_config('local_studentrisk', 'login_threshold_' . $courseid);
    $assign_threshold = get_config('local_studentrisk', 'assign_threshold_' . $courseid);
    $quiz_threshold = get_config('local_studentrisk', 'quiz_threshold_' . $courseid);

    echo '<hr>';
    echo '<h4>Set Thresholds for: '.format_string(get_course($courseid)->fullname).'</h4>';

    echo '<form method="post" action="savesettings.php" class="studentrisk-form">';
    echo '<input type="hidden" name="courseid" value="'.$courseid.'">';

    echo '<label>Login Inactivity (days)</label>';
    echo '<input type="number" name="login_threshold" value="'.($login_threshold ?? 7).'" required><br>';

    echo '<label>Assignment Grade (%)</label>';
    echo '<input type="number" name="assign_threshold" value="'.($assign_threshold ?? 60).'" required><br>';

    echo '<label>Quiz Performance (%)</label>';
    echo '<input type="number" name="quiz_threshold" value="'.($quiz_threshold ?? 60).'" required><br>';

    echo '<button type="submit">Save Thresholds</button>';
    echo '</form>';
}

echo '</div>';
echo $OUTPUT->footer();
