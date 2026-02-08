


 
   

    <div class="main-panel">
      <div class="content">
        <div class="panel-header bg-primary-gradient">
          <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
              <div>
                <h2 class="text-white pb-2 fw-bold">Personel</h2>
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
                   <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modaltambah"><i class="fa fa-plus"></i> TAMBAH PERSONEL</button>
                   <?php endif;?>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover " >
                      <thead style="background-color: #cfcbca;">
                          <tr>
        <th style="flex: 0 0 auto; min-width: 2em;">No.</th>
				<th>Nama Personel</th>
				<th>Tempat Lahir</th>
				<th>Tanggal Lahir</th>
				<th>NIP</th>
        <th>Grup</th>
        <th>Jabatan</th>
				<?php if($this->session->userdata('level')!="Supervisor"):?>
                                                        <th style="text-align: center;">Action</th>
                                                        <?php endif;?>
                          </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach ($data_personel->result_array() as $i) :
                                            $id_personel=$i["id_personel"];
                                              ?>
                         <tr>
                                              
        <td style="flex: 0 0 auto; min-width: 2em;"><?php echo $no++;?></td>
        <td><?php echo $i["nama_personel"];?></td>
        <td><?php echo $i["tempat_lahir"];?></td>
        <td><?php echo tgl_indo($i["tanggal_lahir"]);?></td>
        <td><?php echo $i["no_hp"];?></td>
        <td><?php echo $i["nama_grup"];?></td>
        <td><?php echo $i["nama_jabatan"];?></td>
        
                                             <?php if($this->session->userdata('level')!="Supervisor"):?>
                                                <td style="text-align: right;">
                                                  <div class="btn-group" role="group" aria-label="Basic example">

                                                

                                                <button style="margin: 2px;" type="button"  class="btn btn-info mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalUpdate<?php echo $id_personel;?>"><i class="fa fa-edit"></i> EDIT</button>

                                                <button style="margin: 2px;" type="button"  class="btn btn-danger mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalHapus<?php echo $id_personel;?>"><i class="fa fa-trash"></i> DELETE</button>
                                                  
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
       <form  action="<?php echo base_url()."personel/simpan_personel"?>" method="post" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="modaltambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-success white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>TAMBAH PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                        

                                 

																<div class="form-group m-t-20">
                                    <label>Nama Personel <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="nama_personel" required  placeholder="Nama Personel" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Tempat Lahir <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="tempat_lahir" required  placeholder="Tempat Lahir" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Tanggal Lahir <span style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="tanggal_lahir" required  placeholder="Tanggal Lahir" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>NIP <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" name="no_hp" required  placeholder="NIP" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Password </label>
                                     <input type="password"  autocomplete="new-password" class="form-control" name="password" >
                                </div>

                                 <div class="form-group m-t-20">
                                    <label>Grup <span style="color: red;">*</span></label>
                                    <select class="form-control" name="id_grup">
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM grup")->result_array() as $key):?>
                                          <option value="<?php echo $key['id_grup'];?>"><?php echo $key['nama_grup'];?></option>
                                      <?php endforeach;?> 
                                    </select>
                                </div>

                                 <div class="form-group m-t-20">
                                    <label>Jabatan <span style="color: red;">*</span></label>
                                    <select class="form-control" name="id_jabatan">
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM jabatan")->result_array() as $key):?>
                                          <option value="<?php echo $key['id_jabatan'];?>"><?php echo $key['nama_jabatan'];?></option>
                                      <?php endforeach;?> 
                                    </select>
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
  <?php foreach ($data_personel->result_array() as $i) :
                                            $id_personel=$i["id_personel"];
                                          ?>
       <form  action="<?php echo base_url()."personel/update_personel"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalUpdate<?php echo $id_personel;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-info white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>UPDATE PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                        <input type="hidden" name="id_personel" value="<?php echo $id_personel;?>">

                                

																<div class="form-group m-t-20">
                                    <label>Nama Personel <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["nama_personel"];?>" type="text" class="form-control" name="nama_personel" required  placeholder="Nama Personel" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Tempat Lahir <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["tempat_lahir"];?>" type="text" class="form-control" name="tempat_lahir" required  placeholder="Tempat Lahir" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Tanggal Lahir <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["tanggal_lahir"];?>" type="date" class="form-control" name="tanggal_lahir" required  placeholder="Tanggal Lahir" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>NIP <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["no_hp"];?>" type="text" class="form-control" name="no_hp" required  placeholder="NIP" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Password </label>
                                     <input type="password"  autocomplete="new-password" class="form-control" name="password" >
                                </div>


                                <div class="form-group m-t-20">
                                    <label>Grup <span style="color: red;">*</span></label>
                                    <select class="form-control" name="id_grup">
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM grup")->result_array() as $key):?>
                                          <option <?= ($i['id_grup']==$key['id_grup'])?'selected':'';?> value="<?php echo $key['id_grup'];?>"><?php echo $key['nama_grup'];?></option>
                                      <?php endforeach;?> 
                                    </select>
                                </div>

                                 <div class="form-group m-t-20">
                                    <label>Jabatan <span style="color: red;">*</span></label>
                                    <select class="form-control" name="id_jabatan">
                                      <option value="">--pilih--</option>
                                      <?php foreach ($this->db->query("SELECT * FROM jabatan")->result_array() as $key):?>
                                          <option <?= ($i['id_jabatan']==$key['id_jabatan'])?'selected':'';?> value="<?php echo $key['id_jabatan'];?>"><?php echo $key['nama_jabatan'];?></option>
                                      <?php endforeach;?> 
                                    </select>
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



   <?php foreach ($data_personel->result_array() as $i) :
                                            $id_personel=$i["id_personel"];
                                          ?>
       <form  action="<?php echo base_url()."personel/hapus_personel"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalHapus<?php echo $id_personel;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                          <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-danger white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>HAPUS PERSONEL</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                       <input type="hidden" name="kode" value="<?php echo $id_personel;?>">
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
  text: "Personel Berhasil di SIMPAN",
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_edit") == TRUE): ?>
 <script type="text/javascript">
    Swal.fire({
  icon: "success",
  text: "Personel Berhasil di EDIT"
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_hapus") == TRUE): ?>
 <script type="text/javascript">
     Swal.fire({
  icon: "success",
  text: "Data Personel Berhasil di HAPUS"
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






			