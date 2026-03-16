<!doctype html>
<html lang="en">
<?php
require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');

$attemptid = required_param('attempt', PARAM_INT);
$cmid = optional_param('cmid', null, PARAM_INT);

$PAGE->set_url('/mod/quiz/summery.php', array('attempt' => $attemptid));
$attemptobj = quiz_create_attempt_handling_errors($attemptid, $cmid);

$ga = $attemptobj->get_attempt();
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="google" content="notranslate" />
    <title><?= $attemptobj->get_course()->fullname ?></title>
	<link href="bs/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bs/cust/template.css" rel="stylesheet">
	<link href="bs/plugins/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" >

</head>
<body>
	<main role="main">
		
	</main>
</body>
<script src="bs/dist/js/jquery.slim.min.js"></script>
<script src="bs/dist/js/bootstrap.bundle.min.js"></script>
<script src="bs/plugins/sweetalert2/dist/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function(){
	var getUrl = window.location;
	var BASE_URL = getUrl .protocol + "//" + getUrl.host + "/" + getUrl.pathname.split('/')[3];
	Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Anda belum diperbolehkan mengakhiri ujian, silahkan klik tombol "OK"'})
	.then((value) => { window.location.href = 'attempt.php?attempt=<?= $ga->id ?>&cmid=<?= $ga->quiz ?>&page=<?= $ga->currentpage ?>'; });
});
</script>
</html>