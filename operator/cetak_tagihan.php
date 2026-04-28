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
          $cek = $mysqli->query("SELECT * from petugas_medis where nip = '$_SESSION[nip]' ");
          // if($cek->num_rows >= 1){//jika berhasil akan bernilai 1
          $c = $cek->fetch_array();
        ?>
        <div class="row">
          <div class="">
            <div class="panel">
              
              </div>
              <div class="panel">
                <table class="table table-bordered">
                <?php
                  if (isset($_GET['tagihanid'])) {
                    $tagihanid = $_GET['tagihanid'];
                    $g8 = $mysqli->query("SELECT *, replace(replace(replace(format(total,0), '.','|'),',', '.'),'|',',') as total_tagihan FROM tagihan t, dtl_tagihan dt, rawat r WHERE r.no_rawat=t.no_rawat AND t.tagihan_id=dt.tagihan_id AND t.tagihan_id = $tagihanid");
                    $data = $g8->fetch_array();
                    }else{
                      $tagihanid=0;
                    } 
                ?>
                  <tr class="form-group">
                    <input type="hidden" name="tagihan_id" value="<?php echo $data['tagihan_id']; ?>" />
                  </tr>
                  <tr class="form-group">
                    <td><label  class="control-label" >No. RM</label></td>
                    <td class="">
                      <input  type="text" class="form-control"  name="no_rm" value="<?php echo $data['no_rm']; ?>" disabled>
                    </td>
                  </tr>
                  <tr class="form-group">
                    <td><label  class="control-label" >No. Rawat</label></td>
                    <td class="">
                      <input  type="text" class="form-control"  name="no_rm" value="<?php echo $data['no_rawat']; ?>" disabled>
                    </td>
                  </tr>
                  <tr class="form-group">
                    <td class=""><label class="control-label" >Tanggal</label></td>
                    <td  class="">
                      <input  type="datetime" class="form-control"  name=""  value="<?php echo date('d-m-Y', strtotime ($data['tagihan_tgl'])); ?>"disabled>
                    </td>
                  </tr>
                  <tr class="form-group">
                    <td class=""><label class="control-label" >Total Tagihan</label></td>
                    <td  class="">
                      <input  type="number" class="form-control"  name=""  value="<?php echo $data['total_tagihan']; ?>"disabled>
                    </td>
                  </tr>
                </table>
                </div>
                <div class="panel">
                <table  class="table table-bordered">
                  <thead>
                    <th>Rincian</th>
                    <th>Harga</th>
                  </thead>
                  <tbody>
                    <?php 
                    $g8 = $mysqli->query("SELECT * FROM tagihan t, dtl_tagihan dt, rawat r WHERE r.no_rawat=t.no_rawat AND t.tagihan_id=dt.tagihan_id AND t.tagihan_id = $tagihanid");
                    while ($data = $g8->fetch_array()) {
                      ?>
                    <tr>
                      <td><?php echo $data['keterangan']; ?></td>
                      <td><?php echo $data['subtotal']; ?></td> 
                    </tr>
                </tbody>
              <?php } ?>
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
        <a href="lihat_tagihan.php?tagihanid=<?php echo $_GET['tagihanid']; ?>"  class="btn btn-success"><i class="glyphicon glyphicon-arrow-left">&nbsp;Kembali</i></a>
      </div>
    </div>
  </div>
  </div>
</body>
</html>
<?php
    }
?>
 