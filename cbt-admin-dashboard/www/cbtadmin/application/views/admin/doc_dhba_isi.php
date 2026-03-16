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
								<a href="#">Dokumen</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#"><?= $title ?></a>
							</li>
						</ul>
					</div>

					<?= u_alert(); ?>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><?= $title ?></div>
										<div class="card-tools"><?php $time = time();
										$dt = date('d-m-Y', $time);
										$hr = date('N', $time);
										?><a href="<?= base_url('dokumen')?>" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label"><i class="fa fa-angle-double-left"></i></span> Kembali
										</a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<form id="simpan_dh" method="post" action="<?= base_url($aksi1) ?>"></form>
									<div class="row">
										<div class="col-md-4">
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Pelajaran</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="mapel" placeholder="Pelajaran" required>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Hari</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="hari" value="<?= tgl_id($hr)?>" required>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Tanggal</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="tanggal" value="<?= $dt ?>" required>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Waktu</label>
													</div>
												</div>
												<div class="col-md-4">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="t_start" value="<?= ( date('H', $time) - 1) .':00'?>" required>
													</div>
												</div>
												
												<div class="col-md-4">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="t_finish" value="<?= ( date('H', $time) + 1 ) .':00'?>" required>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Proktor</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="pr_nama" placeholder="Nama Proktor">
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Proktor ID</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="pr_jns" placeholder="NIP/NIY/dsb.">
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Proktor No.ID</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="pr_id" placeholder="1980123423341001">
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Sesi ke</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="sesi" placeholder="1/2/3">
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Pengawas</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="pg_nama" placeholder="Nama Pengawas">
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Pengawas ID</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="pg_jns" placeholder="NIP/NIY/dsb.">
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Pengawas No.ID</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<input form="simpan_dh" type="text" class="form-control form-control-sm" name="pg_id" placeholder="1980123423341001">
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group">
														<label for="placeholder-input" class="form-control-label">Catatan</label>
													</div>
												</div>
												<div class="col-md-8">
													<div class="form-group">
														<textarea form="simpan_dh" type="text" class="form-control form-control-sm" name="catatan" rows="3" placeholder="Ujian berjalan dengan tertib dan Lancar / dsb." required></textarea>
													</div>
												</div>
											</div>
										</div>
									</div>
									<br/>
									<div class="table-responsive">
										<table class="table table-striped-bd-default display" cellspacing="0" width="100%">
											<thead>
												<tr align="center">
													<th>Username</th>
													<th>Nama Peserta</th>
													<th>Rombel</th>
													<th>Kel. Sesi</th>
													<th width="20%">Keterangan</th>
												</tr>
											</thead>
											<tbody>
												<?php $i = 1; foreach ($isi->result() as $row) { ?><tr align="center">
													<td><?= strtoupper($row->username) ?></td>
													<td align="left"><?= $row->firstname ?></td>
													<td><?= $row->lastname ?></td>
													<td><?= $row->idnumber ?></td>
													<td>
													  <select form="simpan_dh" name="alesane[]" class="form-control form-control-sm">
														<option value="0">Hadir</option>
														<option value="s">Sakit</option>
														<option value="i">Izin</option>
														<option value="a">Tanpa Keterangan</option>
													  </select>
													</td>
												</tr>
											<?php $i++; }?></tbody>
										</table>
									</div>
									<br/>
									<div class="row">
										<div class="col-md-12">
											<button form="simpan_dh" class="btn btn-primary" type="submit">Simpan</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>