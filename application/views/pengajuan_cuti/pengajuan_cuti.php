


 
   

    <div class="main-panel">
      <div class="content">
        <div class="panel-header bg-primary-gradient">
          <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
              <div>
                <h2 class="text-white pb-2 fw-bold">Pengajuan Cuti</h2>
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
                   <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modaltambah"><i class="fa fa-plus"></i> TAMBAH PENGAJUAN CUTI</button>
                      <?php endif;?>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover " >
                      <thead style="background-color: #cfcbca;">
                          <tr>
        <th style="flex: 0 0 auto; min-width: 2em;">No.</th>
        <th>Nama Personel</th>
				<th>Tanggal Mulai</th>
				<th>Tanggal Selesai</th>
				<th>Jenis Cuti</th>
        <th>Status Cuti</th>
				<th>Keterangan</th>
				  <?php if($this->session->userdata('level')!="Personel"):?>
                                                        <th style="text-align: center;">Action</th>
                                                          <?php endif;?>
                          </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach ($data_pengajuan_cuti->result_array() as $i) :
                                            $id_pengajuan_cuti=$i["id_pengajuan_cuti"];
                                              ?>
                         <tr>
                                              
        <td style="flex: 0 0 auto; min-width: 2em;"><?php echo $no++;?></td>
        <td><?php echo $i["nama_personel"];?></td>
        <td><?php echo tgl_indo($i["tanggal_mulai"]);?></td>
        <td><?php echo tgl_indo($i["tanggal_selesai"]);?></td>
        <td><?php echo $i["jenis_cuti"];?></td>
        <td><?php echo $i["status_cuti"];?></td>
        <td><?php echo $i["keterangan"];?></td>
        
                                             <?php if($this->session->userdata('level')!="Personel"):?>
                                                <td style="text-align: right;">
                                                  <div class="btn-group" role="group" aria-label="Basic example">
                                                     <?php if($this->session->userdata('level')=="Supervisor"):?>
                                                       <button style="margin: 2px;" type="button"  class="btn btn-success mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#konfir<?php echo $id_pengajuan_cuti;?>"><i class="fa fa-check"></i> KONFIRMASI</button>
                                                       <?php endif;?>
                                                

                                                <button style="margin: 2px;" type="button"  class="btn btn-info mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalUpdate<?php echo $id_pengajuan_cuti;?>"><i class="fa fa-edit"></i> EDIT</button>

                                                <button style="margin: 2px;" type="button"  class="btn btn-danger mdi mdi-pencil btn-sm" data-toggle="modal" data-target="#ModalHapus<?php echo $id_pengajuan_cuti;?>"><i class="fa fa-trash"></i> DELETE</button>
                                                  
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
       <form  action="<?php echo base_url()."pengajuan_cuti/simpan_pengajuan_cuti"?>" method="post" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="modaltambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-success white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>TAMBAH PENGAJUAN CUTI</b></h4>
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
                                    <label>Tanggal Mulai <span style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="tanggal_mulai" required  placeholder="Tanggal Mulai" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Tanggal Selesai <span style="color: red;">*</span></label>
                                    <input type="date" class="form-control" name="tanggal_selesai" required  placeholder="Tanggal Selesai" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Jenis Cuti <span style="color: red;">*</span></label>
                                    <select class="form-control" name="jenis_cuti" required>
                                      <option value="">--pilih jenis cuti--</option>
                                      <option>Cuti Tahunan</option>
          <option>Cuti Sakit</option>
          <option>Cuti Melahirkan</option>
          <option>Cuti Menikah</option>
          <option>Cuti Kematian Keluarga</option>
          <option>Cuti Besar</option>
          <option>Cuti Pendidikan / Pelatihan</option>
          <option>Cuti Khusus Operasional</option>
          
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
  <?php foreach ($data_pengajuan_cuti->result_array() as $i) :
                                            $id_pengajuan_cuti=$i["id_pengajuan_cuti"];
                                          ?>
       <form  action="<?php echo base_url()."pengajuan_cuti/update_pengajuan_cuti"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalUpdate<?php echo $id_pengajuan_cuti;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-info white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>UPDATE PENGAJUAN CUTI</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                        <input type="hidden" name="id_pengajuan_cuti" value="<?php echo $id_pengajuan_cuti;?>">

                            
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
                                    <label>Tanggal Mulai <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["tanggal_mulai"];?>" type="date" class="form-control" name="tanggal_mulai" required  placeholder="Tanggal Mulai" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Tanggal Selesai <span style="color: red;">*</span></label>
                                    <input value="<?php echo $i["tanggal_selesai"];?>" type="date" class="form-control" name="tanggal_selesai" required  placeholder="Tanggal Selesai" >
                                </div>

																<div class="form-group m-t-20">
                                    <label>Jenis Cuti <span style="color: red;">*</span></label>
                                    <select class="form-control" name="jenis_cuti" required>
                                      <option value="">--pilih jenis cuti--</option>
                                      <option <?= ($i["jenis_cuti"]=="Cuti Tahunan")?"selected":"";?> >Cuti Tahunan</option>
          <option <?= ($i["jenis_cuti"]=="Cuti Sakit")?"selected":"";?> >Cuti Sakit</option>
          <option <?= ($i["jenis_cuti"]=="Cuti Melahirkan")?"selected":"";?> >Cuti Melahirkan</option>
          <option <?= ($i["jenis_cuti"]=="Cuti Menikah")?"selected":"";?> >Cuti Menikah</option>
          <option <?= ($i["jenis_cuti"]=="Cuti Kematian Keluarga")?"selected":"";?> >Cuti Kematian Keluarga</option>
          <option <?= ($i["jenis_cuti"]=="Cuti Besar")?"selected":"";?> >Cuti Besar</option>
          <option <?= ($i["jenis_cuti"]=="Cuti Pendidikan / Pelatihan")?"selected":"";?> >Cuti Pendidikan / Pelatihan</option>
          <option <?= ($i["jenis_cuti"]=="Cuti Khusus Operasional")?"selected":"";?> >Cuti Khusus Operasional</option>
          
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

