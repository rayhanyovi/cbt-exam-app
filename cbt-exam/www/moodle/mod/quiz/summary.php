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
 * This page prints a summary of a quiz attempt before it is submitted.
 *
 * @package   mod_quiz
 * @copyright 2009 The Open University
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');

$attemptid = required_param('attempt', PARAM_INT); // The attempt to summarise.
$cmid = optional_param('cmid', null, PARAM_INT);

$PAGE->set_url('/mod/quiz/summary.php', array('attempt' => $attemptid));
// During quiz attempts, the browser back/forwards buttons should force a reload.
$PAGE->set_cacheable(false);

$attemptobj = quiz_create_attempt_handling_errors($attemptid, $cmid);

$ga = $attemptobj->get_attempt();
$tc = $ga->timecheckstate - time();
$as = $DB->get_record('config', ['name' => 'block_rss_client_timeout'])->value;
if( $tc > ($as * 60)){
redirect('summery.php?attempt='. $ga->id .'&cmid='. $ga->quiz .'&page='. $ga->currentpage);
$PAGE->set_title($attemptobj->get_quiz_name());
$PAGE->set_heading($attemptobj->get_course()->fullname);
echo $OUTPUT->header();
$ct = (($tc / 60) - $as);
$msg = '<p align="center"><span style="font-size:18px;">Diperbolehkan untuk mengakhiri ujian : </span></p>';
$msg .= '<p id="time" align="center" style="font-size:40px;"></p>';
$msg .= '<p align="center"><a href="attempt.php?attempt='. $ga->id .'&cmid='. $ga->quiz .'&page='. $ga->currentpage .'" class="btn btn-primary">Kembali</a></p>
';
$scr = 'window.onload = function(){
	var tend = '. $ct * 60 .', view = document.querySelector("#time");
    countdown(tend, view);
};
function countdown(tleft, view){
var timer = tleft, hr, mn, sc;
setInterval(function(){
mm = ((timer / 60) - 60) > 1 ? ((timer / 60) - 60) : (timer / 60);
hr = ((timer / 60) - 60) > 1 ? parseInt(timer / 3200, 10) : 0;
mn = parseInt(mm, 10);
sc = parseInt(timer % 60, 10);
hr = hr < 10 ? "0" + hr : hr;
mn = mn < 10 ? "0" + mn : mn;
sc = sc < 10 ? "0" + sc : sc;
view.textContent = hr + ":" + mn + ":" + sc;
if (--timer < 0) { timer = tleft; }
}, 1000);
}';
echo $msg;
echo html_writer::script($scr);
exit;
}

// Check login.
require_login($attemptobj->get_course(), false, $attemptobj->get_cm());

// Check that this attempt belongs to this user.
if ($attemptobj->get_userid() != $USER->id) {
    if ($attemptobj->has_capability('mod/quiz:viewreports')) {
        redirect($attemptobj->review_url(null));
    } else {
        throw new moodle_quiz_exception($attemptobj->get_quizobj(), 'notyourattempt');
    }
}

// Check capabilites.
if (!$attemptobj->is_preview_user()) {
    $attemptobj->require_capability('mod/quiz:attempt');
}

if ($attemptobj->is_preview_user()) {
    navigation_node::override_active_url($attemptobj->start_attempt_url());
}

// Check access.
$accessmanager = $attemptobj->get_access_manager(time());
$accessmanager->setup_attempt_page($PAGE);
$output = $PAGE->get_renderer('mod_quiz');
$messages = $accessmanager->prevent_access();
if (!$attemptobj->is_preview_user() && $messages) {
    print_error('attempterror', 'quiz', $attemptobj->view_url(),
            $output->access_messages($messages));
}
if ($accessmanager->is_preflight_check_required($attemptobj->get_attemptid())) {
    redirect($attemptobj->start_attempt_url(null));
}

$displayoptions = $attemptobj->get_display_options(false);

// If the attempt is now overdue, or abandoned, deal with that.
$attemptobj->handle_if_time_expired(time(), true);

// If the attempt is already closed, redirect them to the review page.
if ($attemptobj->is_finished()) {
    redirect($attemptobj->review_url());
}

// Arrange for the navigation to be displayed.
if (empty($attemptobj->get_quiz()->showblocks)) {
    $PAGE->blocks->show_only_fake_blocks();
}

$navbc = $attemptobj->get_navigation_panel($output, 'quiz_attempt_nav_panel', -1);
$regions = $PAGE->blocks->get_regions();
$PAGE->blocks->add_fake_block($navbc, reset($regions));

$PAGE->navbar->add(get_string('summaryofattempt', 'quiz'));
$PAGE->set_title($attemptobj->summary_page_title());
$PAGE->set_heading($attemptobj->get_course()->fullname);

// Display the page.
echo $output->summary_page($attemptobj, $displayoptions);

// Log this page view.
$attemptobj->fire_attempt_summary_viewed_event();
