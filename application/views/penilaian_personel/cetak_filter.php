
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title></title>
    <base href="<?php echo base_url();?>"/>
  </head>
  <style type="text/css">
    @media print{@page {size: landscape}}
  </style>
  <body onload="window.print()">
   <?php 
function rupiah($angka){
  
  $hasil_rupiah = "Rp " . number_format($angka,0,",",".");
  return $hasil_rupiah;
}
?>

<?php
function tgl_indo($tanggal)
{
    $bulan = array(
        1 =>   "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    );
    $pecahkan = explode("-", $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $pecahkan[2] . " " . $bulan[(int) $pecahkan[1]] . " " . $pecahkan[0];
}?>
   <table border="0" align="center" width="100%">
        <tr align="center">
            <td>
                <img width="100px" src="<?= base_url() ?>assets/logo.png">
            </td>
           <td>
                <font size="6" style="margin-right: 100px;">PT ANGKASA PURA INDONESIA</font> <br>
                <font size="6" style="margin-right: 100px;">CABANG BANDAR UDARA SYAMSUDIN NOOR</font> <br>
                <font size="3" style="margin-right: 100px;">Landasan Ulin Utara, Kec. Liang Anggang, Kota Banjar Baru, Kalimantan Selatan 70724</font><br>
</font>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <hr size="3px" color="black">
            </td>
        </tr>
    </table>


    <h3 align="center" style="font-size: 16px;"><u>LAPORAN PENILAIAN PERSONEL <br> <?php echo strtoupper(tgl_indo($tgl1));?> SAMPAI DENGAN <?php echo strtoupper(tgl_indo($tgl2));?> </u> <br> </h3>
    <br>
    <table border="1"width="100%" style="font-size: 14px;">
     <thead style=" text-align: center; ">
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
    </table>
<BR><BR>
   <div style="text-align: left; display: inline-block; float: right; margin-right: 50px; font-size: 11px;">
        <label>
            Banjarbaru, <?= tgl_indo(date("Y-m-d")) ?>
            <br>
            <p style="text-align: center;">
                <b>PIMPINAN</b>
            </p>
           <br>
           <br>
            <p style="text-align: center;">
                <b><u>__________________________</u></b><br>
            </p>
        </label>
    </div>  
  </body>
</html>

      