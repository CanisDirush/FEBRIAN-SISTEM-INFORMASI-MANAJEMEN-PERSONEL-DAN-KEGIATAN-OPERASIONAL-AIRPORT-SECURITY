


 
   

    <div class="main-panel">
      <div class="content">
        <div class="panel-header bg-primary-gradient">
          <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
              <div>
                <h2 class="text-white pb-2 fw-bold">Penilaian Personel</h2>
              </div>
            </div>
          </div>
        </div>
        <div class="page-inner mt--5">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h4 class="card-title"></h4>
                  <?php if($this->session->userdata('level')!="Personel"):?>
                   <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modaltambah"><i class="fa fa-plus"></i> TAMBAH PENILAIAN PERSONEL</button>
                       <?php endif;?>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover table-responsive" >
                      <thead style="background-color: #cfcbca;">
                          <tr>
        <th style="flex: 0 0 auto; min-width: 2em;">No.</th>
        <th>Nama Personel</th>
				<th>Tahun</th>
				<th>Tanggal Penilaian</th>
				<th>Disiplin</th>
				<th>Kepatuhan Sop</th>
				<th>Kinerja</th>
				<th>Kerapian</th>
				<th>Etika</th>
				<th>Keterangan</th>
				<?php if($this->session->userdata('level')!="Personel"):?>
                                                        <th style="text-align: center;">Action</th>
                                                            <?php endif;?>
                          </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach ($data_penilaian_personel->result_array() as $i) :
                                            $id_penilaian_personel=$i["id_penilaian_personel"];
                                              ?>
                         <tr>
                                              
        <td style="flex: 0 0 auto; min-width: 2em;"><?php echo $no++;?></td>
        <td><?php echo $i["nama_personel"];?></td>
        <td><?php echo $i["tahun"];?></td>
        <td><?php echo tgl_indo($i["tanggal_penilaian"]);?></td>
        <td><?php echo $i["disiplin"];?></td>
        <td><?php echo $i["kepatuhan_sop"];?></td>
        <td><?php echo $i["kinerja"];?></td>
        <td><?php echo $i["kerapian"];?></td>
        <td><?php echo $i["etika"];?></td>
        <td><?php echo $i["keterangan"];?></td>
        
                                             <?php if($this->session->userdata('level')!="Personel"):?>
                                                <td style="text-align: right;">
                                                  <div class="btn-group" role="group" aria-label="Basic example">

                                                

                                                <button style="margin: 2px;" type="button"  class="btn btn-info mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalUpdate<?php echo $id_penilaian_personel;?>"><i class="fa fa-edit"></i> EDIT</button>

                                                <button style="margin: 2px;" type="button"  class="btn btn-danger mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalHapus<?php echo $id_penilaian_personel;?>"><i class="fa fa-trash"></i> DELETE</button>
                                                  
                                                  </div>
                                                </td>
                                                    <?php endif;?>
                                              </tr>
                        <?php endforeach;?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        
          
          
        </div>
      </div>

<!--Tambah Data-->
       <form  action="<?php echo base_url()."penilaian_personel/simpan_penilaian_personel"?>" method="post" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="modaltambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-success white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>TAMBAH PENILAIAN PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                        

                                 <div class="form-group m-t-20">
                                    <label>Personel <span style="color: red;">*</span></label>
                                    <select class="form-control" name="id_personel">
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan")->result_array() as $key):?>
                                          <option value="<?php echo $key['id_personel'];?>"><?php echo $key['nama_personel'];?></option>
                                      <?php endforeach;?> 
                                    </select>
                                </div>

																<div class="form-group m-t-20">
    <label>Tahun <span style="color: red;">*</span></label>
    <select name="tahun" class="form-control" required>
        <option value="">-- Pilih Tahun --</option>
        <?php
        $tahun_sekarang = date('Y');
        for ($t = $tahun_sekarang; $t >= $tahun_sekarang - 5; $t--) {
            echo '<option value="'.$t.'">'.$t.'</option>';
        }
        ?>
    </select>
