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
								<a href="#">Status Peserta</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#"><?= $title ?></a>
							</li>
						</ul>
					</div>

					<?= u_alert(); ?><div class="row">
						<div class="col-md-12">
							<form id="cron" method="post" action="<?= base_url($aksi)?>"></form>
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><?= $title ?></div>
										<div class="card-tools">
											<a href="<?= base_url('status_peserta')?>" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label"><i class="fa fa-angle-double-left"></i></span> Kembali
											</a>
											<?php if(cek_admin()){ ?><button type="submit" form="cron" class="btn btn-warning btn-border btn-round btn-sm mr-2">
												<span class="btn-label"><i class="fa fa-sync"></i></span>&nbsp; Jalankan Cron
											</button><?php } else { ?><a href="<?= base_url('status_peserta/inprogress') ?>" class="btn btn-warning btn-border btn-round btn-sm mr-2">
												<span class="btn-label"><i class="fa fa-sync"></i></span>&nbsp; Refresh
											</a>
										<?php } ?></div>
									</div>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table id="sampleTable" class="display table table-striped table-hover">
											<thead>
												<tr align="center">
													<th>No</th>
													<th>Username</th>
													<th>Nama Peserta</th>
													<?php if (cek_admin()) { ?><th>Ruang</th>
													<?php } else { ?><th>Kelas</th>
													<?php } ?><th>Tes</th>
													<th>Activity</th>
													<th>Status</th>
												</tr>
											</thead>
											<tbody>
												<?php $i = 1; foreach ($isi->result() as $row) { ?><tr align="center">
													<td><?= $i;?></td>
													<td><?= strtoupper($row->username);?></td>
													<td align="left"><?= strtoupper($row->firstname);?></td>
													<?php if (cek_admin()) { ?><td><?= $row->address;?></td>
													<?php } else { ?><td><?= strtoupper($row->lastname);?></td>
													<?php } ?><td><?= strtoupper($row->shortname);?></td>
													<td><?= date('H:i:s', $row->timemodified);?></td>
													<td><span style="color:#ff0000">Belum submit</span></td>
												</tr>
											<?php $i++; } ?></tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>