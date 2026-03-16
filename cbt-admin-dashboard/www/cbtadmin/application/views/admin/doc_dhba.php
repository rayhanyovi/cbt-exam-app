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
								<form id="hadir" method="post" action="<?= base_url($aksi1)?>"></form>
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><?= $title ?></div>
										<div class="card-tools">
											<?php if(cek_admin()){ ?><button type="button" class="btn btn-success btn-border btn-round btn-sm mr-2" data-toggle="modal" data-target="#modal_akses"><i class="fa fa-edit"></i> Isi Laporan</button>
											<?php } else { ?><a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
												<span class="btn-label">
													<i class="fa fa-edit"></i>
												</span>
												Isi Laporan
											</a>
											<div class="dropdown-menu">
												<div class="arrow"></div>
												<button class="dropdown-item" type="submit" form="hadir"><i class="fa fa-file-alt"></i> Tanpa Sesi</button>
												<button class="dropdown-item" type="submit" form="hadir" name="idne" value="1"><i class="fa fa-file-alt"></i> Kelompok Sesi 1</button>
												<button class="dropdown-item" type="submit" form="hadir" name="idne" value="2"><i class="fa fa-file-alt"></i> Kelompok Sesi 2</button>
												<button class="dropdown-item" type="submit" form="hadir" name="idne" value="3"><i class="fa fa-file-alt"></i> Kelompok Sesi 3</button>
											</div>
										<?php } ?></div>
									</div>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table id="sampleTable" class="display table table-striped-bd-default table-hover">
											<thead>
												<tr align="center">
													<th>No</th>
													<th>Tanggal</th>
													<th>Ruang</th>
													<th>Sesi</th>
													<th>Pelajaran</th>
													<th>Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php $i = 1; foreach ($isi->result() as $row) { ?><tr align="center">
													<td><?= $i;?></td>
													<td><?= $row->tanggal;?></td>
													<td><?= $row->ruang;?></td>
													<td><?= $row->sesi;?></td>
													<td><?= $row->mapel;?></td>
													<td style="text-align: center;">
														<button title="Berita Acara" class="btn btn-primary btn-sm doc_prt" id="<?= $row->ulink ?>"><i class="fa fa-file"></i></button>
														<button title="Daftar Hadir" class="btn btn-success btn-sm doc_dha" id="<?= $row->ulink ?>"><i class="fa fa-list"></i></button>
														<button title="Delete" class="btn btn-danger btn-sm doc_del" id="<?= $row->ulink ?>" name="<?= $row->mapel ?>"><i class="fa fa-trash"></i></button>
													</td>
												</tr>
											<?php $i++; } ?></tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal fade custom-modal" id="modal_akses" tabindex="-1" role="dialog">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h3 class="modal-title">Laporan Kehadiran</h3>
									<button class="close" data-dismiss="modal"><span>&times;</span></button>
								</div>
								<div class="modal-body">
									Pengisian laporan kehadiran hanya dapat dilakukan menggunakan akses proktor / admin ruangan.
								</div>															
								<div class="modal-footer">
									<button class="btn btn-success" data-dismiss="modal">Tutup</button>
								</div>
							</div>
						</div>
					</div>