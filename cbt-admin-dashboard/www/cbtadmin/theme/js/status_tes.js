		$('.select2').select2();
		var table = $('#ujianlist').DataTable({
			"searching": false,
			"scrollCollapse": true,
			"paging": false
		});
		$("#kat_id").change(function(){
			$("#daftare").empty();
		});
		$(document).on('click', '.reset_def', function(e){
			if(!confirm('Kembalikan status tes ke pengaturan awal?'))e.preventDefault(); 
			else {
				$.ajax({
					url: 'status_tes/clear',
					method:'POST',
					success: function(result){
						setTimeout(function(){window.location.href='status_tes';},500);
					}
				});
			}
		});