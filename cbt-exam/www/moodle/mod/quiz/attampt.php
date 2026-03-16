<!doctype html>
<html lang="en">
<?php
require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');

$attemptid = required_param('attempt', PARAM_INT);
$cmid = optional_param('cmid', null, PARAM_INT);

$PAGE->set_url('/mod/quiz/attampt.php', array('attempt' => $attemptid));

$login   = optional_param('loginpage', 0, PARAM_BOOL);
$sesskey = optional_param('sesskey', '__notpresent__', PARAM_RAW);

$_q = 'SELECT a.id AS ai, a.userid AS au, q.password AS qp FROM {quiz_attempts} a JOIN {quiz} q ON q.id = a.quiz WHERE a.id = ?';
$_g = $DB->get_record_sql($_q, [$attemptid]);

$sql = "UPDATE {user} SET policyagreed = :pa WHERE id = :uid";
$DB->execute($sql, array('pa' => 1, 'uid' => $_g->au));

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
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $attemptobj->get_course()->fullname ?></title>
	<link href="bs/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bs/cust/template.css" rel="stylesheet">
</head>
<body>
	<main role="main">
		<section class="jumbotron">
			<div  class="container">
				<div class="modal-dialog modal-lg modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header"><h4 class="modal-title">BroExam Unlock</h4></div>
						<div class="modal-body">
							<div class="row">
								<div class="form-group row col-md-12">
									<div class="col-md-12"><p align="justify">Sistem mendeteksi Anda telah meninggalkan halaman ujian. Silahkan meminta kode unlock kepada pengawas / proktor untuk melanjutkan ujian!</p><br></div>
									<div class="col-md-2"><p>Kode Unlock</p></div><div class="col-md-4"><input id="unlock_code" name="code_unlock" type="text" class="form-control" autofocus></div><div class="col-md-3"><span id="mssg"></span></div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button id="btn_lanjut" class="btn btn-success btn-lanjut" onclick="cek_Kode()">Lanjut Ujian</button>
						</div>
					</div>
				</div>
			</div>
		</section>
	</main>
</body>
<script src="bs/dist/js/jquery.min.js"></script>
<script src="bs/dist/js/bootstrap.bundle.min.js"></script>
<script>window.addEventListener("load", function(){ history.pushState(null, document.title, location.href); });
window.addEventListener("contextmenu", function(e){ e.preventDefault(); }, false);
history.pushState(null, document.title, location.href);
window.addEventListener("popstate", function(){ history.pushState(null, document.title, location.href); });
const iunlock = document.querySelector('input[type="text"]');
iunlock.addEventListener("focus", function(){ history.pushState(null, document.title, location.href); });
function cek_Kode(){
	var ikode;
	$("#mssg").html("");
	$(document).on("click", ".btn-lanjut", function(e){
	ikode = $("#unlock_code").val().toUpperCase();
	$(".btn-lanjut").attr("disabled", "disabled");
		setTimeout(function(){ $(".btn-lanjut").html("Process ."); }, 50);
		setTimeout(function(){ $(".btn-lanjut").html("Process .."); }, 400);
		setTimeout(function(){ $(".btn-lanjut").html("Process ..."); }, 750);
		$.get("<?= $CFG->wwwroot ?>/screensaver.php", function(data){
		if(ikode == data){
			setTimeout(function(){ $("#mssg").html("<span style=\"color:green\";>Kode valid</span>"); $(".btn-lanjut").html("Lanjut Ujian"); }, 750);
			setTimeout(function(){ 
				window.location.href = "<?= $CFG->wwwroot ?>/mod/quiz/attemqt.php?attempt=<?= $ga->id ?>&cmid=<?= $cm ?>&page=<?= $ga->currentpage ?>";
				if (document.exitFullscreen) { document.exitFullscreen(); }
				else if (document.webkitExitFullscreen) { document.webkitExitFullscreen(); }
				else if (document.msExitFullscreen) { document.msExitFullscreen(); }
			}, 1000);
		} else {
			setTimeout(function(){ $("#mssg").html("<span style=\"color:red\";>Kode tidak valid</span>"); $(".btn-lanjut").removeAttr("disabled"); $(".btn-lanjut").html("Lanjut Ujian"); }, 750);
		}
		});
	});
};
</script>
<?php } 
?>
</html>
