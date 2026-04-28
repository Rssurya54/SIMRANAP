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
            $g8 = $mysqli->query("SELECT dl.*,lp.*, p.* FROM lab_pasien lp, dtl_lab dl, rawat r, pasien p WHERE p.no_rm=r.no_rm AND lp.no_rawat=r.no_rawat AND lp.lab_id=dl.lab_id and  r.no_rm=$id");
            $data = $g8->fetch_array();
                $Darah=explode(",",$data["darah"]);
                $Urin=explode(",",$data["urine"]);
                $Kd=explode(",",$data["kd"]);
                $Rontgen=explode(",",$data["rontgen"]);
                $tgl_lab = $data['tgl_lab'];
          }else{
            $id=0;
          } 
          $tgl_lahir = $data['tgl_lahir'];
          $rubah = date_format(date_create($tgl_lahir), 'Y');
          $thn_skrg = date('Y');
          $usia = $thn_skrg - $rubah;
          $tglsekarang = date('Y-m-d');
          $cek = $mysqli->query("SELECT * from petugas_medis where nip = '$_SESSION[nip]' ");
          $c = $cek->fetch_array();
        ?>
        <div class="row">
          <div class="">
            <div class="panel">
              <form class="form-horizontal">
                <table class="table table-bordered table-striped " align="center" width="90%"> 
                  <tr class="" >
                    <td colspan="2">No RM :<?php echo $data["no_rm"]; ?></td>
                  </tr>
                  <tr class="">
                    <td class="">Nama Pasien :<?php echo $data["nama_pasien"]; ?></td>
                    <td class="">Tanggal Lahir :<?php echo date('d F Y', strtotime($tgl_lahir)); ?></td>
                  </tr>
                  <tr class="">
                    <td class="">Nama KK :<?php echo $data["kpl_keluarga"]; ?></td>
                    <td class="">Jenis Kelamin :<?php if ($data['jenis_kelamin']=='L') { echo "Laki-laki";} else if ($data['jenis_kelamin']=='P'){ echo "Perempuan";} ?></td>
                  </tr>
                  <tr class="">
                      <td class="">Pekerjaan :<?php echo $data["pekerjaan"]; ?></td>
                      <td class="">Umur :<?php echo $usia ?></td>
                  </tr>
                  <tr class="">
                      <td class="">Alamat :<?php echo $data["alamat"]; ?></td>
                      <td class="">Agama :<?php echo $data["agama"]; ?></td>
                  </tr>
                </table>
              </form>
            </div>
            <div class="panel">
              <form class="form-horizontal">
                <table class="table table-bordered">
                  <tr class="form-group">
                    <input type="hidden" name="dtllab_id" value="<?php echo $data['dtllab_id']; ?>" />
                    <input name="idpasien" value="<?php echo $idpasien; ?>" type="hidden">
                  </tr>
                  <tr class="form-group">
                  <td class=""><label class="control-label" >Tanggal/ Jam</label></td>
                  <td  class="">
                    <input  type="datetime" class="form-control"  name="tgl_lab"  value="<?php echo date('d-m-Y / H:i:s', strtotime($tgl_lab)); ?>"disabled>
                  </td>
                </tr>
                <tr class="form-group">
                          <td colspan="2" style="text-align:center;"><label class="control-label" >Laboratorium</label></td>
                        </tr>
                        <tr class="form-group">
                          <td colspan="1"  style="text-align:center;"><label class="control-label" >Darah</label></td>
                          <td colspan="1" style="text-align:center;"><label class="control-label" >Urine</label></td>
                        </tr>
                        <tr class="form-group">
                          <td class=""> 
                            <input  type="checkbox"   name="darah[]"  value="HB" <?php if(in_array('HB',$Darah)){echo "checked=checked";}?> disabled> HB &nbsp;&nbsp;
                            <input  type="checkbox"   name="darah[]"  value="A1" <?php if(in_array('A1',$Darah)){echo "checked=checked";}?>  disabled> A1 &nbsp;&nbsp;
                            <input  type="checkbox"   name="darah[]"  value="KED" <?php if(in_array('KED',$Darah)){echo "checked=checked";}?> disabled> KED &nbsp;          
                            <input  type="checkbox"   name="darah[]"  value="Gold" <?php if(in_array('Gold',$Darah)){echo "checked=checked";}?> disabled> Gol darah
                            <input  type="checkbox"   name="darah[]"  value="Dif" <?php if(in_array('Dif',$Darah)){echo "checked=checked";}?> disabled> Dif Tel </br>
                            <input  type="checkbox"   name="darah[]"  value="AT" <?php if(in_array('AT',$Darah)){echo "checked=checked";}?> disabled> AT &nbsp;&nbsp;
                            <input  type="checkbox"   name="darah[]"  value="AE" <?php if(in_array('AE',$Darah)){echo "checked=checked";}?> disabled> AE &nbsp;&nbsp;
                            <input  type="checkbox"   name="darah[]"  value="HMT" <?php if(in_array('HMT',$Darah)){echo "checked=checked";}?> disabled> HMT &nbsp;
                            <input  type="checkbox"   name="darah[]"  value="Malaria" <?php if(in_array('Malaria',$Darah)){echo "checked=checked";}?> disabled> Malaria &nbsp;&nbsp;
                            <input  type="checkbox"   name="darah[]"  value="Widal" <?php if(in_array('Widal',$Darah)){echo "checked=checked";}?> disabled> Widal
                          </td>
                          <td class="">
                            <input  type="checkbox"   name="urine[]"  value="Strips Test" <?php if(in_array('Test',$Urin)){echo "checked=checked";}?> disabled> Strips Test &nbsp;&nbsp;
                            <input  type="checkbox"   name="urine[]"  value="Sedimen" <?php if(in_array('Sedimen',$Urin)){echo "checked=checked";}?> disabled> Sedimen &nbsp;&nbsp;
                            <input  type="checkbox"   name="urine[]"  value="PP Test" <?php if(in_array('PP Test',$Urin)){echo "checked=checked";}?> disabled> PP Test &nbsp;
                          </td>
                        </tr>
                        <tr class="form-group">
                          <td colspan="1"  style="text-align:center;"><label class="control-label" >Faeces</label></td>
                          <td colspan="1" style="text-align:center;"><label class="control-label" >Sputum</label></td>
                        </tr>
                        <tr class="form-group">
                          <td class="">
                            <input  type="checkbox"   name="faeces"  value="Rutin" <?=$data['faeces'] == 'Rutin' ? ' checked="checked"' : '';?> disabled>Rutin &nbsp;&nbsp;
                          </td>
                          <td class="">
                            <input  type="checkbox"   name="sputum"  value="Ziehl Nelson" <?=$data['sputum'] == 'Ziehl Nelson' ? ' checked="checked"' : '';?> disabled>Ziehl Nelson &nbsp;&nbsp;
                          </td>
                        </tr>
                        <tr class="form-group">
                          <td colspan="1"  style="text-align:center;"><label class="control-label" >Secret</label></td>
                          <td colspan="1" style="text-align:center;"><label class="control-label" >Kimia Darah</label></td>
                        </tr>
                        <tr class="form-group">
                          <td class="">
                            <input  type="checkbox"   name="secret"  value="Gram" <?=$data['secret'] == 'Gram' ? ' checked="checked"' : '';?>disabled>Gram &nbsp;&nbsp;
                          </td>
                          <td class=""> 
                            <input  type="checkbox"   name="kd[]"  value="Gula Puasa" <?php if(in_array('Gula Puasa',$Kd)){echo "checked=checked";}?> disabled> Gula Puasa 
                            <input  type="checkbox"   name="kd[]"  value="Gula 2 j PP" <?php if(in_array('Gula 2 j PP',$Kd)){echo "checked=checked";}?> disabled> Gula 2 j PP &nbsp;&nbsp; &nbsp;
                            <input  type="checkbox"   name="kd[]"  value="Kreatini" <?php if(in_array('Kreatini',$Kd)){echo "checked=checked";}?> disabled> Kreatini &nbsp;         
                            <input  type="checkbox"   name="kd[]"  value="Ureum" <?php if(in_array('Ureum',$Kd)){echo "checked=checked";}?> disabled> Ureum
                            <input  type="checkbox"   name="kd[]"  value="HBsAg" <?php if(in_array('HBsAg',$Kd)){echo "checked=checked";}?> disabled> HBsAg </br>
                            <input  type="checkbox"   name="kd[]"  value="Asam Urat" <?php if(in_array('Asam Urat',$Kd)){echo "checked=checked";}?> disabled> Asam Urat &nbsp;
                            <input  type="checkbox"   name="kd[]"  value="Gula Sewaktu" <?php if(in_array('Gula Sewaktu',$Kd)){echo "checked=checked";}?> disabled> Gula Sewaktu 
                            <input  type="checkbox"   name="kd[]"  value="Kolestrol" <?php if(in_array('Kolestrol',$Kd)){echo "checked=checked";}?> disabled> Kolestrol 
                            <input  type="checkbox"   name="kd[]"  value="HDL" <?php if(in_array('HDL',$Kd)){echo "checked=checked";}?> disabled> HDL &nbsp;&nbsp;
                            <input  type="checkbox"   name="kd[]"  value="LDL" <?php if(in_array('LDL',$Kd)){echo "checked=checked";}?> disabled> LDL </br>
                            <input  type="checkbox"   name="kd[]"  value="Trigliserida" <?php if(in_array('Trigliserida',$Kd)){echo "checked=checked";}?> disabled> Trigliserida &nbsp;
                            <input  type="checkbox"   name="kd[]"  value="GOT" <?php if(in_array('GOT',$Kd)){echo "checked=checked";}?> disabled> GOT &nbsp;&nbsp;
                            <input  type="checkbox"   name="kd[]"  value="GPT" <?php if(in_array('GPT',$Kd)){echo "checked=checked";}?> disabled> GPT &nbsp;&nbsp;
                            <input  type="checkbox"   name="kd[]"  value="GGT" <?php if(in_array('GGT',$Kd)){echo "checked=checked";}?> disabled> GGT &nbsp;&nbsp;
                            <input  type="checkbox"   name="kd[]"  value="ALT" <?php if(in_array('ALT',$Kd)){echo "checked=checked";}?> disabled> ALT &nbsp;
                            <input  type="checkbox"   name="kd[]"  value="Protein" <?php if(in_array('Protein',$Kd)){echo "checked=checked";}?> disabled> Protein </br>
                            <input  type="checkbox"   name="kd[]"  value="Bilirubin" <?php if(in_array('Bilirubin',$Kd)){echo "checked=checked";}?> disabled> Bilirubin
                          </td>
                        </tr>
                        <tr class="form-group">
                          <td class=""><label class=" control-label" >Lain lain</label></td>
                          <td></td>
                        </tr>
                        <tr class="form-group">
                          <td colspan="2" style="text-align:center;"><label class=" control-label" >Rontgen</label></td>
                        </tr>
                        <tr class="form-group">
                          <td colspan="2">
                            <input  type="checkbox"   name="rontgen[]"  value="Rontgen Thorax Anak" <?php if(in_array('Rontgen Thorax Anak',$Rontgen)){echo "checked=checked";}?> disabled> Rontgen Thorax Anak  </br>
                            <input  type="checkbox"   name="rontgen[]"  value="Rontgen Thorax Dewasa" <?php if(in_array('Rontgen Thorax Dewasa',$Rontgen)){echo "checked=checked";}?> disabled> Rontgen Thorax Dewasa  </br>
                            <input  type="checkbox"   name="rontgen[]"  value="Rontgen Tulang" <?php if(in_array('Rontgen Tulang',$Rontgen)){echo "checked=checked";}?> disabled> Rontgen Tulang  </br>
                            <input  type="checkbox"   name="rontgen[]"  value="Rontgen Dental" <?php if(in_array('Rontgen Dental',$Rontgen)){echo "checked=checked";}?> disabled> Rontgen Dental </br>
                          </td>
                        </tr>
                        <tr class="form-group">
                          <td colspan="2" style="text-align:center;"><label class=" control-label" >USG</label></td>
                        </tr>
                        <tr class="form-group">
                          <td colspan="2">
                            <input  type="checkbox"   name="usg"  value="USG" <?=$data['usg'] == 'USG' ? ' checked="checked"' : '';?>disabled>USG 
                          </td>
                        </tr>
                </table>
              </form>
            </div>
          </div>
        </div>          
    </div>
    <!-- <div class="row" style="margin-top:50px">
      <div class="col-md-9"></div>
      <div class="col-md-3" style="float:right">
        <div class="col-md-12" style="text-align:center">
          <strong>Sleman, <?php //echo date('d F Y', strtotime($tglsekarang)); ?></strong>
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