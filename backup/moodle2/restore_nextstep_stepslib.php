<?php

defined('MOODLE_INTERNAL') || die();

/**
 * Puts a nextstep activity back from a backup.
 */
class restore_nextstep_activity_structure_step extends restore_activity_structure_step {
    protected function define_structure() {
        return $this->prepare_activity_structure([new restore_path_element('nextstep', '/activity/nextstep')]);
    }

    protected function process_nextstep($data) {
        global $DB;

        $data = (object) $data;
        unset($data->id);
        $data->course = $this->get_courseid();
        $data->moduletypes = (string) ($data->moduletypes ?? '');
        $this->apply_activity_instance($DB->insert_record('nextstep', $data));
    }

    protected function after_execute() {
        $this->add_related_files('mod_nextstep', 'intro', null);
    }
}
