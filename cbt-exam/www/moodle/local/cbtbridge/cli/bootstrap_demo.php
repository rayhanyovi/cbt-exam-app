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

define('CLI_SCRIPT', true);

require(__DIR__.'/../../../config.php');
require_once($CFG->libdir.'/clilib.php');
require_once($CFG->dirroot.'/local/cbtbridge/locallib.php');

$help = "Bootstrap demo Moodle data for CBT live exam ops.\n\n".
    "Options:\n".
    "--course-shortname=VALUE   Shortname for the demo course.\n".
    "--course-fullname=VALUE    Fullname for the demo course.\n".
    "--help                     Print this help.\n";

list($options, $unrecognized) = cli_get_params(
    array(
        'course-shortname' => 'CBT-DEMO-2026',
        'course-fullname' => 'Demo Ujian CBT 2026',
        'help' => false,
    ),
    array(
        'h' => 'help',
    )
);

if (!empty($unrecognized) || $options['help']) {
    echo $help;
    exit(0);
}

try {
    if (!$DB->get_manager()->table_exists('config')) {
        throw new coding_exception('Moodle is not installed yet. Run the installer first.');
    }

    $result = local_cbtbridge_bootstrap_demo(array(
        'course_shortname' => (string) $options['course-shortname'],
        'course_fullname' => (string) $options['course-fullname'],
    ));

    local_cbtbridge_finish(array(
        'success' => true,
        'message' => 'Demo bootstrap completed.',
        'result' => $result,
    ));
} catch (Throwable $throwable) {
    local_cbtbridge_finish(array(
        'success' => false,
        'message' => $throwable->getMessage(),
        'exception' => get_class($throwable),
        'file' => $throwable->getFile(),
        'line' => $throwable->getLine(),
    ), 1);
}