</div>


											<div class="form-group m-t-20">
                                    <label>Tanggal Penilaian <span style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="tanggal_penilaian" required  placeholder="Tanggal Penilaian" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Disiplin <span style="color: red;">*</span></label>
                                    <select class="form-control" name="disiplin" required>
                                      <option value="">--pilih disiplin--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Kepatuhan Sop <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kepatuhan_sop" required>
                                      <option value="">--pilih kepatuhan sop--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Kinerja <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kinerja" required>
                                      <option value="">--pilih kinerja--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Kerapian <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kerapian" required>
                                      <option value="">--pilih kerapian--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Etika <span style="color: red;">*</span></label>
                                    <select class="form-control" name="etika" required>
                                      <option value="">--pilih etika--</option>
                                      <option>Sangat Baik</option>
          <option>Baik</option>
          <option>Cukup</option>
          <option>Kurang</option>
          
                                    </select>
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Keterangan </label>
                                    <textarea class="form-control" name="keterangan" ></textarea>
                                </div>

																
                              
                  

                 </div>
                <div class="modal-footer">
                                  <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal" aria-label="Close">TUTUP</button>
                                  <button type="submit" class="btn btn-info">SIMPAN</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
   </form>






<!--Update Data-->
  <?php foreach ($data_penilaian_personel->result_array() as $i) :
                                            $id_penilaian_personel=$i["id_penilaian_personel"];
                                          ?>
       <form  action="<?php echo base_url()."penilaian_personel/update_penilaian_personel"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalUpdate<?php echo $id_penilaian_personel;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-info white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>UPDATE PENILAIAN PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                        <input type="hidden" name="id_penilaian_personel" value="<?php echo $id_penilaian_personel;?>">

                                <div class="form-group m-t-20">
                                    <label>Personel <span style="color: red;">*</span></label>
                                    <select class="form-control" name="id_personel">
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan")->result_array() as $key):?>
                                          <option <?= ($i['id_personel']==$key['id_personel'])?'selected':'';?> value="<?php echo $key['id_personel'];?>"><?php echo $key['nama_personel'];?></option>
                                      <?php endforeach;?> 
                                    </select>
                                </div>

																<div class="form-group m-t-20">
    <label>Tahun <span style="color: red;">*</span></label>
    <select name="tahun" class="form-control" required>
        <option value="">-- Pilih Tahun --</option>
        <?php
        $tahun_sekarang = date('Y');
        for ($t = $tahun_sekarang; $t >= $tahun_sekarang - 5; $t--) {
            $selected = ($i["tahun"] == $t) ? 'selected' : '';
            echo '<option value="'.$t.'" '.$selected.'>'.$t.'</option>';
        }
        ?>
    </select>
