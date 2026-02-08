


 
   

    <div class="main-panel">
      <div class="content">
        <div class="panel-header bg-primary-gradient">
          <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
              <div>
                <h2 class="text-white pb-2 fw-bold">Pelatihan Personel</h2>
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
                   <?php if($this->session->userdata('level')!="Supervisor"):?>
                   <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modaltambah"><i class="fa fa-plus"></i> TAMBAH PELATIHAN PERSONEL</button> <?php endif;?>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover table-responsive" >
                      <thead style="background-color: #cfcbca;">
                          <tr>
        <th style="flex: 0 0 auto; min-width: 2em;">No.</th>
        <th>Nama Personel</th>
				<th>Tanggal Pelatihan</th>
				<th>File Bukti</th>
				<th>Nama Pelatihan</th>
				<th>Penyelenggara</th>
				<th>Keterangan</th>
				 <?php if($this->session->userdata('level')!="Supervisor"):?>
                                                        <th style="text-align: center;">Action</th> <?php endif;?>
                          </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach ($data_pelatihan_personel->result_array() as $i) :
                                            $id_pelatihan_personel=$i["id_pelatihan_personel"];
                                              ?>
                         <tr>
                                              
        <td style="flex: 0 0 auto; min-width: 2em;"><?php echo $no++;?></td>
        <td><?php echo $i["nama_personel"];?></td>
        <td><?php echo tgl_indo($i["tanggal_pelatihan"]);?></td>
      <?php if(!empty($i['file_bukti'])):?>
        <td> <a target="_blank" style="margin: 2px;" type="button" href="<?php echo base_url();?>assets/image/<?php echo $i['file_bukti'];?>" class="btn btn-success mdi mdi-pencil btn-sm"><i class="fa fa-eye"></i> LIHAT</a></td>
      <?php else:?>
                <td> <button  style="margin: 2px;" type="button"  class="btn btn-danger mdi mdi-pencil btn-sm"><i class="fa fa-box"></i> EMPTY</button></td>
      <?php endif;?>
        <td><?php echo $i["nama_pelatihan"];?></td>
        <td><?php echo $i["penyelenggara"];?></td>
        <td><?php echo $i["keterangan"];?></td>
        
                                              <?php if($this->session->userdata('level')!="Supervisor"):?>
                                                <td style="text-align: right;">
                                                  <div class="btn-group" role="group" aria-label="Basic example">

                                                

                                                <button style="margin: 2px;" type="button"  class="btn btn-info mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalUpdate<?php echo $id_pelatihan_personel;?>"><i class="fa fa-edit"></i> EDIT</button>

                                                <button style="margin: 2px;" type="button"  class="btn btn-danger mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalHapus<?php echo $id_pelatihan_personel;?>"><i class="fa fa-trash"></i> DELETE</button>
                                                  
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
       <form  action="<?php echo base_url()."pelatihan_personel/simpan_pelatihan_personel"?>" method="post" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="modaltambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-success white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>TAMBAH PELATIHAN PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                        

                               <?php if($this->session->userdata('level')=="Personel"):?>
                          <input type="hidden" class="form-control" name="id_personel" value="<?php echo $this->session->userdata('id_pengguna2');?>" >
                        <?php else:?>
                                 <div class="form-group m-t-20">
                                    <label>Personel <span style="color: red;">*</span></label>
                                    <select class="form-control" name="id_personel">
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan")->result_array() as $key):?>
                                          <option  value="<?php echo $key['id_personel'];?>"><?php echo $key['nama_personel'];?></option>
                                      <?php endforeach;?> 
                                    </select>
                                </div>
                        <?php endif;?>

																<div class="form-group m-t-20">
                                    <label>Tanggal Pelatihan <span style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="tanggal_pelatihan" required  placeholder="Tanggal Pelatihan" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>File Bukti <span style="color: red;">*</span></label>
                                    <input type="file" class="form-control" name="file_bukti" required  placeholder="File Bukti" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Nama Pelatihan <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="nama_pelatihan" required  placeholder="Nama Pelatihan" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Penyelenggara <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="penyelenggara" required  placeholder="Penyelenggara" >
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
  <?php foreach ($data_pelatihan_personel->result_array() as $i) :
                                            $id_pelatihan_personel=$i["id_pelatihan_personel"];
                                          ?>
       <form  action="<?php echo base_url()."pelatihan_personel/update_pelatihan_personel"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalUpdate<?php echo $id_pelatihan_personel;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-info white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>UPDATE PELATIHAN PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                        <input type="hidden" name="id_pelatihan_personel" value="<?php echo $id_pelatihan_personel;?>">

                               <?php if($this->session->userdata('level')=="Personel"):?>
                          <input type="hidden" class="form-control" name="id_personel" value="<?php echo $this->session->userdata('id_pengguna2');?>" >
                        <?php else:?>
                                 <div class="form-group m-t-20">
                                    <label>Personel <span style="color: red;">*</span></label>
                                    <select class="form-control" name="id_personel">
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan")->result_array() as $key):?>
                                          <option <?= ($i['id_personel']==$key['id_personel'])?'selected':'';?> value="<?php echo $key['id_personel'];?>"><?php echo $key['nama_personel'];?></option>
                                      <?php endforeach;?> 
                                    </select>
                                </div>
                        <?php endif;?>

																<div class="form-group m-t-20">
                                    <label>Tanggal Pelatihan <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["tanggal_pelatihan"];?>" type="date" class="form-control" name="tanggal_pelatihan" required  placeholder="Tanggal Pelatihan" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>File Bukti </label>
                                    <input type="date" class="form-control" name="file_bukti"   placeholder="File Bukti" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Nama Pelatihan <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["nama_pelatihan"];?>" type="text" class="form-control" name="nama_pelatihan" required  placeholder="Nama Pelatihan" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Penyelenggara <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["penyelenggara"];?>" type="text" class="form-control" name="penyelenggara" required  placeholder="Penyelenggara" >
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



   <?php foreach ($data_pelatihan_personel->result_array() as $i) :
                                            $id_pelatihan_personel=$i["id_pelatihan_personel"];
                                          ?>
       <form  action="<?php echo base_url()."pelatihan_personel/hapus_pelatihan_personel"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalHapus<?php echo $id_pelatihan_personel;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                          <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-danger white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>HAPUS PELATIHAN PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                       <input type="hidden" name="kode" value="<?php echo $id_pelatihan_personel;?>">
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
  text: "Pelatihan Personel Berhasil di SIMPAN",
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_edit") == TRUE): ?>
 <script type="text/javascript">
    Swal.fire({
  icon: "success",
  text: "Pelatihan Personel Berhasil di EDIT"
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_hapus") == TRUE): ?>
 <script type="text/javascript">
     Swal.fire({
  icon: "success",
  text: "Pelatihan Personel Berhasil di HAPUS"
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






			