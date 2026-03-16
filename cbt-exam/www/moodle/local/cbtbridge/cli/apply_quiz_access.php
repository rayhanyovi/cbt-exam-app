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

$help = "Apply token and start-lock state to a Moodle quiz.\n\n".
    "Options:\n".
    "--quizid=ID           Moodle quiz id.\n".
    "--token=VALUE         Published token to apply. Leave empty to clear.\n".
    "--lock=0|1            Whether starting new attempts should be blocked.\n".
    "--help                Print this help.\n";

list($options, $unrecognized) = cli_get_params(
    array(
        'quizid' => 0,
        'token' => '',
        'lock' => 0,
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
    $quizid = (int) $options['quizid'];
    if ($quizid < 1) {
        throw new coding_exception('quizid is required.');
    }

    $result = local_cbtbridge_update_quiz_access(
        $quizid,
        (string) $options['token'],
        (int) $options['lock'] === 1
    );

    local_cbtbridge_finish(array(
        'success' => true,
        'message' => 'Quiz access updated.',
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
