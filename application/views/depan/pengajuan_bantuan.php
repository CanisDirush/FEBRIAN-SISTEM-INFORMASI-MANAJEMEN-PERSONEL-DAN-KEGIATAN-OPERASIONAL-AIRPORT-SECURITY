
    <section id="section-2" class="container mt-4">
        <h1 class="fw-bold text-dark text-uppercase"> </h1>
        <div class="row mt-4">
              <div class="col-lg-12 mb-12">

                    <!-- Project Card Example -->
<?php $id_masyarakat2=$this->session->userdata("id_masyarakat2");

$num_dt=$this->db->query("SELECT * FROM pengajuan_bantuan,masyarakat,bidang WHERE 
pengajuan_bantuan.id_masyarakat=masyarakat.id_masyarakat AND
pengajuan_bantuan.id_bidang=bidang.id_bidang AND pengajuan_bantuan.id_masyarakat='$id_masyarakat2'")->num_rows();
if ($num_dt>=1):
?>


   <div class="bg-white shadow p-4 rounded-3 w-100 mx-auto" style="max-width: 100%;">
        <h2 class="text-center mb-4">Data Pengajuan Bantuan</h2>
     <table id="basic-datatables" class="display table table-striped table-hover table-responsive" >
                      <thead style="background-color: #cfcbca;">
                          <tr>
        <th style="flex: 0 0 auto; min-width: 2em;">No.</th>
                <th>Bidang</th>
        <th>Judul</th>
                <th>Tanggal Pengajuan</th>
                <th>Uraian Pengajuan</th>
                <th>File Proposal Pengajuan</th>
                <th>Status Pengajuan</th>
                <th>Status Survey</th>
                <th>Catatan Admin</th>
                
                          </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach ($this->db->query("SELECT * FROM pengajuan_bantuan,masyarakat,bidang WHERE 
pengajuan_bantuan.id_masyarakat=masyarakat.id_masyarakat AND
pengajuan_bantuan.id_bidang=bidang.id_bidang AND pengajuan_bantuan.id_masyarakat='$id_masyarakat2'")->result_array() as $i) :
                                            $id_pengajuan_bantuan=$i["id_pengajuan_bantuan"];
                                              ?>
                         <tr>
                                              
        <td style="flex: 0 0 auto; min-width: 2em;"><?php echo $no++;?></td>
        <td><?php echo $i["nama_bidang"];?></td>
        <td><?php echo $i["judul"];?></td>
        <td><?php echo tgl_indo($i["tanggal_pengajuan"]);?></td>
        <td><?php echo $i["uraian_pengajuan"];?></td>
        <?php if(!empty($i["file_proposal_pengajuan"])):?>
            <td>  <a target="_blank" style="margin: 2px;" type="button" href="<?php echo base_url();?>assets/image/<?php echo $i['file_proposal_pengajuan'];?>" class="btn btn-info mdi mdi-pencil btn-sm" > VIEW</a></td>
        <?php else:?>
            <td>  <button style="margin: 2px;" type="button"  class="btn btn-danger mdi mdi-pencil btn-sm" > EMPTY</button></td>
         <?php endif;?>
        <td><?php echo $i["status_pengajuan"];?></td>
        <td><?php echo $i["status_survey"];?></td>
        <td><?php echo $i["catatan_admin"];?></td>
        
                                             
                                                
                                              </tr>
                        <?php endforeach;?>
                      </tbody>
                    </table>
                </div>
                </div>
<?php else:?>


            <div class="container my-5">
    <div class="bg-white shadow p-4 rounded-3 w-100 mx-auto" style="max-width: 800px;">
        <h2 class="text-center mb-4">Form Pengajuan Bantuan</h2>
          <form  action="<?php echo base_url()."home/pengajuan_bantuan2"?>" method="post" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label for="nik" class="form-label">Bidang</label>
                <select class="form-control" name="id_bidang" required>
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM bidang")->result_array() as $key):?>
                                          <option value="<?php echo $key['id_bidang'];?>"><?php echo $key['nama_bidang'];?></option>
                                      <?php endforeach;?>
                                    </select>
            </div>

            <input type="hidden" class="form-control" name="id_masyarakat" value="<?php echo $this->session->userdata("id_masyarakat2");?>" >


            <div class="mb-3">
                <label for="nama" class="form-label">Judul</label>
               <input type="text" class="form-control" name="judul" required  placeholder="Judul" >
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Tanggal Pengajuan</label>
               <input type="date" class="form-control" name="tanggal_pengajuan" required  placeholder="Tanggal Pengajuan" >
            </div>

            <div class="mb-3">
               <label>Uraian Pengajuan </label>
                <textarea class="form-control" name="uraian_pengajuan" required></textarea>
            </div>

            <div class="mb-3">
                    <label>File Proposal Pengajuan </label>
                    <input type="file" class="form-control" name="file_proposal_pengajuan" required >
            </div>
            
                                <input value="Menunggu Konfirmasi" type="hidden" class="form-control" name="status_pengajuan" required  placeholder="Status Pengajuan" >
                                <input value="Menunggu Konfirmasi" type="hidden" class="form-control" name="status_survey" required  placeholder="Status Pengajuan" >
                                                                
          

            <button type="submit" class="btn btn-primary w-100">AJUKAN</button>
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
  text: "Anda berhasil mengajukan, mohon tunggu konfirmasi dari kami",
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