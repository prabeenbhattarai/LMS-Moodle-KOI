<?php
// File: classes/riskchecker.php

namespace local_studentrisk;

defined('MOODLE_INTERNAL') || die();

class riskchecker {

    public function check_at_risk($options) {
        global $DB;

        $riskusers = [];

        $users = $DB->get_records_sql("SELECT id, firstname, lastname FROM {user} WHERE deleted = 0 AND suspended = 0 AND confirmed = 1");

        foreach ($users as $user) {
            $isrisk = false;

            if (isset($options['login'])) {
                if ($user->lastaccess < time() - (7 * 86400)) {
                    $isrisk = true;
                }
            }

            if (isset($options['grade'])) {
                $avg = $DB->get_field_sql("
                    SELECT AVG(grade)
                    FROM {assign_grades}
                    WHERE userid = ? AND grade IS NOT NULL", [$user->id]);

                if ($avg !== false && $avg < 50.0) {
                    $isrisk = true;
                }
            }

            if ($isrisk) {
                $riskusers[] = $user;
            }
        }

        return $riskusers;
    }
}
