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

					<?= u_alert() ?>
					<div class="row">
						<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><i class="fa fa-building"></i> Daftar Ruang</div>
										<div class="card-tools">
											<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="window.open('<?= base_url('dokumen/cetak_kdproktor')?>')">
												<span class="btn-label"><i class="fa fa-print"></i></span> Cetak Kode Login
											</button>
										</div>
									</div>
								</div>
								<div class="card-body">
									<form id="nmrg" method="post" action="<?= base_url($aksi2)?>">
									  <table id="ruangTable" class="table table-striped table-hover display" cellspacing="0" width="100%">
										<thead>
										  <tr style="text-align: center;">
											<th>No</th>
											<th width="35%">Kode Login</th>
											<th>Password</th>
											<th>Nama Ruang</th>
										  </tr>
										</thead>
										<tbody>
											<?php $n = 1; foreach ($list->result() as $row) { ?><tr style="text-align: center;vertical-align: middle;">
												<td><?= $n;?></td>
												<td style="text-align: left;vertical-align: middle;"><?= $row->kd_ruang?></td>
												<td style="text-align: center;vertical-align: middle;"><?= $row->ps_ruang?></td>
												<td><input type="text" name="<?= $row->no_ruang?>" class="form-control form-control-sm" placeholder="Masukkan nama ruang / lab" value="<?= $row->nm_ruang;?>" required></td>
											</tr>
										<?php $n++; } ?></tbody>
									  </table>
									</form>
									<div class="form-group">
										<button form="nmrg" type="submit" class="btn btn-success"<?= ($list->num_rows()) ? '':' disabled' ?>>Simpan</button>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><i class="fa fa-edit"></i> Nama Ujian / Kegiatan</div>
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<div class="form-group">
										Masukkan nama ujian / kegiatan dan tahun ajaran:
									</div>
									<form role="form" method="post" action="<?= base_url($aksi1)?>">
									<div class="form-group">
										<div class="row">
											<div class="col-md-8">
												<input type="text" class="form-control" name="id_kg" value="<?= $nm_kg ?>" placeholder="Contoh : Penilaian Akhir Semester Genap" required>
											</div>
											<div class="col-md-4">
												<input type="text" class="form-control" name="id_th" value="<?= $th_kg ?>" placeholder="<?= th_ajrn() ?>" required>
											</div>
										</div>
									</div>
									<div class="form-group">
										<button type="submit" class="btn btn-primary float-right">Simpan</button>
									</div>
									</form>
								</div>
							</div>
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><i class="fa fa-file-alt"></i> Keterangan</div>
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<p><b>Kode Login</b> dan password adalah kode yang digenerate oleh sistem pada saat upload 
									   <a target="_blank" href="<?= base_url('daftar_peserta/cbtadmin')?>"><u>Daftar Peserta CBTAdmin</u></a>.
									</p>
									<p>Kode Login ini diberikan kepada proktor ruang sebagai username untuk masuk ke aplikasi CBTAdmin.</p>
								</div>
							</div>
						</div>
					</div>