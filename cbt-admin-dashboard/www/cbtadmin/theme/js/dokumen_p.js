		$(document).on('click', '.btn_cpes', function(){
			var idne = $(this).attr("id");
			var name = $(this).attr("name");
			$.ajax({
				url: BASE_URL + '/dokumen/s_docs',
				method:'POST',
				data:{'idne': idne},
				success:function(result){
					hasil=$.parseJSON(result)
					if(hasil['stat']=="s"){
						window.open(BASE_URL + '/dokumen/p_' + name, '_blank');
					} else {
						// nothing to do..
					}
				}
			});
		});
		$(document).on('click', '.btn_chdr', function(){
			var idne = $(this).attr("id");
			var name = $(this).attr("name");
			$.ajax({
				url: BASE_URL + '/dokumen/s_docs',
				method:'POST',
				data:{'idne': idne},
				success:function(result){
					hasil=$.parseJSON(result)
					if(hasil['stat']=="s"){
						window.open(BASE_URL + '/dokumen/p_' + name, '_blank');
					} else {
						// nothing to do..
					}
				}
			});
		});
		$(document).on('click', '.btn_cmja', function(){
			var idne = $(this).attr("id");
			var name = $(this).attr("name");
			$.ajax({
				url: BASE_URL + '/dokumen/s_docs',
				method:'POST',
				data:{'idne': idne},
				success:function(result){
					hasil=$.parseJSON(result)
					if(hasil['stat']=="s"){
						window.open(BASE_URL + '/dokumen/p_' + name, '_blank');
					} else {
						// nothing to do..
					}
				}
			});
		});