<!--Update Data-->
  <?php foreach ($data_pengajuan_cuti->result_array() as $i) :
                                            $id_pengajuan_cuti=$i["id_pengajuan_cuti"];
                                          ?>
       <form  action="<?php echo base_url()."pengajuan_cuti/update_pengajuan_cutiv2"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="konfir<?php echo $id_pengajuan_cuti;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-info white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>KONFIRMASI PENGAJUAN CUTI</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                        <input type="hidden" name="id_pengajuan_cuti" value="<?php echo $id_pengajuan_cuti;?>">

                            
                    

                                <div class="form-group m-t-20">
                                    <label>Status Cuti <span style="color: red;">*</span></label>
                                    <select class="form-control" name="status_cuti" required>
                                      <option value="">--pilih status cuti--</option>
                                      <option <?= ($i["status_cuti"]=="Menunggu Konfirmasi")?"selected":"";?> >Menunggu Konfirmasi</option>
                                      <option <?= ($i["status_cuti"]=="Disetujui")?"selected":"";?> >Disetujui</option>
                                      <option <?= ($i["status_cuti"]=="Ditolak")?"selected":"";?> >Ditolak</option>
                                    </select>
                                </div>

                        


                                

                            
                  

                 </div>
                <div class="modal-footer">
                                  <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal" aria-label="Close">TUTUP</button>
                                  <button type="submit" class="btn btn-success">KONFIRMASI</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
   </form>
 <?php endforeach;?>



   <?php foreach ($data_pengajuan_cuti->result_array() as $i) :
                                            $id_pengajuan_cuti=$i["id_pengajuan_cuti"];
                                          ?>
       <form  action="<?php echo base_url()."pengajuan_cuti/hapus_pengajuan_cuti"?>" method="post" enctype="multipart/form-data">
   <div class="form-group">
                          <div class="modal fade text-left" id="ModalHapus<?php echo $id_pengajuan_cuti;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel9"
                          aria-hidden="true">
                          <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header bg-danger white">
                                  <h4 class="modal-title" id="myModalLabel9" style="color: white;"> <b>HAPUS PENGAJUAN CUTI</b></h4>
                                  <button  type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true" >&times;</span>
                                  </button>
                                </div>

    
                 <div class="modal-body">
                     
                       <input type="hidden" name="kode" value="<?php echo $id_pengajuan_cuti;?>">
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
  text: "Pengajuan Cuti Berhasil di SIMPAN",
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_edit") == TRUE): ?>
 <script type="text/javascript">
    Swal.fire({
  icon: "success",
  text: "Pengajuan Cuti Berhasil di EDIT"
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_edit2") == TRUE): ?>
 <script type="text/javascript">
    Swal.fire({
  icon: "success",
  text: "Pengajuan Cuti Berhasil di KONFIRMASI"
})
 </script>
<?php endif; ?>

<?php if($this->session->flashdata("berhasil_hapus") == TRUE): ?>
 <script type="text/javascript">
     Swal.fire({
  icon: "success",
  text: "Pengajuan Cuti Berhasil di HAPUS"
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






			