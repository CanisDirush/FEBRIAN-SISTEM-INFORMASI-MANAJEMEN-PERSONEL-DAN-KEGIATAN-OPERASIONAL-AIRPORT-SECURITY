


 
   

    <div class="main-panel">
      <div class="content">
        <div class="panel-header bg-primary-gradient">
          <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
              <div>
                <h2 class="text-white pb-2 fw-bold">Jadwal Dinas</h2>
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
                   <?php if($this->session->userdata('level')!="Superviso"):?>
                   <?php if($this->session->userdata('level')!="Personel"):?>
                   <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modaltambah"><i class="fa fa-plus"></i> TAMBAH JADWAL DINAS</button>
                      <?php endif;?>
                      <?php endif;?>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover " >
                      <thead style="background-color: #cfcbca;">
                          <tr>
        <th style="flex: 0 0 auto; min-width: 2em;">No.</th>
        <th>Nama Personel</th>
				<th>Dari Jam</th>
				<th>Sampai Jam</th>
				<th>Keterangan</th>
         <?php if($this->session->userdata('level')!="Superviso"):?>
				<?php if($this->session->userdata('level')!="Personel"):?>
                                                        <th style="text-align: center;">Action</th>
                                                           <?php endif;?>
                                                           <?php endif;?>
                          </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach ($data_jadwal_dinas->result_array() as $i) :
                                            $id_jadwal_dinas=$i["id_jadwal_dinas"];
                                              ?>
                         <tr>
                                              
        <td style="flex: 0 0 auto; min-width: 2em;"><?php echo $no++;?></td>
        <td><?php echo $i["nama_personel"];?></td>
        <td><?= tgl_indo(date('Y-m-d', strtotime($i["dari_jam"]))) ?>, <?= date('H:i', strtotime($i["dari_jam"])) ?></td>
        <td><?= tgl_indo(date('Y-m-d', strtotime($i["sampai_jam"]))) ?>, <?= date('H:i', strtotime($i["sampai_jam"])) ?></td>
        <td><?php echo $i["keterangan"];?></td>
            
             <?php if($this->session->userdata('level')!="Superviso"):?>
                                             <?php if($this->session->userdata('level')!="Personel"):?>
                                                <td style="text-align: right;">
                                                  <div class="btn-group" role="group" aria-label="Basic example">

                                                

                                                <button style="margin: 2px;" type="button"  class="btn btn-info mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalUpdate<?php echo $id_jadwal_dinas;?>"><i class="fa fa-edit"></i> EDIT</button>

                                                <button style="margin: 2px;" type="button"  class="btn btn-danger mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalHapus<?php echo $id_jadwal_dinas;?>"><i class="fa fa-trash"></i> DELETE</button>
                                                  
                                                  </div>
                                                </td>
                                                   <?php endif;?>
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
       <form  action="<?php echo base_url()."jadwal_dinas/simpan_jadwal_dinas"?>" method="post" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="modaltambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-success white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>TAMBAH JADWAL DINAS</b></h4>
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
                                    <label>Dari Jam  <span style="color: red;">*</span></label>
                                    <input 
                                        type="datetime-local" 
                                        class="form-control" 
                                        name="dari_jam" 
                                        required>
                                </div>

                                  <div class="form-group m-t-20">
                                    <label>Sampai Jam  <span style="color: red;">*</span></label>
                                    <input 
                                        type="datetime-local" 
                                        class="form-control" 
                                        name="sampai_jam" 
                                        required>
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
  <?php foreach ($data_jadwal_dinas->result_array() as $i) :
                                            $id_jadwal_dinas=$i["id_jadwal_dinas"];
                                          ?>
       <form  action="<?php echo base_url()."jadwal_dinas/update_jadwal_dinas"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalUpdate<?php echo $id_jadwal_dinas;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-info white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>UPDATE JADWAL DINAS</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                        <input type="hidden" name="id_jadwal_dinas" value="<?php echo $id_jadwal_dinas;?>">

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
                                    <label>Dari Jam <span style="color: red;">*</span></label>
                                    <input 
                                        type="datetime-local" 
                                        class="form-control" 
                                        name="dari_jam" 
                                        required
                                        value="<?php echo date('Y-m-d\TH:i', strtotime($i['dari_jam'])); ?>">
                                </div>

                                <div class="form-group m-t-20">
                                    <label>Sampai Jam <span style="color: red;">*</span></label>
                                    <input 
                                        type="datetime-local" 
                                        class="form-control" 
                                        name="sampai_jam" 
                                        required
                                        value="<?php echo date('Y-m-d\TH:i', strtotime($i['sampai_jam'])); ?>">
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



   <?php foreach ($data_jadwal_dinas->result_array() as $i) :
                                            $id_jadwal_dinas=$i["id_jadwal_dinas"];
                                          ?>
       <form  action="<?php echo base_url()."jadwal_dinas/hapus_jadwal_dinas"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalHapus<?php echo $id_jadwal_dinas;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                          <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-danger white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>HAPUS JADWAL DINAS</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                       <input type="hidden" name="kode" value="<?php echo $id_jadwal_dinas;?>">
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
  text: "Jadwal Dinas Berhasil di SIMPAN",
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_edit") == TRUE): ?>
 <script type="text/javascript">
    Swal.fire({
  icon: "success",
  text: "Jadwal Dinas Berhasil di EDIT"
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_hapus") == TRUE): ?>
 <script type="text/javascript">
     Swal.fire({
  icon: "success",
  text: "Jadwal Dinas Berhasil di HAPUS"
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






			