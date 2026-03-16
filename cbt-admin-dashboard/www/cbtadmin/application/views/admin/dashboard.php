				<div class="page-inner">
					<div class="page-header">
						<h4 class="page-title"><?= $title; ?></h4>
					</div>
					<div class="row">
						<style>.dash-link, a:link, a:hover{text-decoration: none; color:#888888;}</style>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body ">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-primary bubble-shadow-small">
												<i class="fas fa-users"></i>
											</div>
										</div>
										<div class="col col-stats ml-3 ml-sm-0">
											<div class="numbers">
												<p class="card-category"><a class="dash-link" href="daftar_peserta"><i class="fa fa-angle-double-right"></i> Peserta</a></p>
												<h4 class="card-title"><?= $user; ?></h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php if (cek_admin()) { ?><div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-info bubble-shadow-small">
												<i class="far fa-folder"></i>
											</div>
										</div>
										<div class="col col-stats ml-3 ml-sm-0">
											<div class="numbers">
												<p class="card-category"><a class="dash-link" href="dokumen/nama_ruang"><i class="fa fa-angle-double-right"></i> Ruang</a></p>
												<h4 class="card-title"><?= $room; ?></h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php } ?><div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-success bubble-shadow-small">
												<i class="far fa-chart-bar"></i>
											</div>
										</div>
										<div class="col col-stats ml-3 ml-sm-0">
											<div class="numbers">
												<p class="card-category"><a class="dash-link" href="reset_login"><i class="fa fa-angle-double-right"></i> Aktif</a></p>
												<h4 class="card-title"><?= $actv; ?></h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-secondary bubble-shadow-small">
												<i class="far fa-check-circle"></i>
											</div>
										</div>
										<div class="col col-stats ml-3 ml-sm-0">
											<div class="numbers">
												<p class="card-category"><a class="dash-link" href="status_peserta/inprogress"><i class="fa fa-angle-double-right"></i> Belum Submit</a></p>
												<h4 class="card-title"><?= $prog; ?></h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php if (!cek_admin()) { ?><div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-danger bubble-shadow-small">
												<i class="far fa-times-circle"></i>
											</div>
										</div>
										<div class="col col-stats ml-3 ml-sm-0">
											<div class="numbers">
												<p class="card-category"><a class="dash-link" href="daftar_peserta"><i class="fa fa-angle-double-right"></i> Blocked</a></p>
												<h4 class="card-title"><?= $blok; ?></h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php } ?></div>

					<?php if(cek_admin()) { ?><div class="row">
					<?php if(!id_kegiatan()){ ?>
						<div class="col-sm-12">
							<div class="alert alert-dismissible alert-warning">
								Nama Kegiatan belum diatur (Dokumen -> Nama Ruang -> Tab "Nama Ujian/Kegiatan"). 
								<button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
							</div>
						</div>
						<?php } if($cpus < 4){ ?>
						<div class="col-sm-12">
							<div class="alert alert-dismissible alert-warning">
								Jumlah CPU ( <?= ($cpus > 1 ) ? $cpus . ' Cores' : $cpus . ' Core' ?> ) terdeteksi kurang dari minimal rekomendasi ( 4 Cores ), yang dapat menyebabkan kemungkinan sistem tidak berjalan optimal.
								<button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
							</div>
						</div>
						<?php } if($mems < 4){ ?><div class="col-sm-12">
							<div class="alert alert-dismissible alert-warning">
								Jumlah Memory ( <?= $mems ?> Gb ) terdeteksi kurang dari minimal rekomendasi ( 4 Gb ), yang dapat menyebabkan kemungkinan sistem tidak berjalan optimal.
								<button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
							</div>
						</div>
					<?php } ?></div>
					<?php } ?>

					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><i class="fa fa-desktop"></i> Informasi</div>
									</div>
								</div>
								<div class="card-body">
									<div class="col-md-12">
										<div class="form-group">
											<p><b>Anda login sebagai <?= (cek_admin()) ? 'Administrator Utama' : 'Admin Ruang '.$this->session->userdata['adm_nmr_ruang'];?></b></p>
										</div>
										<div class="form-group row">
											<div class="col-md-2"><b>Status</b></div>
											<div class="col-md-3"><b>: &nbsp;&nbsp;<?= $stat ?></b></div>
											<?php if (cek_admin()) { ?>
											<div class="col-md-1"><b>CPU</b></div>
											<div class="col-md-6"><b>: &nbsp;&nbsp;<?= ($cpus > 1 ) ? $cpus . ' Cores' : $cpus . ' Core' ?> / <?= $cpun ?></b></div>
											<?php } ?>
										</div>
										<div class="form-group row">
											<div class="col-md-2"><b>ID</b></div>
											<div class="col-md-3"><b>: &nbsp;&nbsp;<?= strtoupper(profile()['npsn'])?></b></div>
											<?php if (cek_admin()) { ?>
											<div class="col-md-1"><b>RAM</b></div>
											<div class="col-md-6"><b>: &nbsp;&nbsp;<?= $mems ?> Gb</b></div>
											<?php } ?>
										</div>
										<div class="form-group row">
											<div class="col-md-2"><b>Nama Sekolah</b></div>
											<div class="col-md-3"><b>: &nbsp;&nbsp;<?= strtoupper(profile()['sekolah'])?></b></div>
											<?php if (cek_admin()) { ?>
											<div class="col-md-1"><b>Disk</b></div>
											<div class="col-md-6"><b>: &nbsp;&nbsp;<?= $disk ?></b></div>
											<?php } ?>
										</div>
									</div>

								</div>
								<div class="card-footer small text-muted">
									<span class="float-md-right"><?= id_info() ?> &ndash; <?= id_verr() ?></span>
									Semoga lancar dan sukses!
								</div>
							</div>
						</div>
					</div>
				</div>