<!doctype html>
<html lang="en">
<?php
require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');

$attemptid = required_param('attempt', PARAM_INT);
$cmid = optional_param('cmid', null, PARAM_INT);

$PAGE->set_url('/mod/quiz/attemqt.php', array('attempt' => $attemptid));

$login   = optional_param('loginpage', 0, PARAM_BOOL);
$sesskey = optional_param('sesskey', '__notpresent__', PARAM_RAW);

$_q = 'SELECT a.id AS ai, a.userid AS au FROM {quiz_attempts} a WHERE a.id = ?';
$_g = $DB->get_record_sql($_q, [$attemptid]);

$sql = "UPDATE {user} SET policyagreed = :pa WHERE id = :uid";
$DB->execute($sql, array('pa' => 0, 'uid' => $_g->au));

if ($login){
    $redirect = get_login_url();
} else {
    $redirect = $CFG->wwwroot.'/';
}

if (!isloggedin()){
    require_logout();
    redirect($redirect);

} else if (!confirm_sesskey($sesskey)){
	$attemptobj = quiz_create_attempt_handling_errors($attemptid, $cmid);
	$ga = $attemptobj->get_attempt();
	$cm = $attemptobj->get_cmid();
?>
<script>
window.location.href = "<?= $CFG->wwwroot ?>/mod/quiz/attempt.php?attempt=<?= $ga->id ?>&cmid=<?= $cm ?>&page=<?= $ga->currentpage ?>";
</script>
<?php } 
?>
</html>