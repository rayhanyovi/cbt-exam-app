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
						<div class="btn-group btn-group-page-header ml-auto">
							<button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modal_pass">Ubah Password &nbsp;<i class="fa fa-cog"></i></button>
							&nbsp;
							<button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modal_coffee">Coffee &nbsp;<i class="fa fa-coffee"></i></button>
						</div>
					</div>

					<?= u_alert() ?>
					<div class="row">
						<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><i class="fa fa-cog"></i> Lock Login</div>
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<form role="form" method="post" action="<?= base_url($aksi1)?>">
									<div class="form-group">
										Mengunci login peserta (membutuhkan reset proktor untuk dapat login kembali).
									</div>
									<div class="form-group">
										<button type="submit" class="btn btn-<?= $login ? 'danger' : 'info' ?> btn-sm" name="llogin" value="<?= $login ? 0 : 1 ?>">Lock login : O<?= $login ? 'FF' : 'N'?></button>
									</div>
									</form>
								</div>
							</div>
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><i class="fa fa-cog"></i> Anti Submit / Anti Newtab</div>
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<div class="form-group">
										Anti Submit : Menonaktifkan tombol submit sebelum waktu ujian selesai.<br/>
										Anti Newtab : Peserta akan terlogout jika membuka tab / aplikasi lain.
									</div>
									<div class="form-group">
										<button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal_osubmit"> Anti Submit / Newtab</button>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><i class="fa fa-cog"></i> Resume Timer</div>
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<form role="form" method="post" action="<?= base_url($aksi2)?>">
									<div class="form-group">
										Mengaktifkan resume timer (waktu dapat dilanjutkan jika terjadi mati listrik, error, dsb).</div>
									<div class="form-group">
										<button type="submit" class="btn btn-<?= $timer ? 'danger' : 'info' ?> btn-sm" name="rstimer" value="<?= $timer ? 0 : 1 ?>"> Resume : O<?= $timer ? 'FF' : 'N'?></button>
									</div>
									</form>
								</div>
							</div>
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><i class="fa fa-cog"></i> Purge Caches</div>
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<div class="form-group">
										Tools untuk menjalankan purge caches / menghapus direktori cache pada server moodle.
									</div>
									<div class="form-group">
										<button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal_cache">Purge Server Caches</button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal fade custom-modal" id="modal_osubmit" tabindex="-1" role="dialog">
					  <div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h3 class="modal-title">Anti Submit / Anti Newtab</h3>
								<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
							</div>
							<div class="modal-body">
								<form id="atab" role="form" method="post" action="<?= base_url($aksi8)?>"></form>
								<div class="form-group row col-md-12">
									<div class="col-md-3">
										<button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modal_submit">Anti Submit</button>
									</div>
									<div class="col-md-9">
										<label>Pengaturan timer peserta diizinkan klik submit<br/>
										Status : <?= $tsbmt ?> menit (sebelum waktu ujian selesai).</label>
									</div>
								</div>
								<div class="form-group row col-md-12">
									<div class="col-md-3">
										<button form="atab" class="btn btn-<?= $atab ? 'danger' : 'success' ?> btn-sm" name="anwtab" type="submit"  value="<?= $atab ? 0 : 1 ?>">Anti Newtab</button>
									</div>
									<div class="col-md-9">
										<label>Pengaturan izin peserta membuka tab / aplikasi lain<br/>
										Status : <b>O<?= $atab ? 'FF' : 'N'?></b> (<?= $atab ? '' : 'tidak '?>diizinkan membuka tab/aplikasi lain)</label>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
							</div>
						</div>
					  </div>
					</div>
					<div class="modal fade custom-modal" id="modal_submit" tabindex="-1" role="dialog">
					  <div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h3 class="modal-title">Setting Timer Anti Submit</h3>
								<button type="button" class="close" data-dismiss="modal">
								  <span aria-hidden="true">&times;</span>
								</button>
							</div>
							<form id="timer" method="post" action="<?= base_url($aksi4);?>"></form>
							<div class="modal-body">
								<div class="form-group row">
									<div class="col-md-5">
										<label class="text-muted">Peserta bisa submit ujian :</label>
									</div>
									<div class="col-md-2">
										<input form="timer" class="form-control form-control-sm" name="tsubmit" value="<?= $tsbmt?>" required>
									</div>
									<div class="col-md-5">
										<label class="text-muted">menit sebelum waktu ujian selesai.</label>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<p class="text-muted">Contoh : Jika  durasi ujian adalah <b>120 menit</b> dan anti submit diisi <b>10 menit</b>, maka peserta bisa submit ujian <b>setelah mengerjakan 110 menit</b> (yaitu 120 - 10 menit).</p>
										<p style="color:#ff0000"><em>Catatan : Untuk menonaktifkan fitur anti submit ini, silahkan diisikan <b>1000</b>.</em></p>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
								<button form="timer" type="submit" class="btn btn-success">Simpan</button>
							</div>
							</form>
						</div>
					  </div>
					</div>
					<div class="modal fade custom-modal" id="modal_cache" tabindex="-1" role="dialog">
					  <div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h3 class="modal-title">Purge Caches</h3>
								<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
							</div>
							<div class="modal-body">
								<form id="pur_ch" action="<?= base_url($aksi3)?>" method="post"></form>
								<form id="del_ch" action="<?= base_url($aksi7)?>" method="post"></form>
								<div class="form-group row col-md-12">
									<div class="col-md-3">
										<button form="pur_ch" class="btn btn-sm btn-success">Purge Caches</button>
									</div>
									<div class="col-md-9">
										<label>Menjalankan purge caches moodle</label>
									</div>
								</div>
								<div class="form-group row col-md-12">
									<div class="col-md-3">
										<button form="del_ch" class="btn btn-sm btn-primary">Delete Caches</button>
									</div>
									<div class="col-md-9">
										<label>Hapus directory cache pada server moodle</label>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
							</div>
						</div>
					  </div>
					</div>
					<div class="modal fade custom-modal" id="modal_coffee" tabindex="-1" role="dialog">
					  <div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h3 class="modal-title">Coffee</h3>
								<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
							</div>
							<form role="form" method="post" action="<?= base_url($aksi6);?>">
							<div class="modal-body">
								<p>CBTAdmin yang sedang digunakan saat ini adalah versi Standard.</p>
								<p>Silahkan menghubungi admin aiocbt apabila ingin menggunakan CBTAdmin versi Extended.</P>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
							</div>
							</form>
						</div>
					  </div>
					</div>
					<div class="modal fade custom-modal" id="modal_pass" tabindex="-1" role="dialog">
					  <div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h3 class="modal-title">Ubah Password Administrator</h3>
								<button type="button" class="close" data-dismiss="modal">
								  <span aria-hidden="true">&times;</span>
								</button>
							</div>
							<form role="form" method="post" action="<?= base_url($aksi5);?>">
							<div class="modal-body">
								<input type="password" class="form-control" name="pad" placeholder="Password baru" required><br/>
								<span class="text-muted"><em>*) Sebelum klik tombol <b>Simpan</b>, pastikan password sudah dicatat untuk menghindari kejadian lupa password!</em></span>
							</div>
							<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Simpan</button>
							</div>
							</form>
						</div>
					  </div>
					</div>