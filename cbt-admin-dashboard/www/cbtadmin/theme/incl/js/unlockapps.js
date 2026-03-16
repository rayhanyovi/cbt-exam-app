		window.onload = function(){
			showJam();
			rEloads();
		};
		function showJam(){
			var date = new Date(new Date().getTime() - 3000), h = date.getHours(), m = date.getMinutes(), s = date.getSeconds();
			h = (h < 10) ? "0" + h : h;
			m = (m < 10) ? "0" + m : m;
			s = (s < 10) ? "0" + s : s;
			var time = h + ":" + m + ":" + s;
			$("#timer").html(time);
			setTimeout(showJam, 1000);
		}
		function rEloads(){
			var time = new Date(new Date().getTime() - 3000), secs = (60 - time.getSeconds()) * 1000;
			setTimeout(function(){location.reload();}, secs);
		}
