		$('#sampleTable').DataTable({"pageLength": 25 });
		$(document).on('click', '.blockpes', function(){
			var idne = $(this).attr("id");
			$.ajax({
				url: BASE_URL + '/daftar_peserta/user_block',
				method:'POST',
				data:{'idne': idne},
				success:function(result){
					hasil=$.parseJSON(result)
					if(hasil['stat']=="s"){
						$.toast({heading: 'Blocked', text: 'Peserta telah diblok!', icon: 'error', position: 'top-right', loader: false});
						setTimeout(function(){window.location.href=BASE_URL + '/daftar_peserta';},1000);
					} else {
						$.toast({heading: 'Gagal', text: 'Gagal melakukan blocking!', icon: 'warning', position: 'top-right', loader: false});
					}
				}
			});
		});
		$(document).on('click', '.unblockpes', function(){
			var idne = $(this).attr("id");
			$.ajax({
				url: BASE_URL + '/daftar_peserta/user_unblock',
				method:'POST',
				data:{'idne': idne},
				success:function(result){
					hasil=$.parseJSON(result)
					if(hasil['stat']=="s"){
						$.toast({heading: 'Unblocked', text: 'Peserta dapat login kembali!', icon: 'success', position: 'top-right', loader: false});
						setTimeout(function(){window.location.href=BASE_URL + '/daftar_peserta';},1000);
					} else {
						$.toast({heading: 'Gagal', text: 'Gagal melakukan unblocking!', icon: 'warning', position: 'top-right', loader: false});
					}
				}
			});
		});