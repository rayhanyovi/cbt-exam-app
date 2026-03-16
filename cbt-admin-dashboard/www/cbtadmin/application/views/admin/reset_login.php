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
							<form id="resetid" method="post" action="<?= base_url($aksi) ?>"></form>
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><?= $title ?></div>
										<div class="card-tools"><input form="resetid" type="submit" class="btn btn-primary" value="Reset Peserta"></div>
									</div>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table id="loginTable" class="display table table-striped table-hover">
											<thead>
											  <tr align="center">
												<th class="text-center" width="30"><input type="checkbox" id="check-all"></th>
												<th class="text-center">Username</th>
												<th class="text-center">Nama Peserta</th>
												<th class="text-center">Rombel</th>
												<?php if(cek_admin()){ ?><th class="text-center">Ruang</th>
												<?php } ?><th class="text-center">Kel. Sesi</th>
											  </tr>
											</thead>
											<tbody>
											<?php $no = 1; foreach ($isi->result() as $row) { ?>
											  <tr align="center">
												<td><input type="checkbox" form="resetid" name="idne[]" class="select-checkbox" value="<?= $row->sessid ?>"></td>
												<td><?= $row->username;?></td>
												<td align="left"><?= $row->firstname;?></td>
												<td><?= $row->lastname;?></td>
												<?php if(cek_admin()){ ?><td><?= $row->address;?></td>
												<?php } ?><td><?= $row->idnumber;?></td>
											  </tr>
											<?php $no++; } ?></tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>