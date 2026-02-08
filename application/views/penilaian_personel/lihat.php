
    <div class="main-panel">
      <div class="content">
        <div class="panel-header bg-primary-gradient">
          <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
              <div>
                <h2 class="text-white pb-2 fw-bold">LAPORAN PENILAIAN PERSONEL </h2>
              </div>
            </div>
          </div>
        </div>
        <div class="page-inner mt--5">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
                  <div>
              

            <ul class="nav nav-tabs nav-top-border no-hover-bg" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="base-tab11" data-toggle="tab" aria-controls="tab11" href="#tab11" role="tab" aria-selected="true">Periode Pertanggal</a>
              </li>
               <li class="nav-item">
                <a class="nav-link" id="base-tab12" data-toggle="tab" aria-controls="tab12" href="#tab12" role="tab" aria-selected="false"> Seluruh</a>
              </li>
            </ul>
            <div class="tab-content px-1 pt-1">
              <div class="tab-pane active" id="tab11" role="tabpanel" aria-labelledby="base-tab11">      <br>
                    <br>
                     <div class="row">
                        <div class="col-md-3">
                            DARI TANGGAL
                        </div>
                          <div class="col-md-3">
                        SAMPAI TANGGAL
                        </div>
                      </div>
                   <div class="row">
                        <div class="col-md-3 text-right">
                             <form target="_blank" action="<?php echo site_url("penilaian_personel/filter") ?>" method="post">
                            <input type="date" name="tgl1" class="form-control" required autocomplete="off" />
                        </div>
                          <div class="col-md-3 text-right">
                        <input type="date" name="tgl2" class="form-control" required autocomplete="off" />
                        </div>
                          
                         <div class="col-md-1 text-right">
                            <input type="submit" class="btn btn-success" target="_blank" value="Cetak" >
                        </div>
                      </form>
                      </div>
              </div>
              <div class="tab-pane" id="tab12" role="tabpanel" aria-labelledby="base-tab12">
                 <br>
                    <br>
                <div class="row">
                            <form target="_blank" action="<?php echo site_url("penilaian_personel/cetak") ?>" method="post">
                            <input style="margin-left: 20px;" type="submit" class="btn btn-success" target="_blank" value="Cetak Semua" >
                      </form>
                      </div>
              </div>
              </div>
                  </div>
                
              
           

         <hr>
          <div class="card-body card-dashboard">
                 <table id="basic-datatables" class="display table table-striped table-hover table-responsive" >
                      <thead>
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
      </div>
      