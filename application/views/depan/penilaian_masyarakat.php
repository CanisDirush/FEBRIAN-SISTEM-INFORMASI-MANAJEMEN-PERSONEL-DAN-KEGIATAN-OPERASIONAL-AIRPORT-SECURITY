
    <section id="section-2" class="container mt-4">
        <h1 class="fw-bold text-dark text-uppercase"> </h1>
        <div class="row mt-4">
              <div class="col-lg-12 mb-12">

                    <!-- Project Card Example -->
<?php $id_masyarakat2=$this->session->userdata("id_masyarakat2");

$num_dt=$this->db->query("SELECT * FROM penilaian_masyarakat,masyarakat WHERE penilaian_masyarakat.id_masyarakat=masyarakat.id_masyarakat AND penilaian_masyarakat.id_masyarakat='$id_masyarakat2'")->num_rows();
if ($num_dt>=1):
?>


   <div class="bg-white shadow p-4 rounded-3 w-100 mx-auto" style="max-width: 100%;">
        <h2 class="text-center mb-4">Data Penilaian</h2>
     <table id="basic-datatables" class="display table table-striped table-hover table-responsive" >
                      <thead style="background-color: #cfcbca;">
                          <tr>
        <th style="flex: 0 0 auto; min-width: 2em;">No.</th>
               <th>Tanggal Penilaian</th>
                <th>Kejelasan Dan Keterbukaan</th>
                <th>Kecepatan Pelayanan</th>
                <th>Kesopanan</th>
                <th>Kualitas Layanan</th>
                <th>Kemudahan Prosedur</th>
                <th>Kenyamanan Fasilitas</th>
                <th>Waktu Tunggu</th>
                
                          </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach ($this->db->query("SELECT * FROM penilaian_masyarakat,masyarakat WHERE penilaian_masyarakat.id_masyarakat=masyarakat.id_masyarakat AND penilaian_masyarakat.id_masyarakat='$id_masyarakat2'")->result_array() as $i) :
                                            
                                              ?>
                         <tr>
                                              
        <td style="flex: 0 0 auto; min-width: 2em;"><?php echo $no++;?></td>
        <td><?php echo tgl_indo($i["tanggal_penilaian"]);?></td>
        <td><?php echo $i["kejelasan_dan_keterbukaan"];?></td>
        <td><?php echo $i["kecepatan_pelayanan"];?></td>
        <td><?php echo $i["kesopanan"];?></td>
        <td><?php echo $i["kualitas_layanan"];?></td>
        <td><?php echo $i["kemudahan_prosedur"];?></td>
        <td><?php echo $i["kenyamanan_fasilitas"];?></td>
        <td><?php echo $i["waktu_tunggu"];?></td>
        
                                             
                                                
                                              </tr>
                        <?php endforeach;?>
                      </tbody>
                    </table>
                </div>
                </div>
<?php else:?>


            <div class="container my-5">
    <div class="bg-white shadow p-4 rounded-3 w-100 mx-auto" style="max-width: 800px;">
        <h2 class="text-center mb-4">Form Penilaian</h2>
          <form  action="<?php echo base_url()."home/penilaian_masyarakat2"?>" method="post" method="post" enctype="multipart/form-data">

        

            <input type="hidden" class="form-control" name="id_masyarakat" value="<?php echo $this->session->userdata("id_masyarakat2");?>" >


                <div class="form-group m-t-20">
                                    <label>Tanggal Penilaian <span style="color: red;">*</span></label>
                                    <input type="date" value="<?php echo date('Y-m-d');?>" readonly class="form-control" name="tanggal_penilaian" required  placeholder="Tanggal Penilaian" >
                                </div>

                                                                <div class="form-group m-t-20">
                                    <label>Kejelasan Dan Keterbukaan <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kejelasan_dan_keterbukaan" required>
                                      <option value="">--pilih kejelasan dan keterbukaan--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          <option>Buruk</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Kecepatan Pelayanan <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kecepatan_pelayanan" required>
                                      <option value="">--pilih kecepatan pelayanan--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          <option>Buruk</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Kesopanan <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kesopanan" required>
                                      <option value="">--pilih kesopanan--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          <option>Buruk</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Kualitas Layanan <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kualitas_layanan" required>
                                      <option value="">--pilih kualitas layanan--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          <option>Buruk</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Kemudahan Prosedur <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kemudahan_prosedur" required>
                                      <option value="">--pilih kemudahan prosedur--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          <option>Buruk</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Kenyamanan Fasilitas <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kenyamanan_fasilitas" required>
                                      <option value="">--pilih kenyamanan fasilitas--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          <option>Buruk</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Waktu Tunggu <span style="color: red;">*</span></label>
                                    <select class="form-control" name="waktu_tunggu" required>
                                      <option value="">--pilih waktu tunggu--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          <option>Buruk</option>
          
                                    </select>
                                </div>
                                                                
          

            <button type="submit" class="btn btn-primary w-100">ISI PENILAIAN</button>
        </form>
    </div>
</div>
<?php endif;?>
                    
 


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
  text: "Berhasil mengisi data penilaian",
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