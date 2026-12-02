<?php

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/nextstep/backup/moodle2/restore_nextstep_stepslib.php');

/**
 * Restores one nextstep activity.
 */
class restore_nextstep_activity_task extends restore_activity_task {
    protected function define_my_settings() {
        // No settings of its own.
    }

    protected function define_my_steps() {
        $this->add_step(new restore_nextstep_activity_structure_step('nextstep_structure', 'nextstep.xml'));
    }

    public static function define_decode_contents() {
        return [new restore_decode_content('nextstep', ['intro'], 'nextstep')];
    }

    public static function define_decode_rules() {
        return [
            new restore_decode_rule('NEXTSTEPVIEWBYID', '/mod/nextstep/view.php?id=$1', 'course_module'),
            new restore_decode_rule('NEXTSTEPINDEX', '/mod/nextstep/index.php?id=$1', 'course'),
        ];
    }

    public static function define_restore_log_rules() {
        return [];
    }

    public static function define_restore_log_rules_for_course() {
        return [];
    }
}
