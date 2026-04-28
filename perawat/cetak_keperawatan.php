<html>
<?php
    session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
      location.replace('../index.php')</script><br/>";
    }else{

                include "../koneksi.php" ;
?>
<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> SIMRANAP</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" type="text/css" href="../media/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../bootstrap/css/sb-admin.css">
    
    
  <style type="text/css">
  @media print{
    .print{
      display: none !important;
    }
  }
  </style>
</head>
<body>
  <div class="container">
    <div class="row" style="margin-top:20px">
      <div class="col-md-12" style="text-align:left">
        <h5><b> DINAS KESEHATAN KABUPATEN SLEMAN </b></h5>
        <h5><b> PUSAT KESEHATAN MASYARAKAT NGEMPLAK I </b></h5>
        <br>
      </div>
      <div class="col-md-12" style="text-align:center">
        <h4><b> LEMBAR DOKUMENTASI KEPERAWATAN </b></h4>
        
        
        <hr>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <?php

        include '../koneksi.php';
        if (isset($_GET['id'])) {
            $id=$_GET['id'];
            $g7=$mysqli->query("SELECT * FROM pasien where no_rm = $id ");
            $g8=$g7->fetch_array();
          }else{
            $id=0;
          } 
          $thn=" Tahun";
          $tgl_lahir = $g8['tgl_lahir'];
          $rubah = date_format(date_create($tgl_lahir), 'Y');
          $thn_skrg = date('Y');
          $usia = $thn_skrg - $rubah;
          $tglsekarang = date('Y-m-d');
          $cek = $mysqli->query("SELECT * from petugas_medis where nip = '$_SESSION[nip]' ");
          //if($cek->num_rows >= 1){//jika berhasil akan bernilai 1
          $c = $cek->fetch_array();
          //$_SESSION['nip'] = $c['nip'];
          //$_SESSION['petugas_nama'] = $c['petugas_nama'];
        //}
               
          
        ?>
        <div class="row">
          <div class="">
            <div class="panel">
              <table class="table table-bordered table-striped " align="center" width="90%"> 
                <!-- <div class="col-xs-5"> -->
                  <tr class="" >
                    <td colspan="2">No RM : <?php echo $g8["no_rm"]; ?></td>
                  </tr>
                  <tr class="">
                    <td class="">Nama Pasien : <?php echo $g8["nama_pasien"]; ?></td>
                    <td class="">Tanggal Lahir : <?php echo date('d-m-Y', strtotime($tgl_lahir)); ?></td>
                  </tr>
                  <tr class="">
                    <td class="">Nama KK :<?php echo $g8["kpl_keluarga"]; ?></td>
                    <td class="">Jenis Kelamin :<?php if ($g8['jenis_kelamin']=='L') { echo "Laki-laki";} else if ($g8['jenis_kelamin']=='P'){ echo "Perempuan";} ?></td>
                  </tr>
                  <tr class="">
                      <td class="">Pekerjaan : <?php echo $g8["pekerjaan"]; ?></td>
                      <td class="">Umur : <?php echo $usia , $thn ?></td>
                  </tr>
                  <tr class="">
                      <td class="">Alamat : <?php echo $g8["alamat"]; ?></td>
                      <td class="">Agama : <?php echo $g8["agama"]; ?></td>
                  </tr>
            
               <!--  </div> -->
              </table>
              </div>
              <div class="panel">
              <table class="table table-bordered table-striped " align="center" width="90%">  
                <thead>
                    <tr>
                      <th style="width: 30px;text-align:center;">No</th>
                      <th style="width: 100px;text-align:center;">Tanggal</th>
                      <th style="width: 30px;text-align:center;">Jam</th>
                      <th style="text-align:center;">(D)Data</th>
                      <th style="text-align:center;">(A)Action</th>
                      <th style="text-align:center;">(R)Respon</th>
                      <th style="width: 100px;text-align:center;">NIP</th>
                    </tr>
                </thead>
                <tbody> 
                  <?php  
                   $nip=$_SESSION['nip'];
                  if (!empty($_SESSION['tgl_askeb_awal']) AND !empty($_SESSION['tgl_askeb_akhir'])) {
                    $tgl_askeb_awal=$_SESSION['tgl_askeb_awal'];
                    $tgl_askeb_akhir=$_SESSION['tgl_askeb_akhir'];
                    $cari = $mysqli->query("SELECT pp.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE pp.no_rawat=r.no_rawat AND pp.nip = u.nip AND u.user_level='perawat' and DATE_FORMAT(tgl_periksa, '%Y-%m-%d') between '$tgl_askeb_awal' and '$tgl_askeb_akhir' and r.no_rm='$id' order by  tgl_periksa DESC ");
                    $hitung = $cari ->num_rows;
                  } else if(!empty($_SESSION['tgl_askeb_awal']) AND empty($_SESSION['tgl_askeb_akhir'])) {
                   $tgl_askeb_awal=$_SESSION['tgl_askeb_awal'];
                   $cari = $mysqli->query("SELECT pp.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE pp.no_rawat=r.no_rawat AND pp.nip = u.nip AND u.user_level='perawat' and DATE_FORMAT(tgl_periksa, '%Y-%m-%d') >= '$tgl_askeb_awal' and r.no_rm='$id' order by  tgl_periksa DESC");
                   $hitung = $cari ->num_rows;
                  } elseif (empty($_SESSION['tgl_askeb_awal']) AND !empty($_SESSION['tgl_askeb_akhir'])) {
                   $tgl_askeb_akhir=$_SESSION['tgl_askeb_akhir'];
                   $cari = $mysqli->query("SELECT pp.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE pp.no_rawat=r.no_rawat AND pp.nip = u.nip AND u.user_level='perawat' and DATE_FORMAT(tgl_periksa, '%Y-%m-%d') <= '$tgl_askeb_akhir' and r.no_rm='$id' order by  tgl_periksa DESC ");
                   $hitung = $cari ->num_rows;
                  } else{
                    $cari = $mysqli->query("SELECT pp.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE pp.no_rawat=r.no_rawat AND pp.nip = u.nip AND u.user_level='perawat' AND r.no_rm='$id' order by  tgl_periksa DESC  ");
                    $hitung = $cari ->num_rows;
                  } 
                  $no=1;
                  while ($data = $cari->fetch_array()) {
                    $dokper_tgl = $data['tgl_periksa'];
                  ?>
                  <tr>
                    <td style="text-align:center;"><?php echo $no++; ?></td>
                    <td style="text-align:center;"><?php echo date('d-m-Y', strtotime($dokper_tgl)); ?></td>
                    <td style="text-align:center;"><?php echo date('H:i:s', strtotime($dokper_tgl)); ?></td>
                    <td><?php echo $data['data']; ?></td>
                    <td><?php echo $data['pemeriksaan']; ?></td>
                    <td><?php echo $data['tindakan']; ?></td>
                    <td style="text-align:center;"><?php echo $data['nip']; ?></td>
                  </tr>                         
                  <?php }?>
                </tbody>
              </table>
            </div>
          </div>
        </div>          
    </div>
    <!-- <div class="row" style="margin-top:50px">
      <div class="col-md-9"></div>
      <div class="col-md-3" style="float:right">
        <div class="col-md-12" style="text-align:center">
          <strong>Slemana, <?php //echo date('d F Y', strtotime($tglsekarang)); ?></strong>
          <br>
          <strong>Dokter yang Merawat</strong>
          <br>
          <br>
          <br>
          <br>
          <br>
          <p><?php //echo $c['petugas_nama'] ?></p>
        </div>
      </div>
    </div> -->
    <div class="row print">
      <div class="col-md-12" style="text-align:center; margin-top:10px; margin-bottom:20px;">
        <a href="javascript:void();" onclick="return window.print()" class="btn btn-primary"><i class="glyphicon glyphicon-print">&nbsp;Cetak</i></a>
        <a href="rmp_perawat.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"  class="btn btn-success"><i class="glyphicon glyphicon-arrow-left">&nbsp;Kembali</i></a>
      </div>
    </div>
  </div>
  </div>
</body>
</html>
<?php
    }
?>
 