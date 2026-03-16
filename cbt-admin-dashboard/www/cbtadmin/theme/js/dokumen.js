		$('#sampleTable').DataTable({ pageLength: 25 });
		$('#ruangTable').DataTable({
			columnDefs: [{
			  orderable: false,
			  targets: [0,1,2,3]
			}],
			order: [[0,'asc']],
			scrollY: '325px',
			scrollCollapse: true,
			searching: false,
			paging: false
		});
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
						window.open(BASE_URL + '/dokumen/p_' + name);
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
						window.open(BASE_URL + '/dokumen/p_' + name);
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
						window.open(BASE_URL + '/dokumen/p_' + name);
					} else {
						// nothing to do..
					}
				}
			});
		});
		$(document).on('click', '.doc_prt', function(){
			var idne = $(this).attr("id");
			window.open(BASE_URL + '/dokumen/ba_cetak/' + idne);
		});
		$(document).on('click', '.doc_dha', function(){
			var idne = $(this).attr("id");
			window.open(BASE_URL + '/dokumen/dh_cetak/' + idne);
		});
		$(document).on('click', '.doc_del', function(e){
			var idne = $(this).attr("id");
			var nama = $(this).attr("name");
			if(!confirm('Yakin menghapus laporan kehadiran ' + nama + '?'))e.preventDefault();
			else {
				$.ajax({
					url: BASE_URL + '/dokumen/laporan_del',
					method:'POST',
					data:{'idne': idne},
					success:function(idata){
					$.toast({heading: 'Deleted', text: 'Dokumen dihapus!', icon: 'success', position: 'top-right', loader: false});
					setTimeout(function(){window.location.href=BASE_URL + '/dokumen';},1000);
					}
				});
			}
		});
		