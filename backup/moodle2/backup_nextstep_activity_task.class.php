<?php

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/nextstep/backup/moodle2/backup_nextstep_stepslib.php');

/**
 * Backs up one nextstep activity.
 */
class backup_nextstep_activity_task extends backup_activity_task {
    protected function define_my_settings() {
        // No settings of its own.
    }

    protected function define_my_steps() {
        $this->add_step(new backup_nextstep_activity_structure_step('nextstep_structure', 'nextstep.xml'));
    }

    /**
     * Encodes links to nextstep pages, so a restore can point them at the new activity.
     */
    public static function encode_content_links($content) {
        global $CFG;

        $base = preg_quote($CFG->wwwroot, '/');
        $content = preg_replace('/(' . $base . '\/mod\/nextstep\/index\.php\?id\=)([0-9]+)/', '$@NEXTSTEPINDEX*$2@$', $content);
        return preg_replace('/(' . $base . '\/mod\/nextstep\/view\.php\?id\=)([0-9]+)/', '$@NEXTSTEPVIEWBYID*$2@$', $content);
    }
}
