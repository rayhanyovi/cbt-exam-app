		$(document).ready(function() {
			var ilogin = document.getElementById("passserv");
			if(ilogin){
			ilogin.addEventListener("keyup", function(event) {
				if (event.keyCode === 13) {
				event.preventDefault();
				document.getElementById("logine-btn").click();
				}
			})};
			var itoken = document.getElementById("token");
			if(itoken){
			itoken.addEventListener("keyup", function(event) {
				if (event.keyCode === 13) {
				event.preventDefault();
				document.getElementById("aktive-btn").click();
				}
			})};

			var containerSignIn = $('.container-login'),
			containerSignUp = $('.container-signup'),
			showSignIn = true,
			showSignUp = false;

			function changeContainer(){
				if(showSignIn == true){ containerSignIn.css('display', 'block')} 
				else {containerSignIn.css('display', 'none')}

				if(showSignUp == true){containerSignUp.css('display', 'block')}
				else {containerSignUp.css('display', 'none')}
			}
			$('#show-signup').on('click', function(){ 
				showSignUp = true;
				showSignIn = false;
				changeContainer();
			})
			$('#show-signin').on('click', function(){ 
				showSignUp = false;
				showSignIn = true;
				changeContainer();
			})
			$("#logine-btn").click(function() {
				var user=$("#idserver").val();
				var pass=$("#passserv").val();
				$("#logine-btn").attr('disabled', 'disabled');
				$("#logine-btn").html('LOGIN &nbsp; <i class="fa fa-circle-notch fa-spin"></i>');
				$.ajax({
					type:"POST",
					data:{idserver:user,passserv:pass},
					dataType:"text",
					cache:false,
					url: BASE_URL + "/login/pr_login",
					success:function(result){
						hasil=$.trim(result)
						if(hasil=="1"){
							setTimeout(function(){
								$("#logine-btn").html('SUKSES');
								window.location.href=BASE_URL;
							}, 500);
						} else {
							setTimeout(function(){
								$("#logine-btn").html('LOGIN');
								$("#logine-btn").removeAttr('disabled');
								$.toast({heading: 'Login gagal', text: 'Username / Password salah !', icon: 'error', position: 'top-right', loader: false});
							}, 1000);
						}
					}
				});
			});
			$("#aktive-btn").click(function() {
				var user=$("#npsn").val();
				var pass=$("#email").val();
				var tokn=$("#token").val();
				$("#aktive-btn").attr('disabled', 'disabled');
				$("#aktive-btn").html('AKTIVASI &nbsp; <i class="fa fa-circle-notch fa-spin"></i>');
				$("#aktive-msg").empty();
				$.ajax({
					type:"POST",
					data:{npsn:user,email:pass,token:tokn},
					dataType:"text",
					cache:false,
					url: BASE_URL + "/login/pr_regist",
					success:function(result){
						hasil=$.parseJSON(result);
						if(hasil['stat']=="s"){
							setTimeout(function(){
								$.toast({text: 'Aktivasi Berhasil', icon: 'success', position: 'top-right', loader: false});
								$("#aktive-btn").html('ACTIVATED');
								$("#aktive-msg").append('<div class="card-sub">' + hasil['message'] + '</div>');
							}, 1000);
							setTimeout(function(){window.location.href=BASE_URL;}, 4000);
						} else if(hasil['stat']=="f"){
							setTimeout(function(){
								$.toast({text: 'Aktivasi Gagal', icon: 'error', position: 'top-right', loader: false});
								$("#aktive-btn").html('AKTIVASI');
								$("#aktive-btn").removeAttr('disabled');
								$("#aktive-msg").append('<div class="card-sub">' + hasil['message'] + '</div>');
							}, 1000);
						} else if(hasil['stat']=="r"){
							setTimeout(function(){
								$.toast({text: 'Activation Failed', icon: 'warning', position: 'top-right', loader: false});
								$("#aktive-btn").html('AKTIVASI');
								$("#aktive-btn").removeAttr('disabled');
								$("#aktive-msg").append('<div class="card-sub">' + hasil['message'] + '</div>');
							}, 1000);
						} else {
							// nothing to do
						}
					}
				});
			});
			$("#resete-btn").click(function() {
				var user=$("#npsn").val();
				var pass=$("#email").val();
				var tokn=$("#token").val();
				$("#resete-btn").attr('disabled', 'disabled');
				$("#show-signin").attr('disabled', 'disabled');
				$("#resete-btn").html('RESET &nbsp; <i class="fa fa-circle-notch fa-spin"></i>');
				$("#aktive-msg").empty();
				$.ajax({
					type:"POST",
					data:{npsn:user,email:pass,token:tokn},
					dataType:"text",
					cache:false,
					url: BASE_URL + "/login/pr_reset",
					success:function(result){
						hasil=$.parseJSON(result);
						if(hasil['stat']=="s"){
							setTimeout(function(){
								$.toast({text: 'Reset password berhasil', icon: 'success', position: 'top-right', loader: false});
								$("#resete-btn").html('SUCCESS');
								$("#aktive-msg").append('<div class="card-sub">' + hasil['message'] + '</div>');
							}, 1000);
							setTimeout(function(){window.location.href=BASE_URL;}, 4000);
						} else if(hasil['stat']=="f"){
							setTimeout(function(){
								$.toast({text: 'Reset password gagal', icon: 'error', position: 'top-right', loader: false});
								$("#resete-btn").html('RESET');
								$("#resete-btn").removeAttr('disabled');
								$("#show-signin").removeAttr('disabled');
								$("#aktive-msg").append('<div class="card-sub">' + hasil['message'] + '</div>');
							}, 1000);
						} else if(hasil['stat']=="r"){
							setTimeout(function(){
								$.toast({text: 'Failed to reset', icon: 'warning', position: 'top-right', loader: false});
								$("#resete-btn").html('RESET');
								$("#resete-btn").removeAttr('disabled');
								$("#show-signin").removeAttr('disabled');
								$("#aktive-msg").append('<div class="card-sub">' + hasil['message'] + '</div>');
							}, 1000);
						} else {
							// nothing to do
						}
					}
				});
			});
		})
		