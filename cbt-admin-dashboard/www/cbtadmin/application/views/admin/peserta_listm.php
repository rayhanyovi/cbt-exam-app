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
								<a href="#">Daftar Peserta</a>
							</li>
							<?php if(cek_admin()){?><li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="#">Data Moodle</a>
							</li>
						<?php } ?></ul>
					</div>

					<?= u_alert(); ?>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title"><?= $title ?></div>
										<div class="card-tools">
											<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
												<span class="btn-label">
													<i class="fa fa-cog"></i>
												</span>
												Option
											</a>
											<div class="dropdown-menu">
												<div class="arrow"></div>
												<a class="dropdown-item" href="#" onclick="window.open('/admin/tool/uploaduser/index.php')"><i class="fa fa-user-plus"></i>&nbsp; Upload Users</a>
												<a class="dropdown-item" href="#" onclick="window.open('/admin/user.php')"><i class="fa fa-cog"></i>&nbsp; Manage Users</a>
											</div>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table id="sampleTable" class="display table table-striped table-hover" >
											<thead>
											  <tr align="center">
												<th class="text-center" width="25">No</th>
												<th class="text-center">Username</th>
												<th class="text-center">Nama Peserta</th>
												<th class="text-center">Rombel</th>
												<?php if(cek_admin()){ ?><th class="text-center">Ruang</th>
												<?php } ?><th class="text-center">Kel. Sesi</th>
												<th class="text-center">Akses</th>
											  </tr>
											</thead>
											<tbody>
											<?php $no = 1; foreach ($isi->result() as $row) { ?>
											  <tr align="center">
												<td><?= $no;?></td>
												<td><?= $row->username;?></td>
												<td align="left"><?= $row->firstname;?></td>
												<td><?= $row->lastname;?></td>
												<?php if(cek_admin()){ ?><td><?= $row->address;?></td>
												<?php } ?><td><?= $row->idnumber;?></td>
												<td><?php if($row->suspended){ ?><button class="btn btn-danger btn-sm unblockpes" id="<?= $row->id ?>"><i class="fa fa-lock"></i></button>
												<?php } else { ?><button class="btn btn-success btn-sm blockpes" id="<?= $row->id ?>"><i class="fa fa-unlock"></i></button>
												<?php } ?></td>
											  </tr>
											<?php $no++; } ?></tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>