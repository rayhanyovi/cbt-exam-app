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
									<div class="row">
										<div class="col-md-2">
											<div class="form-group">
												<label for="placeholder-input" class="form-control-label">DAFTAR TEST</label>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<select name="cat_id" id="cat_id" class="form-control select2">
													<option value="0">-- Pilih Test --</option>
													<?php $i=1; foreach ($opsi->result() as $opt) { ?><option value="<?= $opt->id;?>"><?= $opt->name;?></option>
													<?php $i++; } ?>
												</select>
											</div>
										</div>
									</div>
									<div id="qz_mapel" class="row" style="visibility:hidden">
										<div class="col-md-2">
											<div class="form-group">
												<label for="placeholder-input" class="form-control-label">PILIH MAPEL</label>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<select name="crs_id" id="crs_id" class="form-control select2"></select>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div id="qz_panel" class="row" style="visibility:hidden">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"> Hasil ujian mata pelajaran <span id="qz_name"></span></div>
										<div class="card-tools"></div>
									</div>
								</div>
								<div class="card-body">
									<div class="form-group">
										<span id="qz_downld"></span>
										<span id="qz_pesan"></span>
									</div>
								</div>
							</div>
						</div>
					</div>