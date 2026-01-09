<?php
session_start();

if(empty($_SESSION['user_id'])){
    header("location:../index.html?m=Session Anda Sudah Habis");
}else{

    include '../koneksi/crud.php';
    $db = new crud;
    include '../koneksi/konversi.php';
    include 'ambilsoal.php';

?>

<!DOCTYPE html>
<html>
    <head>
        <title>ALP_DAVIDPIETER</title>
        <link href="../assets/style.css" rel="stylesheet" />
        <link href="../assets/icon.css" rel="stylesheet" />
    </head>
    <body class="bcg5">
        <div class="main2">
            
                <table style="width:100%">
                    <tr>
                        <td>
                            <p style="text-align:left;line-height:-20px; font-weight:bold;font-size:20px;">KoTeKa</p>
                        </td>
                        <td style="text-align:right">
                            <a href="index.php">
                                <button name="daftar" class="button long_input biru" >Latihan Soal</button>
                            </a>
                            
                        </td>
                        <td style="text-align:right">
                            <a href="../ceklogout.php">
                                <button name="daftar" class="button middle_input kuning" >Keluar</button>
                            </a>
                            
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <span style="text-align:left;line-height:-20px;font-weight:bold;font-size:14px;">User : <?php echo $_SESSION['user_nama'];  ?></span>
                        </td>
                    </tr>
                </table>
                
                <hr>
                <table>
                    <tr>
                        <th style="width: 4px;" class="padding-8">No.</td>
                        <th style="width: 35%;" class="padding-8">Soal</td>
                        <th style="width: 40%;" class="padding-8">Penjelasan</td>
                        <th class="padding-8">Jawaban</td>
                        <th class="padding-8">Waktu Simpan</td>
                        <th class="padding-8">Hapus</td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <hr>
                        </td>
                    </tr>
                    <?php 
                    $no = 1;
                    foreach($db->select('user_soal_simpan','*',"user_id = '{$_SESSION['user_id']}'","waktu_simpan desc","0,30") as $list){ ?>
                    <tr style="border-bottom: 1px solid grey">
                        <td class="padding-8">
                            <?php echo$no; ?>
                        </td>
                        <td style="text-align:justify;" class="padding-8">
                            <?php echo$list['soal']; ?>
                        </td>
                        <td style="text-align:justify;" class="padding-8">
                            <?php echo$list['ulasan']; ?>
                        </td>
                        <td class="padding-8">
                            <?php echo fnumber_format($list['jawaban']); ?>
                        </td>
                        <td class="padding-8">
                            <?php echo datetoindo($list['waktu_simpan']); ?>
                        </td>
                        <td class="padding-8">
                            <a href="hapussoal.php?id_simpan_soal=<?php echo$list['id_simpan_soal']; ?>">
                                    <button name="kembali" class="button short_input merah" onclick="return confirm('Anda yakin akan menghapus soal ini?')" >Hapus</button>
                                </a>
                        </td>
                    </tr>
                    <?php $no++; }  ?>
                    <tr>
                        <td colspan="6">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                         <td>
                            
                        </td>
                        <td>
                           <a href="">
                                <a href="index.php">
                                    <button name="kembali" class="button middle_input orange" >Kembali</button>
                                </a>
                            </a>
                        </td>
                       
                        <td>
                            
                        </td>
                        <td>
                            
                        </td>
                        <td>
                            
                        </td>
                    </tr>
                </table>
           
        </div>

    </body>
    <script src="assets/login.js"></script>
   
</html>

<?php } ?>