<?php
require_once(__DIR__ . '/../../config.php');
require_login();

$context = context_system::instance();
require_capability('local/studentrisk:view', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/studentrisk/index.php'));
$PAGE->set_title('Student Risk Report');
$PAGE->set_heading('Student Risk Report');
$PAGE->requires->css(new moodle_url('/local/studentrisk/styles.css'));
$PAGE->requires->js_call_amd('local_studentrisk/notify', 'init');

$isadmin = is_siteadmin($USER);
$isteacher = has_capability('moodle/course:update', $context);

$courses = $isadmin ? get_courses() : enrol_get_users_courses($USER->id, true, '*');
$courseid = optional_param('courseid', 0, PARAM_INT);

// Render top navigation
echo $OUTPUT->header();
echo '<div class="studentrisk-nav">';
echo '<a href="index.php">Risk Report</a> | <a href="settingsform.php">Settings</a>';
echo '</div>';

// Determine context for selected course
if ($courseid) {
    $course = get_course($courseid);
    $context = context_course::instance($courseid);
} else {
    if ($isteacher && !$isadmin) {
        echo '<div class="studentrisk-container fullwidth">';
        echo '<h3>Select a course</h3>';
        echo '<form method="get" class="studentrisk-form">';
        echo '<select name="courseid">';
        foreach ($courses as $course) {
            echo '<option value="'.$course->id.'">'.format_string($course->fullname).'</option>';
        }
        echo '</select>';
        echo '<button type="submit">Continue</button>';
        echo '</form>';
        echo '</div>';
        echo $OUTPUT->footer();
        exit();
    }

    if ($isadmin) {
        echo '<div class="studentrisk-container fullwidth">';
        echo '<h3>Courses Overview (Admin)</h3>';
        echo '<ul>';
        foreach ($courses as $course) {
            $studentcount = count(get_enrolled_users(context_course::instance($course->id), 'mod/assign:submit'));
            echo '<li><a href="?courseid='.$course->id.'">'.format_string($course->fullname).'</a> – '.$studentcount.' students</li>';
        }
        echo '</ul>';
        echo '</div>';
        echo $OUTPUT->footer();
        exit();
    }
}

// Load threshold settings for selected course
$login_threshold = get_config('local_studentrisk', 'login_threshold_' . $courseid);
$assign_threshold = get_config('local_studentrisk', 'assign_threshold_' . $courseid);
$quiz_threshold = get_config('local_studentrisk', 'quiz_threshold_' . $courseid);

$settings_missing = !$login_threshold || !$assign_threshold || !$quiz_threshold;

if ($settings_missing) {
    // Show threshold setting form if not set
    echo '<div class="studentrisk-container fullwidth">';
    echo '<h3>Set Risk Thresholds for: '.format_string($course->fullname).'</h3>';
    echo '<form method="post" action="savesettings.php" class="studentrisk-form">';
    echo '<input type="hidden" name="courseid" value="'.$courseid.'">';
    echo '<label>Login Inactivity (days)</label>';
    echo '<input type="number" name="login_threshold" required><br>';
    echo '<label>Assignment Grade (%)</label>';
    echo '<input type="number" name="assign_threshold" required><br>';
    echo '<label>Quiz Performance (%)</label>';
    echo '<input type="number" name="quiz_threshold" required><br>';
    echo '<button type="submit">Save Thresholds</button>';
    echo '</form>';
    echo '</div>';
    echo $OUTPUT->footer();
    exit();
}

// Fetch students and evaluate risks
$students = get_enrolled_users($context, 'mod/assign:submit');
$risk_students = [];

foreach ($students as $student) {
    $isrisk = false;

    if ($student->lastaccess < (time() - ($login_threshold * 86400))) {
        $isrisk = true;
    }

    $avgassign = $DB->get_field_sql("SELECT AVG(grade) FROM {assign_grades} WHERE userid = ? AND grade IS NOT NULL", [$student->id]);
    if ($avgassign !== false && $avgassign < $assign_threshold) {
        $isrisk = true;
    }

    $avgquiz = $DB->get_field_sql("SELECT AVG(grade) FROM {quiz_grades} WHERE userid = ? AND grade IS NOT NULL", [$student->id]);
    if ($avgquiz !== false && $avgquiz < $quiz_threshold) {
        $isrisk = true;
    }

    if ($isrisk) {
        $risk_students[] = $student;
    }
}

// Display table of results
require_once($CFG->libdir.'/tablelib.php');
$table = new flexible_table('risk-report-table');
$table->define_columns(['id', 'fullname', 'email']);
$table->define_headers(['ID', 'Full Name', 'Email']);
$table->setup();

foreach ($risk_students as $student) {
    $table->add_data([$student->id, fullname($student), $student->email]);
}

echo '<div class="studentrisk-container fullwidth">';
echo '<h3>At-Risk Students in: '.format_string($course->fullname).'</h3>';
$table->print_html();

// Export buttons
echo '<div style="margin-top: 20px;">';
echo '<a href="export.php?format=csv&courseid='.$courseid.'" class="btn">Export as CSV</a> ';
echo '<a href="export.php?format=pdf&courseid='.$courseid.'" class="btn">Export as PDF</a>';
echo '</div>';

echo '</div>';
echo $OUTPUT->footer();
