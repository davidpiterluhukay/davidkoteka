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
    <body class="bcg4">
        <div class="main">
            
                <table style="width:100%">
                    <tr>
                        <td>
                           
                        </td>
                        <td style="text-align:right">
                            <a href="daftarsoal.php">
                                <button name="daftar" class="button long_input biru" >Daftar Soal Tersimpan</button>
                            </a>
                            
                        </td>
                        <td style="text-align:right">
                            <a href="../ceklogout.php">
                                <button name="daftar" class="button short_input kuning" >Keluar</button>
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
                        <td colspan="3">
                            Soal Naratif
                            
                        </td>
                        <td colspan="2">
                            Penjelasan
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <div class="soal">
                                <h3 style="text-align:justify;">
                                    <?php echo$narasi_15; ?>
                                </h3>
                            </div>
                        </td>
                        <td colspan="2">
                            <div class="penjelasan" >
                                <div id="penjelasan" style="display:none;">
                                        <h5 style="text-align:justify;">
                                        <?php echo $ulasan; ?>
                                        <?php echo 'Jawab : '.fnumber_format($jawaban); ?>
                                        </h5>
                                </div>
                               
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="number" class="mini_input" id="jwb_user" style="width:90px;" name="jawab" placeholder="Jawaban"  />
                        </td>
                        <td>
                            <button name="jawaban" class="button middle_input hijau" id="jwb_cek" style="float:left;" >Jawab</button>

                            <div id = "benar" style="width: 30px; height: 30px; color: green; float:left;padding:5px;background-image: url('../assets/images/benar.png');background-size:cover; "></div>
                            <div id = "salah" style="width: 30px; height: 30px; color: red; float:left;padding:5px;background-image: url('../assets/images/salah.png');background-size:cover; "></div>

                        </td>
                        <td>
                            <button name="penjelasan" class="button middle_input ungu" id="buttonPenjelasan" >Penjelasan</button>
                        </td>
                        <td>
                            <a href="">
                                <button name="ganti" class="button middle_input orange" >Ganti</button>
                            </a>
                        </td>
                        <td>
                            <form method="post" action="simpansoal.php">
                                <input type="hidden" name="narasi_soal_kode" value="<?php echo$narasi_soal_kode; ?>" />
                                <input type="hidden" name="soal" value="<?php echo$narasi_15; ?>" />
                                <input type="hidden" name="ulasan" value="<?php echo$ulasan; ?>" />
                                <input type="hidden" id ="jwb_db" name="jawaban" value="<?php echo$jawaban; ?>" />
                                <input type="hidden" name="user_id" value="<?php echo$_SESSION['user_id'];  ?>" />
                                <input type="submit" name="daftar" class="button middle_input merah" value="Simpan" >
                            </form>
                            
                        </td>
                    </tr>
                </table>
           
        </div>
        <center>
            <p style="color:white;">Development By @David Pieter</p>
        </center>

    </body>
    <script src="assets/login.js"></script>
    <script>
        document.getElementById('buttonPenjelasan').onclick = function(){
            document.getElementById('penjelasan').style.display = "block";
        }

        let jwb_db = document.getElementById('jwb_db').value;
       
        document.getElementById('benar').style.display = "none";
        document.getElementById('salah').style.display = "none";

        

        document.getElementById('jwb_cek').onclick=function(){
             let jwb_user = document.getElementById('jwb_user').value;
             console.log(jwb_db);
             console.log("-");
             console.log(jwb_user);

             if(jwb_user == jwb_db){
                document.getElementById('benar').style.display = "block";
                document.getElementById('salah').style.display = "none";
             }else{
                document.getElementById('salah').style.display = "block";
                document.getElementById('benar').style.display = "none";
             }
        }


    </script>
</html>

<?php } ?>