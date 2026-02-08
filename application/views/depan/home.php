
    <section id="section-2" class="container mt-4">
        <h1 class="fw-bold text-dark text-uppercase"> </h1>
        <div class="row mt-4">
              <div class="col-lg-12 mb-12">


                 <?php if($this->session->userdata('level')=="masyarakat"):
                    $id_masyrakat=$this->session->userdata('id_masyarakat2');
                    $dt_masyrakat=$this->db->query("SELECT * FROM masyarakat,kecamatan WHERE 
masyarakat.id_kecamatan=kecamatan.id_kecamatan AND id_masyarakat='$id_masyrakat'")->row_array();
                    ?>
                      <div class="card">
                            <div class="card-body">  
                        <center style="font-weight: bold; color:salmon; font-size: 15px;">
                            BIODATA SAYA
                        </center><hr>
                        <div class="card-body p-4">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 30%;">NIK</th>
                    <td><?php echo $dt_masyrakat['nik'];?></td>
                </tr>
                <tr>
                    <th>Nama Lengkap</th>
                    <td><?php echo $dt_masyrakat['nama'];?></td>
                </tr>
                <tr>
                    <th>Tempat Lahir</th>
                    <td><?php echo $dt_masyrakat['tempat_lahir'];?></td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td><?php echo tgl_indo($dt_masyrakat['tanggal_lahir']);?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?php echo $dt_masyrakat['alamat'];?></td>
                </tr>
                <tr>
                    <th>Kecamatan</th>
                    <td><?php echo $dt_masyrakat['nama_kecamatan'];?></td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td><?php echo $dt_masyrakat['jenis_kelamin'];?></td>
                </tr>
                <tr>
                    <th>Pekerjaan</th>
                    <td><?php echo $dt_masyrakat['pekerjaan'];?></td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td><?php echo $dt_masyrakat['no_hp'];?></td>
                </tr>
                <tr>
                    <th>File KTP</th>
                    <td><a target="_blank" style="margin: 2px;" type="button" href="<?php echo base_url();?>assets/image/<?php echo $dt_masyrakat['file_ktp'];?>" class="btn btn-info mdi mdi-pencil btn-sm" > VIEW</a></td>
                </tr>
                <tr>
                    <th>File KK</th>
                    <td><a target="_blank" style="margin: 2px;" type="button" href="<?php echo base_url();?>assets/image/<?php echo $dt_masyrakat['file_kk'];?>" class="btn btn-info mdi mdi-pencil btn-sm" > VIEW</a></td>
                </tr>
            </table>
        </div>
    
                        </div>
                    </div>
                <?php else:?>
                    <!-- Project Card Example -->
                    <div class="card">
                            <div class="card-body">  
                        <center style="font-weight: bold; color:salmon; font-size: 15px;">
                            SEKRETARIAT DAERAH KABUPATEN KAPUAS
                        </center><hr>
                        <img src="<?php echo base_url();?>assets/cropped-Untitled-1-copy-4.png" width="100%" height="500px">
                        </div>
                    </div>
                    <br>
                    <br>
                    
                   
                      <br>
                    <br>
                     <div class="card">
                            <div class="card-body">  
                        <center style="font-weight: bold; color:salmon; font-size: 15px;">
                            MAPS SEKRETARIAT DAERAH KABUPATEN KAPUAS
                        </center><hr>
                    
                       <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.4773499410694!2d114.4159311!3d-2.9649653!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de465f7737ad195%3A0x9f25c408c5f5bc10!2ssekretariat%20daerah%20kab.%20kapuas!5e0!3m2!1sen!2sid!4v1742678328989!5m2!1sen!2sid" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
<?php if($this->session->flashdata('berhasil_simpan') == TRUE): ?>
 <script type="text/javascript">
    Swal.fire({
  icon: 'success',
  text: 'Survey Berhasil di kirim'
})
 </script>
<?php endif; ?>