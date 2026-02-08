
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SEKRETARIAT DAERAH KABUPATEN KAPUAS</title>
            <link rel="icon" type="image/x-icon" href="<?php echo base_url();?>assets/logo.png">
        <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
     <link rel="stylesheet" href="http://diperta.profile.tapinkab.go.id/templates/frontend/css/mycss.css">
        <link rel="stylesheet" href="http://diperta.profile.tapinkab.go.id/templates/frontend/css/beranda.css">
    <style>
        .img-service {
            filter: grayscale(100%);
            transition: 0.3s;
        }

        .img-service:hover {
            filter: grayscale(0%);
            width: 120px;
        }
    </style>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        .pagination .active .page-link {
            background-color: #ff9500;
            border: 0;
            color: white;
        }

        .pagination .page-link {
            color: black;
        }
    </style>
    <?php
function tgl_indo($tanggal)
{
    $bulan = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
}?>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top border-bottom">
        <div class="container">
            <a class="navbar-brand" href="#">
                                    <img src="<?php echo base_url();?>assets/logo.png" class="img-fluid" width="72"
                        height="72" alt="SEKRETARIAT DAERAH KABUPATEN KAPUAS">
                            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <?php if($this->session->userdata('level')=="masyarakat"):?>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link " href="<?php echo base_url();?>home">Beranda</a>
                    <a class="nav-link " href="<?php echo base_url();?>home/pengajuan_bantuan">Pengajuan Bantuan</a>
                     <a class="nav-link " href="<?php echo base_url();?>home/penilaian_masyarakat">Penilaian</a>
                     <a class="nav-link " href="<?php echo base_url();?>login/logout">logout</a>
                 </div>
            </div>
            <?php else:?>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link " href="<?php echo base_url();?>home">Beranda</a>
                    <a class="nav-link " href="<?php echo base_url();?>login">login</a>
                    <a class="nav-link " href="<?php echo base_url();?>home/daftar">daftar</a>
                    
                 </div>
            </div>
            <?php endif;?>
        </div>
    </nav>
    <!-- END NAVBAR -->
        <!-- SECTION 1 -->
