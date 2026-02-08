
    <section id="section-2" class="container mt-4">
        <h1 class="fw-bold text-dark text-uppercase"> </h1>
        <div class="row mt-4">
              <div class="col-lg-12 mb-12">

                    <!-- Project Card Example -->
            <div class="container my-5">
    <div class="bg-white shadow p-4 rounded-3 w-100 mx-auto" style="max-width: 800px;">
        <h2 class="text-center mb-4">Form Pendaftaran Masyarakat</h2>
          <form  action="<?php echo base_url()."home/daftar2"?>" method="post" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukkan NIK">
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Lengkap">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Kota Lahir">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir">
                </div>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap"></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="id_kecamatan" class="form-label">Kecamatan</label>
                   <select class="form-control" name="id_kecamatan" required>
                                      <option value="">Pilih</option>
                                      <?php foreach ($this->db->query("SELECT * FROM kecamatan")->result_array() as $key):?>
                                          <option value="<?php echo $key['id_kecamatan'];?>"><?php echo $key['nama_kecamatan'];?></option>
                                      <?php endforeach;?>
                                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                        <option value="">Pilih</option>
                        <option value="Laki-Laki">Laki-Laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="pekerjaan" class="form-label">Pekerjaan</label>
                <input type="text" class="form-control" id="pekerjaan" name="pekerjaan" placeholder="Masukkan Pekerjaan">
            </div>

            <div class="mb-3">
                <label for="pekerjaan" class="form-label">Pendapatan</label>
                <select class="form-control" name="pendapatan" required>
                                      <option value="">--pilih pendapatan--</option>
                                      <option value="<1000000">< Rp1.000.000</option>
                                      <option value="1000000-3000000">Rp1.000.000 - Rp3.000.000</option>
                                      <option value="3000000-5000000">Rp3.000.000 - Rp5.000.000</option>
                                      <option value=">5000000">> Rp5.000.000</option>
                                    </select>
            </div>

            <div class="mb-3">
                <label for="pekerjaan" class="form-label">Status Rumah</label>
                <select class="form-control" name="status_rumah" required>
                                      <option value="">--pilih status rumah--</option>
                                     <option >Milik Sendiri</option>
                                      <option >Kontrak / Sewa</option>
                                      <option >Menumpang</option>
                                    </select>
            </div>

            <div class="mb-3">
                <label for="pekerjaan" class="form-label">Jumlah Tanggungan</label>
               <select class="form-control" name="jumlah_tanggungan" required>
                                      <option value="">--pilih jumlah tanggungan--</option>
                                     <option value="0">0</option>
                                      <option value="1-2">1 - 2</option>
                                      <option value="3-4">3 - 4</option>
                                      <option value=">4">> 4</option>
                                    </select>
            </div>

            <div class="mb-3">
                                    <label>Status Penyakit Kronis <span style="color: red;">*</span></label>
                                    <select name="penyakit_kronis" class="form-control">
                                      <option value="">-- Pilih --</option>
                                      <option value="ya">Ya</option>
                                      <option value="tidak">Tidak</option>
                                    </select>
                                </div>

                               <div class="mb-3">
                                    <label>Memiliki BPJS <span style="color: red;">*</span></label>
                                    <select name="bpjs" class="form-control">
                                      <option value="">-- Pilih --</option>
                                      <option value="ya">Ya</option>
                                      <option value="tidak">Tidak</option>
                                    </select>
                                </div>


                               <div class="mb-3">
                                    <label>Pendidikan Terakhir <span style="color: red;">*</span></label>
                                    <select class="form-control" name="pendidikan" required>
                                      <option value="">-- Pilih Pendidikan --</option>
                                      <option value="Tidak Sekolah">Tidak Sekolah</option>
                                      <option value="SD">SD</option>
                                      <option value="SMP">SMP</option>
                                      <option value="SMA">SMA</option>
                                      <option value="Diploma">Diploma</option>
                                      <option value="Sarjana">Sarjana</option>
                                      <option value="Pascasarjana">Pascasarjana</option>
                                    </select>
                                </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="file_ktp" class="form-label">Upload KTP</label>
                    <input type="file" class="form-control" id="file_ktp" name="file_ktp">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="file_kk" class="form-label">Upload KK</label>
                    <input type="file" class="form-control" id="file_kk" name="file_kk">
                </div>
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No HP</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="08XXXXXXXXXX">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input autocomplete="new-password" type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password">
            </div>

            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>
    </div>
</div>

                    
 


                </div>


            <div class="col-12 col-md-4">
            </div>
        </div>
    </section>
    <!-- END SECTINO 2 -->
    <br><br>
    <!-- SECTION 3 -->
   <script src="<?php echo base_url();?>assets/alert/sweetalert2@9"></script>

<script src="<?php echo base_url();?>assets/alert/sweetalert2@9"></script>
<?php if($this->session->flashdata("berhasil_simpan") == TRUE): ?>
 <script type="text/javascript">
   Swal.fire({
  icon: "success",
  text: "Anda berhasil register, silahkan login menggunakan nik dan password yang telah di isi",
})
 </script>
<?php endif; ?>


<?php if($this->session->flashdata("gglll") == TRUE): ?>
 <script type="text/javascript">
     Swal.fire({
  icon: "error",
  text: "NIK sudah digunakan"
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("gagal_up") == TRUE): ?>
 <script type="text/javascript">
     Swal.fire({
  icon: "error",
  text: "Format File Gambar SALAH"
})
 </script>
<?php endif; ?>