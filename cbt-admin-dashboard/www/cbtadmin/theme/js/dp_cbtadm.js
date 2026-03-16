		$('#sampleTable').DataTable({"pageLength": 25 });
		$(document).on('click', '.edit_data', function(){
			var idne = $(this).attr("id");
			$.ajax({
				url: BASE_URL + '/daftar_peserta/by_id',
				method:'POST',
				data:{'idne': idne},
				success:function(idata){
				$('#dt_edit').html(idata);
				$('#editModal').modal('show');
				}
			});
		});
		$(document).on('click', '.hps_data', function(e){
			if(!confirm('Anda yakin akan menghapus data ini?'))e.preventDefault(); 
			else {
			var idne = $(this).attr('id');
			$.ajax({
				url: BASE_URL + '/daftar_peserta/pes_hps',
				method:'POST',
				data:{'idne': idne},
				success: function(result){
					setTimeout(function(){window.location.href= BASE_URL + '/daftar_peserta/cbtadmin';},500);
				}
			});
			}
		});
		$(document).on('click', '.pes_rst_btn', function(e){
			if(!confirm('Yakin akan melakukan reset daftar peserta CBTAdmin?'))e.preventDefault(); 
			else {
			var idne = $(this).attr('id');
			$.ajax({
				url: BASE_URL + '/daftar_peserta/pes_reset',
				method:'POST',
				data:{'idne': idne},
				success: function(result){
					setTimeout(function(){window.location.href=BASE_URL + '/daftar_peserta/cbtadmin';},500);
				}
			});
			}
		});
		$('#dtserver_save').on('click', function(e) {
			var ipne = $('#srv_ips').val();
			var keys = $('#srv_key').val();
			$.ajax({
				url: BASE_URL + '/daftar_peserta/dap_save',
				method:'POST',
				data:{'ipne': ipne, 'keys': keys},
				success: function(result){
					$.toast({text: 'Pengaturan server dapodik disimpan', icon: 'success', position: 'top-right', loader: false});
				},
				error: function(result) {
					$.toast({heading: 'Gagal', text: 'Pengaturan gagal disimpan', icon: 'error', position: 'top-right', loader: false});
				}
			});
		});
		$('#get_data_dap').on('click', function() {
			$('.get_data_btn').html('<i class="fas fa-spinner fa-spin"></i> Process...');
			$('.save_data_btn').attr('disabled', 'disabled');
			var rruang = $('input[name="rruang"]').is(':checked');
			var usernm = $('#usr_key').val();
			var idne = '';
			$.ajax({
				url: BASE_URL + '/daftar_peserta/dap_sync',
				method:'POST',
				data: {'idne': idne, 'rruang': rruang, 'user': usernm},
				success: function(respon) {
					var hasil=$.parseJSON(respon);
					if(hasil['stat']=='f'){
						$.toast({heading: 'Gagal', text: hasil['message'], icon: 'error', position: 'top-right', loader: false});
						setTimeout(function(){
							$('.get_data_btn').html('<i class="fa fa-sync"></i> Get Data');
							$('.save_data_btn').removeAttr('disabled');
						},400);
					} else {
						$.toast({heading: 'Simpan', text: 'Data peserta ditambahkan', icon: 'success', position: 'top-right', loader: false});
						setTimeout(function(){
							$('.get_data_btn').html('<i class="fa fa-sync"></i> Get Data');
							$('.save_data_btn').removeAttr('disabled');
						},400);
						$('input[name="usernm"]').val('');
						$('input[name="rruang"]').val('');
						$('#modal_syn_dap').modal('hide');
						setTimeout(function(){window.location.href= BASE_URL + '/daftar_peserta/cbtadmin';},1000);
					}
				},
				error: function(respon) {
					console.log(respon);
					$.toast({heading: 'Error', text: 'Gagal mengambil data Dapodik', icon: 'warning', position: 'top-right', loader: false});
					setTimeout(function(){
						$('.get_data_btn').html('<i class="fa fa-sync"></i> Get Data');
						$('.save_data_btn').removeAttr('disabled');
					},400);
					setTimeout(function(){window.location.href= BASE_URL + '/daftar_peserta/cbtadmin';},1000);
				}
			});
		});