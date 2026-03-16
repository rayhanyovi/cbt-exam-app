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
								<a href="#"><?= $title ?></a>
							</li>
						</ul>
					</div>

					<?= u_alert() ?>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><?= $title ?></div>
										<div class="card-tools">
											<?php if(cek_admin()){ ?><a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
												<span class="btn-label">
													<i class="fa fa-cog"></i>
												</span>
												Option
											</a>
											<div class="dropdown-menu">
												<div class="arrow"></div>
												<a class="dropdown-item reset_def" href="#"><i class="fa fa-retweet"></i>&nbsp; Reset Default</a>
											</div>
										<?php } ?></div>
									</div>
								</div>
								<div class="card-body">
									<form id="status" method="post" action="<?= base_url($act);?>"></form>
									<form id="visib" method="post" action="<?= base_url($aks);?>"></form>
									<div class="row">
										<div class="col-md-2">
											<div class="form-group">
												<label for="placeholder-input" class="form-control-label">Token</label>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<input type="text" class="form-control" value="<?= ($show) ? $token . $last : 'Token belum direlease administrator' ?>" readonly>
											</div>
										</div>
										<?php if(cek_admin()){ ?><div class="col-md-2">
											<div class="form-group">
												<button form="visib" name="vtoken" value="<?= ($show) ? '0' : '1' ?>" class="btn btn-<?= ($show) ? 'warning' : 'info' ?> btn-token"><?= ($show) ? 'Change' : 'Release' ?></button>
											</div>
										</div>
									<?php } ?></div>
									<div class="row">
										<div class="col-md-2">
											<div class="form-group">
												<label for="placeholder-input" class="form-control-label">Daftar Test</label>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<?php if(cek_admin()){?><select form="status" name="kat_id" id="kat_id" class="form-control select2"<?= $check;?> required>
													<?php if (!$isi->row()) { ?><option value="">-- Pilih Test --</option>
													<?php } else { ?><option selected value="<?= $isi->row()->id; ?>"><?= $isi->row()->name; ?></option>
													<option value="">-- Pilih Test --</option>
													<?php } foreach ($opt->result() as $opsi) { ?><option value="<?= $opsi->id;?>"><?= $opsi->name;?></option>
												<?php } ?></select>
												<?php } else { ?><input type="text" class="form-control" value="<?= ($isi->row()) ? $isi->row()->name : 'Belum ada test aktif' ?>" readonly>
											<?php } ?></div>
										</div>
										<?php if(cek_admin()){ ?><div class="col-md-2">
											<div class="form-group">
												<span id="daftare"><button class="btn btn-primary" data-toggle="modal" data-target="#modal_mapel">Matpel&nbsp;</button></span>
											</div>
										</div>
										<div class="modal fade custom-modal" id="modal_mapel" tabindex="-1" role="dialog" aria-labelledby="modal_mapel" aria-hidden="true">
										  <div class="modal-dialog">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title">Daftar Mapel Ujian</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
													  <span aria-hidden="true">&times;</span>
													</button>
												</div>
												<form id="course" method="post" action="<?= base_url($akt);?>">
												<div class="modal-body">
													<table id="ujianlist" class="table table-hover table-sm display" cellspacing="0" width="100%">
													  <thead>
														<tr>
															<th>No</th>
															<th width="75%">Nama Pelajaran</th>
															<th>Status</th>
														</tr>
													  </thead>
													  <tbody>
														<?php $i = 1; foreach ($crs->result() as $row) { ?><tr>
															<td style="text-align:center"><?= $i ?></td>
															<td width="80%"><?= $row->fullname .' <span style="color:#d3d3d3"><em>('.$row->shortname .')</em></span>'; ?></td>
															<td><input type="checkbox" name="idne[]" value="<?= $row->id ?>" data-toggle="toggle" data-size="small" data-offstyle="danger"<?php if($row->visible) echo ' checked'?>></td>
														</tr>
														<?php $i++; } ?></tbody>
													</table>
												</div>
												<div class="modal-footer">
													<button type="submit" class="btn btn-info btn-simpan">Simpan Semua</button>
												</div>
												</form>
											</div>
										  </div>
										</div>
									<?php } ?></div>
									<div class="row mt-2">
										<?php if(cek_admin()){?><div class="col-md-2">
											<div class="form-group">
												<button form="status" class="btn btn-success btn-simpan">Simpan</button>
											</div>
										</div>
									<?php } ?></div>
								</div>
							</div>
						</div>
					</div>