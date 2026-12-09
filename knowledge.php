<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Part of the mod_railviewer plugin.
 *
 * @package    mod_railviewer
 * @copyright  dpr-rail
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Streckenkenntnis des angemeldeten Nutzers: wann gelernt/befahren, wann läuft sie ab?
require_once('../../config.php');
require_once($CFG->dirroot . '/local/railvieweradmin/lib.php');
require_login();

$context = context_system::instance();
$self = new moodle_url('/mod/railviewer/knowledge.php');
$PAGE->set_context($context);
$PAGE->set_url($self);
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('knowledge_title', 'local_railvieweradmin'));
$PAGE->set_heading(get_string('knowledge_title', 'local_railvieweradmin'));

global $USER;
if (!\local_railvieweradmin\knowledge::enabled()) {
    throw new moodle_exception('knowledge_disabled', 'local_railvieweradmin');
}

echo $OUTPUT->header();
echo html_writer::tag('p', get_string('knowledge_intro', 'local_railvieweradmin'), ['class' => 'text-muted']);
echo \local_railvieweradmin\knowledge::render_table(\local_railvieweradmin\knowledge::for_user((int) $USER->id));
echo $OUTPUT->footer();
