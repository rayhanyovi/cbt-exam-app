				<div class="page-inner">
					<div class="page-header">
						<ul class="breadcrumbs2">
							<li class="nav-home">
								<a href="#">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Daftar Peserta</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Data CBTAdmin</a>
							</li>
						</ul>
					</div>

					<div class="alert alert-danger" role="alert">
						Daftar peserta CBTAdmin digunakan untuk keperluan dokumen ujian (kartu peserta, daftar hadir, berita acara, dsb), serta
						dapat digunakan untuk generate username peserta ke moodle.
					</div>

					<?= u_alert(); ?>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title">Daftar Peserta CBTAdmin</div>
										<div class="card-tools">
											<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
												<span class="btn-label">
													<i class="fa fa-cog"></i>
												</span>
												Option
											</a>
											<div class="dropdown-menu">
												<div class="arrow"></div>
												<a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal_upl_cbt"><i class="fa fa-file"></i>&nbsp; Upload Template</a>
												<a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal_syn_dap"><i class="fa fa-sync"></i>&nbsp; Sync Dapodik</a>
												<a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal_upd_cbt"><i class="fa fa-server"></i>&nbsp; Update Massal</a>
												<a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal_exp_cbt"><i class="fa fa-download"></i>&nbsp; Export2Moodle</a>
												<a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal_del_all"><i class="fa fa-trash"></i>&nbsp; Reset Data</a>
											</div>
										</div>
									</div>
								</div>
								<div class="card-body">
									<?php $isix = $isi->num_rows();?>
									<div class="table-responsive">
										<table id="sampleTable" class="display table table-striped table-hover" >
											<thead>
											  <tr align="center">
												<th class="text-center" width="25">No</th>
												<th class="text-center">Username</th>
												<th class="text-center">Nama Peserta</th>
												<th class="text-center">Rombel</th>
												<th class="text-center">Ruang</th>
												<th class="text-center">Kel. Sesi</th>
												<?php if(cek_admin()){ ?><th class="text-center">Aksi</th>
											  <?php } ?></tr>
											</thead>
											<tbody>
											<?php $no = 1; foreach ($isi->result() as $row) { ?>
											  <tr align="center">
												<td><?= $no;?></td>
												<td><?= $row->username;?></td>
												<td align="left"><?= $row->firstname;?></td>
												<td><?= $row->lastname;?></td>
												<td><?= $row->address;?></td>
												<td><?= $row->idnumber;?></td>
												<?php if(cek_admin()){ ?><td style="text-align: center;">
													<button class="btn btn-primary btn-sm edit_data" name="edit" id="<?= $row->id ?>"><i class="fa fa-edit"></i></button>
													<button class="btn btn-danger btn-sm hps_data" name="hapus" id="<?= $row->id ?>"><i class="fa fa-trash"></i></button>
												</td>
											  <?php } ?></tr>
											<?php $no++; } ?></tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal fade custom-modal" id="modal_upl_cbt" tabindex="-1" role="dialog">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h3 class="modal-title">Upload Template Data Peserta CBTAdmin</h3>
									<button class="close" data-dismiss="modal"><span>&times;</span></button>
								</div>
								<div class="modal-body">
									<div class="form-group row col-md-12">
										<div class="col-md-3">
											<label>Template</label>
										</div>
										<div class="col-md-9">
											<a href="<?= base_url('/assets/template')?>/temp_user_cbtadmin.xlsx" class="btn btn-warning btn-sm"><i class="fa fa-download"></i> Template Data Peserta</a>
										</div>
									</div>
									<form id="cbt_upl" action="<?= base_url($aksi1)?>" enctype="multipart/form-data" method="post"></form>
									<div class="form-group row col-md-12">
										<div class="col-md-3">
											<label>Upload File</label>
										</div>
										<div class="col-md-9">
											<input form="cbt_upl" type="file" class="form-control form-control-file" name="file" required>
										</div>
									</div>
									<div class="form-group row col-md-12">
										<div class="col-md-3">
											<label>Prefix Username</label>
										</div>
										<div class="col-md-9">
											<input form="cbt_upl" class="form-control" name="pes_user" placeholder="Contoh : cbt, pas, pts, dsb.z">
										</div>
									</div>
									<div class="form-group row col-md-12">
										<div class="col-md-6">
											<label>Gunakan&nbsp;rombel&nbsp;sebagai&nbsp;ruang?</label>
										</div>
										<div class="col-md-6">
											<input form="cbt_upl" type="checkbox" name="pes_room">
										</div>
									</div>
									<?php if($isix){?><div class="form-group row col-md-12">
										<div class="col-md-12">
											<span style="color:#ff0000">Aplikasi mendeteksi daftar peserta CBTAdmin telah terisi. Apabila Anda melakukan upload ulang, maka data peserta lama (termasuk dokumen berita acara) akan terhapus!</span>
										</div>
									</div>
								<?php } ?></div>
								<div class="modal-footer">
									<button class="btn btn-sm btn-secondary" data-dismiss="modal"><i class="fa fa-window-close"></i> Cancel</button>
									<button form="cbt_upl" class="btn btn-sm btn-primary pes_save_btn"><i class="fa fa-upload"></i> Upload</button>
								</div>

							</div>
						</div>
					</div>
					<div class="modal fade custom-modal" id="modal_syn_dap" tabindex="-1" role="dialog">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<h3 class="modal-title">Sync Server Dapodik</h3>
									<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>          	
								</div>
								<div class="modal-body">
									<div class="form-group">
										Tools ini digunakan untuk mengambil data peserta dari server dapodik.
									</div>
									<div class="form-group row col-md-12">
										<div class="col-md-4">
											<label>IP Dapodik</label>
										</div>
										<div class="col-md-8">
											<input class="form-control" id="srv_ips" name="ipne" placeholder="Contoh: 192.168.10.123:5774" value="" required>
										</div>
									</div>
									<div class="form-group row col-md-12">
										<div class="col-md-4">
											<label>Key Webservice</label>
										</div>
										<div class="col-md-8">
											<input class="form-control" id="srv_key" name="keys" placeholder="Masukkan key webservice dapodik" value="" required>
										</div>
									</div>
									<div class="form-group row col-md-12">
										<div class="col-md-4">
											<label>Prefix Username</label>
										</div>
										<div class="col-md-8">
											<input class="form-control" id="usr_key" name="usernm" placeholder="Contoh : cbt, pas, pts, dsb." required>
										</div>
									</div>
									<div class="form-group row col-md-12">
										<div class="col-md-6">
											<label>Gunakan&nbsp;rombel&nbsp;sebagai&nbsp;ruang?</label>
										</div>
										<div class="col-md-6">
											<input type="checkbox" id="srv_rmb" name="rruang">
										</div>
									</div>
									<div class="form-group">
										Klik <b>"Simpan"</b> untuk menyimpan pengaturan koneksi dapodik<br/>
										Klik <b>"Get Data"</b> untuk memulai proses pengambilan data dapodik
									</div>
									<?php if($isix){?><div class="form-group row col-md-12">
										<div class="col-md-12">
											<span style="color:#ff0000">Aplikasi mendeteksi daftar peserta CBTAdmin telah terisi. Apabila Anda melakukan sync ulang, maka data peserta lama (termasuk dokumen berita acara) akan terhapus!</span>
										</div>
									</div>
								<?php } ?></div>
								<div class="modal-footer">
									<button class="btn btn-sm btn-success get_data_btn" id="get_data_dap"><i class="fa fa-sync"></i> Get Data</button>
									<button class="btn btn-sm btn-primary save_data_btn float-right" id="dtserver_save"><i class="fa fa-save"></i> Simpan</button>
								</div>
							</div>
						</div>
					</div>
					<div class="modal fade custom-modal" id="modal_upd_cbt" tabindex="-1" role="dialog">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h3 class="modal-title">Update Data Peserta (Massal)</h3>
									<button class="close" data-dismiss="modal"><span>&times;</span></button>
								</div>
								<div class="modal-body">
									<form id="pd_und" action="<?= base_url($aksi2)?>" method="post"></form>
									<form id="cbt_upd" action="<?= base_url($aksi3)?>" enctype="multipart/form-data" method="post"></form>
									<div class="form-group row col-md-12">
										<div class="col-md-3">
											<label>Data Peserta : </label>
										</div>
										<div class="col-md-9">
											<button form="pd_und" class="btn btn-sm btn-warning"><i class="fa fa-download"></i> Unduh Data Peserta</button>
										</div>
									</div>
									<div class="form-group row col-md-12">
										<div class="col-md-3">
											<label>File Updater : </label>
										</div>
										<div class="col-md-9">
											<input form="cbt_upd" type="file" class="form-control-file" name="file" id="update_user_val" required>
										</div>
									</div>
								</div>
								<div class="modal-footer">
									<button class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
									<button form="cbt_upd" class="btn btn-primary btn-sm pes_upd_btn"><i class="fa fa-upload"></i> Update</button>
								</div>
								
							</div>
						</div>
					</div>
					<div class="modal fade custom-modal" id="modal_exp_cbt" tabindex="-1" role="dialog">
						<div class="modal-dialog">
							<div class="modal-content">
								<form id="cbt_exp" action="<?= base_url($aksi4)?>" method="post"></form>
								<div class="modal-header">
									<h3 class="modal-title">Export Data Peserta</h3>
									<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>          	
								</div>
								<div class="modal-body">
									<div class="form-group">
										<p>Pastikan data peserta sudah fix sebelum diupload ke moodle sehingga tidak terjadi perbedaan data antara CBTAdmin dengan Moodle.</p>
									</div>
								</div>
								<div class="modal-footer">
									<button form="cbt_exp" class="btn btn-sm btn-success float-right"><i class="fa fa-sync"></i> Generate Format Moodle</button>
								</div>
							</div>
						</div>
					</div>
					<div class="modal fade custom-modal" id="editModal" tabindex="-1" role="dialog">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<form id="pes_edit" action="<?= base_url($aksi5)?>" method="post"></form>
								<div class="modal-header">
									<h3 class="modal-title">Edit Data Peserta</h3>
									<button class="close" data-dismiss="modal"><span>&times;</span></button>
								</div>
								
								<div class="modal-body" id="dt_edit"></div>
								<div class="modal-footer">
									<button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
									<button type="submit" form="pes_edit" class="btn btn-primary">Simpan</button>
								</div>
								
							</div>
						</div>
					</div>
					<div class="modal fade custom-modal" id="modal_del_all" tabindex="-1" role="dialog">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<h3 class="modal-title">Reset Daftar Peserta CBTAdmin</h3>
									<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>          	
								</div>
								<div class="modal-body">
									<div class="form-group">
										<p>Tools ini menghapus semua Daftar Peserta CBTAdmin.</p>
										<p><span style="color:#ff0000"><b>Peringatan!</b><br/>Dokumen berita acara & daftar hadir yang telah diisi akan ikut terhapus.</span></p>
									</div>
								</div>
								<div class="modal-footer">
									<button id="rst_peserta" class="btn btn-sm btn-danger pes_rst_btn"><i class="fa fa-trash"></i> Reset Data</button>
								</div>
							</div>
						</div>
					</div>
