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

      </div>
      <div class="col-md-12" style="text-align:center">
        <h4><b> DINAS KESEHATAN KABUPATEN SLEMAN </b></h4>
        <h4><b> PUSAT KESEHATAN MASYARAKAT NGEMPLAK I </b></h4>
        <h4><b> Koroulon, Bimomartani, Ngemplak, Sleman </b></h4>
        <h4><b> Telp: (0274) 7115088 </b></h4> 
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
          // if($cek->num_rows >= 1){//jika berhasil akan bernilai 1
          $c = $cek->fetch_array();
               
          
        ?>
        <div class="row">
          <div class="">
            <div class="panel">
              <table class="table table-bordered table-striped " align="center" width="90%"> 
                <!-- <div class="col-xs-5"> -->
                  <tr class="" >
                    <td colspan="2">No RM :<?php echo $g8["no_rm"]; ?></td>
                  </tr>
                  <tr class="">
                    <td class="">Nama Pasien :<?php echo $g8["nama_pasien"]; ?></td>
                    <td class="">Tanggal Lahir :<?php echo date('d-m-Y', strtotime($tgl_lahir)); ?></td>
                  </tr>
                  <tr class="">
                    <td class="">Nama KK :<?php echo $g8["kpl_keluarga"]; ?></td>
                    <td class="">Jenis Kelamin :<?php if ($g8['jenis_kelamin']=='L') { echo "Laki-laki";} else if ($g8['jenis_kelamin']=='P'){ echo "Perempuan";} ?></td>
                  </tr>
                  <tr class="">
                      <td class="">Pekerjaan :<?php echo $g8["pekerjaan"]; ?></td>
                      <td class="">Umur :<?php echo $usia,  $thn ?></td>
                  </tr>
                  <tr class="">
                      <td class="">Alamat :<?php echo $g8["alamat"]; ?></td>
                      <td class="">Agama :<?php echo $g8["agama"]; ?></td>
                  </tr>
            
               <!--  </div> -->
              </table>
              </div>
              <div class="panel">
              <table class="display compact" cellspacing="0" width="100%" border = "1">
              <?php
              $catat = $_GET['tgl'];
              $idpasien=$_GET['id'];
              $nip = $_SESSION['nip'];
              $waktu = array(
                0 => "pagi",
                1 => "siang", 
                2 => "sore",
                3 => "malam" 
                );
                //echo count($waktu);
              for ($i=0; $i < count($waktu); $i++) {
                $g8 = $mysqli->query("SELECT * FROM pemeriksaan_pasien p, dtl_pemeriksaan_pasien d, user u, rawat r
                  WHERE p.periksapasien_id = d.periksapasien_id AND p.no_rawat=r.no_rawat AND DATE_FORMAT(tgl_periksa, '%d-%m-%Y') = '$catat' AND u.user_level = 'perawat' AND u.nip = p.nip AND r.no_rm = $idpasien and waktu='".$waktu[$i]."'");
                $data = $g8->fetch_array();

                if ($data['waktu'] == $waktu[$i]) {
                  $data_Nafas[] = $data['nafas'];
                  $data_Nadi[] = $data['nadi'];
                  $data_Suhu[] = $data['suhu'];
                  $data_Berat_badan[] = $data['bb'];
                  $data_Tekanan_darah_S[] = $data['tds'];
                  $data_Tekanan_darah_D[] = $data['tdd'];
                  $data_Makanan_per_oral[] = $data['mpo'];
                  $data_Perenteral[] = $data['perenteral'];
                  $data_Urine[] = $data['urine'];
                  $data_Defekasi[] = $data['defekasi'];
                  $data_Muntah[] = $data['muntah'];
                } else {
                  $data_Nafas[] = "-";
                  $data_Nadi[] = "-";
                  $data_Suhu[] = "-";
                  $data_Berat_badan[] = "-";
                  $data_Tekanan_darah_S[] = "-";
                  $data_Tekanan_darah_D[] = "-";
                  $data_Makanan_per_oral[] = "-";
                  $data_Perenteral[] = "-";
                  $data_Urine[] = "-";
                  $data_Defekasi[] = "-";
                  $data_Muntah[] = "-";
                }
              } 

              $keterangan = array(
                1 => "Nafas",
                2 => "Nadi",
                3 => "Suhu",
                4 => "Berat_badan",
                5 => "Tekanan_darah_S",
                6 => "Tekanan_darah_D",
                7 => "Makanan_per_oral",
                8 => "Perenteral",
                9 => "Urine",
                10 => "Defekasi",
                11 => "Muntah"
                );
              for ($i=1; $i<=count($keterangan); $i++) { 
                $dataTampil[] = array(
                  "keterangan" => $keterangan[$i],
                  "data" => ${'data_'.$keterangan[$i]}
                  );
              } ?>
              <thead>
                <tr>
                  <th rowspan="2"><?php echo $_GET['tgl']; ?></th>
                  <th colspan="4">Waktu</th>
                </tr>
                <tr>
                  <th>Pagi</th>
                  <th>Siang</th>
                  <th>Sore</th>
                  <th>Malam</th>
                </tr>
              </thead>
              <tbody>
                <?php
                for ($i=0; $i<count($dataTampil); $i++) { ?>
                  <tr>
                    <td><?php echo $dataTampil[$i]['keterangan']; ?></td>
                    <td><?php echo $dataTampil[$i]['data'][0]; ?></td>
                    <td><?php echo $dataTampil[$i]['data'][1]; ?></td>
                    <td><?php echo $dataTampil[$i]['data'][2]; ?></td>
                    <td><?php echo $dataTampil[$i]['data'][3]; ?></td>
                  </tr>
                  <?php 
                } ?>
              </tbody>
            </table>
            <h3>Obat-Obatan</h3>
            <table class="display compact" cellspacing="0" width="100%" border = "1">
              <?php
              $waktu = array(
                0 => "pagi",
                1 => "siang", 
                2 => "sore",
                3 => "malam" 
                );
              $sql_obat = $mysqli->query("SELECT dp.obat_id AS obat_id, nama_obat 
                FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, obat o, rawat r, user u 
                WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND dp.obat_id=o.obat_id 
                AND op.no_rawat=r.no_rawat AND po.nip=u.nip AND u.user_level='perawat' AND r.no_rm='$_GET[id]' 
                AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y')='$_GET[tgl]' GROUP BY dp.obat_id");
              while ($data=$sql_obat->fetch_array()) {
                $data_obat[] = array(
                  "obat_id" => $data['obat_id'],
                  "nama_obat" => $data['nama_obat']
                  );
              }
              if (!empty($data_obat)) {
                
              
                # code...
              
              // var_dump($data_obat); exit;
              for ($i=0; $i<count($waktu); $i++) {
                for ($j=0; $j<count($data_obat); $j++) {
                  $sql_detail = $mysqli->query("SELECT waktu, DATE_FORMAT(tgl_pakai, '%H:%i') AS jam 
                    FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, obat o, rawat r, user u 
                    WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND dp.obat_id=o.obat_id 
                    AND op.no_rawat = r.no_rawat AND po.nip=u.nip  AND u.user_level='perawat' AND r.no_rm='$_GET[id]' 
                    AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y') = '$_GET[tgl]' AND po.waktu ='$waktu[$i]' AND dp.obat_id='".$data_obat[$j]['obat_id']."'");
                    $data_detail = $sql_detail->fetch_array();
                  if ($data_detail['waktu'] == $waktu[$i]) {
                    ${'data_'.$data_obat[$j]['obat_id']}[] = '&#10003';
                  } else {
                    ${'data_'.$data_obat[$j]['obat_id']}[] = "-";
                  } 
                }
              } 
              for ($i=0; $i<count($data_obat); $i++) {
                $dataTampilObat[] = array(
                  "nama_obat" => $data_obat[$i]['nama_obat'],
                  "data" => ${'data_'.$data_obat[$i]['obat_id']}
                  );
              } 
            }?>  
              <thead>
                <tr>
                  <th rowspan="2"><?php echo $_GET['tgl']; ?></th>
                  <th colspan="4">Waktu</th>
                </tr>
                <tr>
                  <th>Pagi</th>
                  <th>Siang</th>
                  <th>Sore</th>
                  <th>Malam</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (!empty($dataTampilObat)) {
                  # code...
                
                  for ($i=0; $i<count($dataTampilObat); $i++) { ?>
                    <tr>
                      <td><?php echo $dataTampilObat[$i]['nama_obat']; ?></td>
                      <td><?php echo $dataTampilObat[$i]['data'][0]; ?></td>
                      <td><?php echo $dataTampilObat[$i]['data'][1]; ?></td>
                      <td><?php echo $dataTampilObat[$i]['data'][2]; ?></td>
                      <td><?php echo $dataTampilObat[$i]['data'][3]; ?></td>
                    </tr>
                    <?php 
                  }
                } ?>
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
 