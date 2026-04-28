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
                $waktu = array(
                  0 => "pagi",
                  1 => "siang", 
                  2 => "sore",
                  3 => "malam" 
                  );
                //ambil jenis obat
                $sql_jenis_obat = $mysqli->query("SELECT dp.obat_id AS obat_id,dp.dtlobat_id, nama_obat, dosis 
                  FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r, user u 
                  WHERE r.no_rawat=op.no_rawat AND u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id 
                  AND dp.obatpasien_id=op.obatpasien_id AND u.user_level='perawat' AND r.no_rm='$_GET[id]' AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y')='$_GET[tgl]' 
                  GROUP BY dp.obat_id ORDER BY nama_obat");

                while ($data=$sql_jenis_obat->fetch_array()) {
                  $data_obat[] = array(
                    "obat_id" => $data['obat_id'],
                    "dtlobat_id"=> $data['dtlobat_id'],
                    "nama_obat" => $data['nama_obat'],
                    "dosis" => $data["dosis"]
                    );
                }
                //ambil detail dari setiap obat id
                if (!empty($data_obat)) {
                  for ($i=0; $i<count($data_obat); $i++) {
                    $sql_jml_awal = $mysqli->query("SELECT SUM(jumlah) AS jumlah 
                      FROM obat o, dtl_obat_pasien dp, obat_pasien op, rawat r, USER u 
                      WHERE r.no_rawat=op.no_rawat AND u.nip = op.nip AND dp.obat_id=o.obat_id 
                      AND dp.obatpasien_id=op.obatpasien_id AND u.user_level='dokter' AND r.no_rm='$_GET[id]' 
                      AND dp.dtlobat_id='".$data_obat[$i]['dtlobat_id']."'
                      GROUP BY DATE_FORMAT(tgl_obat, '%d-%m-%Y')");
                    $data_awal = $sql_jml_awal->fetch_array();
                    $obat_awal[] = $data_awal['jumlah'];
                    $sql_jml_pakai = $mysqli->query("SELECT SUM(jml_pakai) AS jml_pakai FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r, USER u 
                      WHERE r.no_rawat=op.no_rawat AND u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND r.no_rm='$_GET[id]' AND u.user_level='perawat' AND dp.dtlobat_id='".$data_obat[$i]['dtlobat_id']."' AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y') BETWEEN DATE_FORMAT(tgl_obat, '%d-%m-%Y') AND '$_GET[tgl]'");
                    $data_pakai = $sql_jml_pakai->fetch_array();
                    $obat_pakai[] = $data_pakai['jml_pakai'];
                  }
                  //ambil data waktu
                  for ($i=0; $i<count($waktu); $i++) {
                    for ($j=0; $j<count($data_obat); $j++) {
                      $sql_detail = $mysqli->query("SELECT waktu, DATE_FORMAT(tgl_pakai, '%H:%i') AS jam  FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r, USER u WHERE r.no_rawat=op.no_rawat AND u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND u.user_level='perawat' AND r.no_rm='$_GET[id]' AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y') = '$_GET[tgl]' AND waktu='$waktu[$i]' AND dp.obat_id='".$data_obat[$j]['obat_id']."'");
                      $data_detail = $sql_detail->fetch_array();
                      if ($data_detail['waktu'] == $waktu[$i]) {
                        ${'data_'.$data_obat[$j]['obat_id']}[] = $data_detail['jam'];
                      } else {
                        ${'data_'.$data_obat[$j]['obat_id']}[] = "-";
                      } 
                    }
                  } 

                  for ($i=0; $i<count($data_obat); $i++) {
                    $dataTampil[] = array(
                      "nama_obat" => $data_obat[$i]['nama_obat'],
                      "jumlah" => $obat_awal[$i],
                      "sisa" => $obat_awal[$i]-$obat_pakai[$i],
                      "dosis" => $data_obat[$i]['dosis'],
                      "data" => ${'data_'.$data_obat[$i]['obat_id']}
                      );
                  }
                } ?>  
                <thead>
                  <tr>
                    <th rowspan="2" style="text-align:center;">No</th>
                    <th rowspan="2" style="text-align:center;">Nama Obat</th>
                    <th rowspan="2" style="text-align:center;">Jumlah</th>
                    <th rowspan="2" style="text-align:center;">Dosis</th>
                    <th colspan="4"><?php echo $_GET['tgl']; ?></th>
                    <th rowspan="2" style="text-align:center;">Sisa</th>
                  </tr>
                  <tr>
                    <th style="text-align:center;">Pagi</th>
                    <th style="text-align:center;">Siang</th>
                    <th style="text-align:center;">Sore</th>
                    <th style="text-align:center;">Malam</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no=1;
                  if (!empty($dataTampil)) {
                    for ($i=0; $i<count($dataTampil); $i++) { ?>
                      <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $dataTampil[$i]['nama_obat']; ?></td>
                        <td style="text-align:center;"><?php echo $dataTampil[$i]['jumlah']; ?></td>
                        <td style="text-align:center;"><?php echo $dataTampil[$i]['dosis']; ?></td>
                        <td style="text-align:center;"><?php echo $dataTampil[$i]['data'][0]; ?></td>
                        <td style="text-align:center;"><?php echo $dataTampil[$i]['data'][1]; ?></td>
                        <td style="text-align:center;"><?php echo $dataTampil[$i]['data'][2]; ?></td>
                        <td style="text-align:center;"><?php echo $dataTampil[$i]['data'][3]; ?></td>
                        <td style="text-align:center;"><?php echo $dataTampil[$i]['sisa']; ?></td>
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
 