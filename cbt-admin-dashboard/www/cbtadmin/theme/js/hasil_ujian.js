		$(".select2").select2();
		$("#cat_id").change(function(){
			var cat_ide = $("#cat_id").val();
			$.ajax({
				url: BASE_URL + '/hasil_ujian/by_cat',
				method: 'post',
				data: {'cate': cat_ide}
			}).done(function(i_crs){
				i_crs = JSON.parse(i_crs);
				$("#qz_panel").css('visibility','hidden');
				$("#qz_mapel").css('visibility','visible');
				$("#crs_id").empty();
				$("#qz_name").empty();
				$("#qz_pesan").empty();
				$("#qz_downld").empty();
				$("#crs_id").append('<option value="">-- Pilih Mapel --</option>');
				i_crs.forEach(function(crse){
					$("#crs_id").append('<option value="' + crse.id + '">' + crse.fullname + ' (' + crse.shortname + ') </option>')
				});
			})
		});
		$("#crs_id").change(function(){
			var crs_ide = $("#crs_id").val();
			$.ajax({
				url: BASE_URL + '/hasil_ujian/by_crs',
				method: 'post',
				data: {'crse': crs_ide}
			}).done(function(i_quiz){
				i_quiz = JSON.parse(i_quiz);
				$("#qz_panel").css('visibility','visible');
				$("#qz_name").empty();
				$("#qz_name").append(i_quiz.fullname);
				$("#qz_downld").empty();
				$("#qz_downld").append('<form role="form" method="post" action="' + BASE_URL + '/hasil_ujian/export_hasil"><button type="submit" name="qid" class="btn btn-info"><i class="fa fa-download"></i> Download Nilai</button></form><br/>');
				$("#qz_pesan").empty();
				$("#qz_pesan").append('<b>Nb : Untuk hasil yang lebih lengkap (overview/statistic/responses) dapat diunduh pada halaman quiz result moodle!</b>');				
			})
		});