<?php

defined('MOODLE_INTERNAL') || die();

/**
 * What a nextstep backup contains: its settings and the files in its description. It stores no user data.
 */
class backup_nextstep_activity_structure_step extends backup_activity_structure_step {
    protected function define_structure() {
        $nextstep = new backup_nested_element('nextstep', ['id'], [
            'name', 'intro', 'introformat', 'skipnocompletion', 'skiprestricted', 'moduletypes', 'timemodified',
        ]);
        $nextstep->set_source_table('nextstep', ['id' => backup::VAR_ACTIVITYID]);
        $nextstep->annotate_files('mod_nextstep', 'intro', null);

        return $this->prepare_activity_structure($nextstep);
    }
}
