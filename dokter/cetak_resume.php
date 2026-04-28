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
            $g7=$mysqli->query("SELECT p.*,rp.*, r.rawat_tgl_msk FROM pasien p, resume_pasien rp, rawat  r  where rp.no_rawat= r.no_rawat   AND r.no_rm = $id ");
            $g8=$g7->fetch_array();
          }else{
            $id=0;
          } 
          $thn=" Tahun";
          $tgl_lahir = $g8['tgl_lahir'];
          $rubah = date_format(date_create($tgl_lahir), 'Y');
          $thn_skrg = date('Y');
          $usia = $thn_skrg - $rubah;
          $tglsekarang = date('d-m-Y');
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
              <form class="form-horizontal">
                <table class="table table-bordered table-striped " align="center" width="90%">
                    <tr>
                      <td align="" rowspan="6" width="60%">Ringkasan: <br><?php echo $g8["ringkasan"]; ?></td>
                    </tr>
                    <tr class="">
                      <td>No RM :<?php echo $g8["no_rm"]; ?></td>
                    </tr>
                    <tr class="">
                        <td class="">Nama Pasien :<?php echo $g8["nama_pasien"]; ?></td>
                    </tr>
                    <tr class="">  
                        <td class="">Jenis Kelamin :<?php if ($g8['jenis_kelamin']=='L') { echo "Laki-laki";} else if ($g8['jenis_kelamin']=='P'){ echo "Perempuan";} ?></td>
                    </tr>
                    <tr class="">
                        <td class="">Umur :<?php echo $usia,  $thn ?></td>
                    </tr>
                    <tr class="">
                        <td class="">Alamat :<?php echo $g8["alamat"]; ?></td>
                    </tr>
                    <tr class="">
                        <td class="">Tanggal Masuk :<?php echo date('d-m-Y', strtotime($g8["rawat_tgl_msk"])); ?></td>
                        <td class="">Tanggal Keluar :<?php echo date('d-m-Y', strtotime($g8["tgl_resume"])); ?></td>
                    </tr>
                    <tr class="">
                        <td colspan="2" class="">Riwayat singkat (Anamnesis yang penting) : <br><?php echo $g8["riwayat"]; ?></td>
                    </tr>
                    <tr class="">
                        <td colspan="2" class="">Hasil Laboratorium :<br><?php echo $g8["hasil_lab"]; ?></td> 
                    </tr>
                    <tr class="">
                        <td colspan="2" class="">Terapi yang diberikan : <br><?php echo $g8["terapi"]; ?></td>
                    </tr>
                    <tr class="">
                        <td colspan="2" class="">Catatan yang diperlukan :<br><?php echo $g8["catatan"]; ?></td> 
                    </tr>
                    <tr class="">
                        <td colspan="2" class="">Keadaan pasien waktu pulang : <br><?php echo $g8["keadaan_plg"]; ?></td>
                    </tr>
                    <tr class="">
                        <td colspan="2" class="">Diagnosis akhir (dahak/komplikasi) :<br><?php echo $g8["diagnosis_akhir"]; ?></td> 
                    </tr>
                </table>
              </form>
            </div>
          </div>
        </div>          
    </div>
    <div class="row" style="margin-top:50px">
      <div class="col-md-9">
        <div class="col-md-12" style="text-align:center">
          <br>
          <strong>Mengetahui,</strong><br>
          <strong>Koordinator Pelayanan Klinis,</strong>
          <br>
          <br>
          <br>
          <br>
          <br>
          <p>(...............................)</p>
          <p>NIP</p>
        </div>
      </div>
      <div class="col-md-3" style="float:right">
        <div class="col-md-12" style="text-align:center">
          <strong>Sleman, <?php echo date('d F Y', strtotime($tglsekarang)); ?></strong>
          <br>
          <strong>Dokter yang Merawat</strong>
          <br>
          <br>
          <br>
          <br>
          <br>
          <p><?php echo $c['petugas_nama'] ?></p>
          <p>NIP <?php echo $c['nip'] ?></p>
        </div>
      </div>
    </div>
    <div class="row print">
      <div class="col-md-12" style="text-align:center; margin-top:10px; margin-bottom:20px;">
        <a href="javascript:void();" onclick="return window.print()" class="btn btn-primary"><i class="glyphicon glyphicon-print">&nbsp;Cetak</i></a>
        <a href="rmp_dokter.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"  class="btn btn-success"><i class="glyphicon glyphicon-arrow-left">&nbsp;Kembali</i></a>
      </div>
    </div>
  </div>
  </div>



</body>
</html>
 <?php
    }
?>