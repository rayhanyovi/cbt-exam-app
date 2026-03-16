		$('#loginTable').DataTable({
			columnDefs: [{
			  orderable: false,
			  targets: 0
			}],
			select: {
			  style:    'os',
			  selector: 'td:first-child'
			},
			pageLength: 50,
			order: [[1,'asc']]
		});
		
		$("#check-all").click(function () {
			$(".select-checkbox").prop('checked', $(this).prop('checked'));
		});
