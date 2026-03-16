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

					<?= u_alert(); ?>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><?= $title ?></div>
										<div class="card-tools">
											<a href="status_peserta/inprogress" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label"><i class="fa fa-angle-double-right"></i></span> List Belum Submit
											</a>
										</div>
									</div>
								</div>
								<div class="card-body">
									<?php if (!$nama) { ?><b>Belum ada test yang aktif</b>, silahkan <?= cek_admin() ? 'aktifkan daftar test pada menu <b>Status Test</b>' : 'menghubungi admin utama untuk mengaktifkan status test' ?>!
									<?php } else { ?><div class="table-responsive">
										<table id="sampleTable" class="display table table-striped table-hover">
											<thead>
												<tr align="center">
													<th>No</th>
													<th>Username</th>
													<th>Nama Peserta</th>
													<th>Kelas</th>
													<th>Tes</th>
													<?php if (cek_admin()) { ?><th>Ruang</th>
													<?php } else { ?><th>Activity</th>
													<?php } ?><th>Status</th>
												</tr>
											</thead>
											<tbody>
												<?php $i = 1; foreach ($isi->result() as $row) { ?><tr align="center">
													<td><?= $i;?></td>
													<td><?= strtoupper($row->username);?></td>
													<td align="left"><?= strtoupper($row->firstname);?></td>
													<td><?= strtoupper($row->lastname);?></td>
													<td><?= strtoupper($row->shortname);?></td>
													<?php if (cek_admin()) { ?><td><?= $row->address;?></td>
													<td><?= ($row->state == 'inprogress') ? '<span style="color:#ff0000">Belum submit</span>' : 'Sudah submit' ?></td>
													<?php } else { if ($row->state == 'inprogress') { ?><td><?= date('H:i:s', $row->timemodified);?></td>
													<td><span style="color:#ff0000">Belum submit</span></td>
													<?php } else { ?><td>--:--:--</td>
													<td>Sudah submit</td>
												<?php } } ?></tr>
											<?php $i++; } ?></tbody>
										</table>
									</div>
								<?php } ?></div>
							</div>
						</div>
					</div>