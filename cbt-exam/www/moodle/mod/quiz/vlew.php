<!doctype html>
<html lang="en">
<?php
require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');

$id = optional_param('id', null, PARAM_INT);
$PAGE->set_url('/mod/quiz/vlew.php', array('id' => $id));

$DB->set_field('user', 'policyagreed', '0', ['id' => $USER->id]);
?>
<script>
window.location.href = "<?= $CFG->wwwroot ?>/mod/quiz/view.php?id=<?= $id ?>";
</script>
</html>