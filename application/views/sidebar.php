
		<!-- Sidebar -->
		<div class="sidebar sidebar-style-2">			
			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					<div class="user">
						<div class="avatar-sm float-left mr-2">
												<?php if(empty($this->session->userdata('foto'))):?>
													<img src="<?php echo base_url();?>/assets/image/profil3.png" alt="image profile" class="avatar-img rounded-circle">
												<?php else:?>
													<img src="<?php echo base_url();?>/assets/image/<?php echo $this->session->userdata('foto');?>" alt="image profile" class="avatar-img rounded-circle">
												<?php endif;?>
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
								<span>
									<?php echo $this->session->userdata('nama_lengkap');?>
									<span class="user-level"><?php echo $this->session->userdata('level');?></span>
									<!--<span class="user-level"><?php echo $this->session->userdata('level');?></span>-->
								</span>
							</a>
							<div class="clearfix"></div>

						
						</div>
					</div>

					<ul class="nav nav-primary">

						<li class="nav-item <?php if($sidebar=="dashboard"): ?>active<?php endif;?>">
							<a href="<?php echo base_url();?>dashboard">
								<i class="fas fa-home"></i>
								<p>Dashboard</p>
							</a>
						</li>

						

						
						<?php if($this->session->userdata('level')=="Personel"):?>
					<li class="nav-item <?php if($sidebar=="insiden"): ?>active<?php endif;?>">
					    <a href="<?php echo base_url();?>insiden">
					        <i class="fas fa-exclamation-triangle"></i>
					        <p>Insiden</p>
					    </a>
					</li>

					<li class="nav-item <?php if($sidebar=="log_book"): ?>active<?php endif;?>">
					    <a href="<?php echo base_url();?>log_book">
					        <i class="fas fa-book"></i>
					        <p>Log Book</p>
					    </a>
					</li>

					<li class="nav-item <?php if($sidebar=="jadwal_dinas"): ?>active<?php endif;?>">
					    <a href="<?php echo base_url();?>jadwal_dinas">
					        <i class="fas fa-calendar-alt"></i>
					        <p>Jadwal Dinas</p>
					    </a>
					</li>

					<li class="nav-item <?php if($sidebar=="pelatihan_personel"): ?>active<?php endif;?>">
					    <a href="<?php echo base_url();?>pelatihan_personel">
					        <i class="fas fa-chalkboard-teacher"></i>
					        <p>Pelatihan Personel</p>
					    </a>
					</li>

					<li class="nav-item <?php if($sidebar=="penilaian_personel"): ?>active<?php endif;?>">
					    <a href="<?php echo base_url();?>penilaian_personel">
					        <i class="fas fa-star"></i>
					        <p>Penilaian Personel</p>
					    </a>
					</li>

					<li class="nav-item <?php if($sidebar=="pengajuan_cuti"): ?>active<?php endif;?>">
					    <a href="<?php echo base_url();?>pengajuan_cuti">
					        <i class="fas fa-plane-departure"></i>
					        <p>Pengajuan Cuti</p>
					    </a>
					</li>

						<?php endif;?>
					<?php if($this->session->userdata('level')!="Personel"):?>

						


						<li class="nav-item 
						<?php if($sidebar=="pengguna"): ?>active<?php endif;?>
						<?php if($sidebar=="jabatan"): ?>active<?php endif;?>
						<?php if($sidebar=="jenis_insiden"): ?>active<?php endif;?>
						<?php if($sidebar=="personel"): ?>active<?php endif;?>
						<?php if($sidebar=="grup"): ?>active<?php endif;?>
						">
							<a data-toggle="collapse" href="#charts3">
								<i class="fas fa-server"></i>
								<p>Data Master</p>
								<span class="caret"></span>
							</a>
							<div class="collapse 
						<?php if($sidebar=="pengguna"): ?>show<?php endif;?>
						<?php if($sidebar=="jabatan"): ?>show<?php endif;?>
						<?php if($sidebar=="jenis_insiden"): ?>show<?php endif;?>
						<?php if($sidebar=="personel"): ?>show<?php endif;?>
						<?php if($sidebar=="grup"): ?>show<?php endif;?>
							" id="charts3">
								<ul class="nav nav-collapse">
									
								<?php if($this->session->userdata('level')!="Supervisor"):?>
									<li class="<?php if($sidebar=="pengguna"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>pengguna">
											<span class="sub-item">Pengguna</span>
										</a>
									</li>
								<?php endif;?>
									
									<li class="<?php if($sidebar=="personel"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>personel">
											<span class="sub-item">Personel</span>
										</a>
									</li>
									
									<li class="<?php if($sidebar=="grup"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>grup">
											<span class="sub-item">Grup</span>
										</a>
									</li>
									<li class="<?php if($sidebar=="jabatan"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>jabatan">
											<span class="sub-item">Jabatan</span>
										</a>
									</li>
									<li class="<?php if($sidebar=="jenis_insiden"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>jenis_insiden">
											<span class="sub-item">Jenis Insiden</span>
										</a>
									</li>
								</ul>
							</div>
						</li>

						<li class="nav-item 
						<?php if($sidebar=="insiden"): ?>active<?php endif;?>
						<?php if($sidebar=="jadwal_dinas"): ?>active<?php endif;?>
						<?php if($sidebar=="log_book"): ?>active<?php endif;?>
						<?php if($sidebar=="pelatihan_personel"): ?>active<?php endif;?>
						<?php if($sidebar=="pengajuan_cuti"): ?>active<?php endif;?>
						<?php if($sidebar=="penilaian_personel"): ?>active<?php endif;?>
						">
							<a data-toggle="collapse" href="#charts55">
								<i class="fas fa-database"></i>
								<p>Transaksi Data</p>
								<span class="caret"></span>
							</a>
							<div class="collapse 
						<?php if($sidebar=="insiden"): ?>show<?php endif;?>
						<?php if($sidebar=="jadwal_dinas"): ?>show<?php endif;?>
						<?php if($sidebar=="log_book"): ?>show<?php endif;?>
						<?php if($sidebar=="pelatihan_personel"): ?>show<?php endif;?>
						<?php if($sidebar=="pengajuan_cuti"): ?>show<?php endif;?>
						<?php if($sidebar=="penilaian_personel"): ?>show<?php endif;?>
							" id="charts55">
								<ul class="nav nav-collapse">
									<li class="<?php if($sidebar=="insiden"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>insiden">
											<span class="sub-item">Insiden</span>
										</a>
									</li>

									<li class="<?php if($sidebar=="log_book"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>log_book">
											<span class="sub-item">Log Book</span>
										</a>
									</li>
									<li class="<?php if($sidebar=="jadwal_dinas"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>jadwal_dinas">
											<span class="sub-item">Jadwal Dinas</span>
										</a>
									</li>
									<li class="<?php if($sidebar=="pelatihan_personel"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>pelatihan_personel">
											<span class="sub-item">Pelatihan Personel</span>
										</a>
									</li>
									<li class="<?php if($sidebar=="penilaian_personel"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>penilaian_personel">
											<span class="sub-item">Penilaian Personel</span>
										</a>
									</li>

									<li class="<?php if($sidebar=="pengajuan_cuti"): ?>active<?php endif;?>">
										<a href="<?php echo base_url();?>pengajuan_cuti">
											<span class="sub-item">Pengajuan Cuti</span>
										</a>
									</li>

									
								</ul>
							</div>
						</li>


						

					
					
						<li class="nav-item 
						<?php if($sidebar=="insiden2"): ?>active<?php endif;?>
						<?php if($sidebar=="log_book2"): ?>active<?php endif;?>
						<?php if($sidebar=="jadwal_dinas2"): ?>active<?php endif;?>
						<?php if($sidebar=="pelatihan_personel2"): ?>active<?php endif;?>
						<?php if($sidebar=="penilaian_personel2"): ?>active<?php endif;?>
						<?php if($sidebar=="pengajuan_cuti2"): ?>active<?php endif;?>
						">
							<a data-toggle="collapse" href="#charts123">
								<i class="fas fa-print"></i>
								<p>Laporan</p>
								<span class="caret"></span>
							</a>
							<div class="collapse 
						<?php if($sidebar=="insiden2"): ?>show<?php endif;?>
						<?php if($sidebar=="log_book2"): ?>show<?php endif;?>
						<?php if($sidebar=="jadwal_dinas2"): ?>show<?php endif;?>
						<?php if($sidebar=="pelatihan_personel2"): ?>show<?php endif;?>
						<?php if($sidebar=="penilaian_personel2"): ?>show<?php endif;?>
						<?php if($sidebar=="pengajuan_cuti2"): ?>show<?php endif;?>
							" id="charts123">
								<ul class="nav nav-collapse">

								
								
									<li class="<?php if($sidebar=="insiden2"): ?>active<?php endif;?>">
										<a  href="<?php echo base_url();?>insiden/lihat">
											<span class="sub-item">Laporan Insiden</span>
										</a>
									</li>
								
									<li class="<?php if($sidebar=="log_book2"): ?>active<?php endif;?>">
										<a  href="<?php echo base_url();?>log_book/lihat">
											<span class="sub-item">Laporan Log Book</span>
										</a>
									</li>
								
									<li class="<?php if($sidebar=="jadwal_dinas2"): ?>active<?php endif;?>">
										<a  href="<?php echo base_url();?>jadwal_dinas/lihat">
											<span class="sub-item">Laporan Jadwal Dinas</span>
										</a>
									</li>
								
									<li class="<?php if($sidebar=="pelatihan_personel2"): ?>active<?php endif;?>">
										<a  href="<?php echo base_url();?>pelatihan_personel/lihat">
											<span class="sub-item">Laporan Pelatihan Personel</span>
										</a>
									</li>
								
									<li class="<?php if($sidebar=="penilaian_personel2"): ?>active<?php endif;?>">
										<a  href="<?php echo base_url();?>penilaian_personel/lihat">
											<span class="sub-item">Laporan Penilaian Personel</span>
										</a>
									</li>
								
									<li class="<?php if($sidebar=="pengajuan_cuti2"): ?>active<?php endif;?>">
										<a  href="<?php echo base_url();?>pengajuan_cuti/lihat">
											<span class="sub-item">Laporan Pengajuan Cuti</span>
										</a>
									</li>

				
								
								</ul>
							</div>
						</li>
					<?php endif;?>


					</ul>
				</div>
			</div>
		</div>
		<!-- End Sidebar -->