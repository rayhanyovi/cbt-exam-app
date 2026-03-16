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
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<div class="row align-items-center">
										<div class="col-md-2">
											<div class="form-group">
												<label class="form-control-label">Waktu Sistem</label>
											</div>
										</div>
										<div class="col-md-1">
											<div class="form-group">
												<label class="form-control-label"><span id="timer" style="font-size:25px;"></span></label>
											</div>
										</div>
									</div>
									<div class="row align-items-center">
										<div class="col-md-2">
											<div class="form-group">
												<label class="form-control-label">Kode Unlock</label>
											</div>
										</div>
										<div class="col-md-2">
											<div class="form-group">
												<label class="form-control-label"><span id="kdunlock" style="font-size:35px;"><?= $_vkey ?></span></label>
											</div>
										</div>
									</div>
								</div>
								<?php if(cek_admin()){ ?><div class="card-footer">
									<tt>System timezone : <?= $_zone ?></tt>
								</div>
								<?php } ?>
							</div>
						</div>
					</div>