</div>


											<div class="form-group m-t-20">
                                    <label>Tanggal Penilaian <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["tanggal_penilaian"];?>" type="date" class="form-control" name="tanggal_penilaian" required  placeholder="Tanggal Penilaian" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Disiplin <span style="color: red;">*</span></label>
                                    <select class="form-control" name="disiplin" required>
                                      <option value="">--pilih disiplin--</option>
                                      <option <?= ($i["disiplin"]=="Sangat Baik")?"selected":"";?> >Sangat Baik</option>
          <option <?= ($i["disiplin"]=="Baik")?"selected":"";?> >Baik</option>
          <option <?= ($i["disiplin"]=="Cukup")?"selected":"";?> >Cukup</option>
          <option <?= ($i["disiplin"]=="Kurang")?"selected":"";?> >Kurang</option>
          
                                    </select>
                                </div>
                                <div class="form-group m-t-20">
                                    <label>Kepatuhan Sop <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kepatuhan_sop" required>
                                      <option value="">--pilih kepatuhan sop--</option>
                                      <option <?= ($i["kepatuhan_sop"]=="Sangat Baik")?"selected":"";?> >Sangat Baik</option>
          <option <?= ($i["kepatuhan_sop"]=="Baik")?"selected":"";?> >Baik</option>
          <option <?= ($i["kepatuhan_sop"]=="Cukup")?"selected":"";?> >Cukup</option>
          <option <?= ($i["kepatuhan_sop"]=="Kurang")?"selected":"";?> >Kurang</option>
          
                                    </select>
                                </div>
                                <div class="form-group m-t-20">
                                    <label>Kinerja <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kinerja" required>
                                      <option value="">--pilih kinerja--</option>
                                      <option <?= ($i["kinerja"]=="Sangat Baik")?"selected":"";?> >Sangat Baik</option>
          <option <?= ($i["kinerja"]=="Baik")?"selected":"";?> >Baik</option>
          <option <?= ($i["kinerja"]=="Cukup")?"selected":"";?> >Cukup</option>
          <option <?= ($i["kinerja"]=="Kurang")?"selected":"";?> >Kurang</option>
          
                                    </select>
                                </div>
                                <div class="form-group m-t-20">
                                    <label>Kerapian <span style="color: red;">*</span></label>
                                    <select class="form-control" name="kerapian" required>
                                      <option value="">--pilih kerapian--</option>
                                      <option <?= ($i["kerapian"]=="Sangat Baik")?"selected":"";?> >Sangat Baik</option>
          <option <?= ($i["kerapian"]=="Baik")?"selected":"";?> >Baik</option>
          <option <?= ($i["kerapian"]=="Cukup")?"selected":"";?> >Cukup</option>
          <option <?= ($i["kerapian"]=="Kurang")?"selected":"";?> >Kurang</option>
          
                                    </select>
                                </div>
                                <div class="form-group m-t-20">
                                    <label>Etika <span style="color: red;">*</span></label>
                                    <select class="form-control" name="etika" required>
                                      <option value="">--pilih etika--</option>
                                      <option <?= ($i["etika"]=="Sangat Baik")?"selected":"";?> >Sangat Baik</option>
          <option <?= ($i["etika"]=="Baik")?"selected":"";?> >Baik</option>
          <option <?= ($i["etika"]=="Cukup")?"selected":"";?> >Cukup</option>
          <option <?= ($i["etika"]=="Kurang")?"selected":"";?> >Kurang</option>
          
                                    </select>
                                </div>
                                <div class="form-group m-t-20">
                                    <label>Keterangan </label>
                                    <textarea class="form-control" name="keterangan" ><?php echo $i["keterangan"];?></textarea>
                                </div>

																

                            
                  

                 </div>
                <div class="modal-footer">
                                  <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal" aria-label="Close">TUTUP</button>
                                  <button type="submit" class="btn btn-success">UPDATE</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
   </form>
 <?php endforeach;?>



   <?php foreach ($data_penilaian_personel->result_array() as $i) :
                                            $id_penilaian_personel=$i["id_penilaian_personel"];
                                          ?>
       <form  action="<?php echo base_url()."penilaian_personel/hapus_penilaian_personel"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalHapus<?php echo $id_penilaian_personel;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                          <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-danger white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>HAPUS PENILAIAN PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                       <input type="hidden" name="kode" value="<?php echo $id_penilaian_personel;?>">
                         <span>Apakah Anda yakin ingin menghapus data ini?</span>
                  

                 </div>
                <div class="modal-footer">
                                  <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal" aria-label="Close">TUTUP</button>
                                  <button type="submit" class="btn btn-danger">HAPUS</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
   </form>
 <?php endforeach;?>



  



<script type="text/javascript">
  $().DataTable();
</script>


<script src="<?php echo base_url();?>assets/alert/sweetalert2@9"></script>
<?php if($this->session->flashdata("berhasil_simpan") == TRUE): ?>
 <script type="text/javascript">
   Swal.fire({
  icon: "success",
  text: "Penilaian Personel Berhasil di SIMPAN",
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_edit") == TRUE): ?>
 <script type="text/javascript">
    Swal.fire({
  icon: "success",
  text: "Penilaian Personel Berhasil di EDIT"
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_hapus") == TRUE): ?>
 <script type="text/javascript">
     Swal.fire({
  icon: "success",
  text: "Penilaian Personel Berhasil di HAPUS"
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






			