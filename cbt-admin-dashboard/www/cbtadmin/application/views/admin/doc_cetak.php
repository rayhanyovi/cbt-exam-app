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
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table id="sampleTable" class="display table table-striped table-hover">
											<thead>
											  <tr align="center">
												<th class="text-center">No</th>
												<th class="text-center" width="15%">Kode Login</th>
												<th class="text-center" width="20%">Ruang</th>
												<th class="text-center">Kartu Peserta</th>
												<th class="text-center">Daftar Hadir</th>
												<th class="text-center">Kartu Meja</th>
											  </tr>
											</thead>
											<tbody>
											  <?php $no = 1; foreach ($list->result() as $row) { ?><tr align="center">
												<td><?= $no;?></td>
												<td align="left"><?= $row->kd_ruang;?></td>
												<td><?= $row->nm_ruang;?></td>
												<td><button class="btn btn-sm btn-success btn_cpes" name="kartu" id="<?= $row->no_ruang;?>" title="Kartu Peserta R.<?= $row->no_ruang;?>"><i class="fa fa-print"></i></button></td>
												<td><button class="btn btn-sm btn-primary btn_chdr" name="hadir" id="<?= $row->no_ruang;?>" title="Daftar Hadir R.<?= $row->no_ruang;?>"><i class="fa fa-print"></i></button></td>
												<td><button class="btn btn-sm btn-warning btn_cmja" name="meja" id="<?= $row->no_ruang;?>" title="Kartu Meja R.<?= $row->no_ruang;?>"><i class="fa fa-print"></i></button></td>
											  </tr>
											<?php $no++; } ?></tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>