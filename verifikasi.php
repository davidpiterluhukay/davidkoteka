<?php

include 'koneksi/crud.php';
$db = new crud;

if(isset($_POST['user_nama']) && isset($_POST['user_hp'])){
    
    $user_tgl_lahir = $_POST['user_tgl_lahir'];
    if($user_tgl_lahir < 10){
        $user_tgl_lahir = '0'.$user_tgl_lahir;
    }
    $user_bln_lahir = $_POST['user_bln_lahir'];
    $user_thn_lahir = $_POST['user_thn_lahir'];

    $tanggal_lahir = $user_thn_lahir.'-'.$user_bln_lahir.'-'.$user_tgl_lahir;

    $jum_hp = $db->countdata('user',"user_hp = '{$_POST['user_hp']}'");
    $jum_email = $db->countdata('user',"user_email = '{$_POST['user_email']}'");
    $cek_data = $jum_hp + $jum_email;

?>

<!DOCTYPE html>
<html>
    <head>
        <title>ALP_DAVIDPIETER</title>
        <link href="assets/style.css" rel="stylesheet" />
        
    </head>
    <body>
        <div class="login">
            <form method="post" action="verifikasi2.php" >
                <input type="hidden" name="user_nama" value="<?php echo$_POST['user_nama'] ?>" />
                <input type="hidden" name="user_hp" value="<?php echo$_POST['user_hp'] ?>" />
                <input type="hidden" name="user_email" value="<?php echo$_POST['user_email'] ?>" />
                <input type="hidden" name="user_tanggal_lahir" value="<?php echo$tanggal_lahir ?>" />
                <input type="hidden" name="user_tempat_lahir" value="<?php echo$_POST['user_tempat_lahir'] ?>" />
                <h1>KoTeKa</h1>
                <p>
                    <div class="logo"></div>
                </p>
                
                <table>
                    <tr>
                        <td colspan="3">
                            <h4>
                                Hallow, <?php echo$_POST['user_nama']; ?>
                            </h4>
                            
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="3">
                            
                                <fieldset>
                                    <legend>Password</legend>
                                    <input type="password" name="user_password" placeholder=""  id="pass" />
                                </fieldset>
                                
                            
                        </td>
                        
                    </tr>
                    
                    <tr>
                        <td colspan="3">
                           
                                <fieldset>
                                    <legend>Ketik Ulang Password</legend>
                                    <input type="password" name="user_password_2" placeholder=""  id="pass2" />
                                </fieldset>
                                     
                           
                        </td>
                       
                    </tr>
                    <tr>
                        <td>
                            <?php if($cek_data == 0){ ?>
                                <p>
                                    <input type="submit" value="Daftarkan" name="kirim" id="login" />
                                </p>
                            <?php }else{  ?>
                                <p>
                                Email / No. Hp Sudah Terdaftar
                                </p>
                            <?php } ?>
                        </td>
                    </tr>
                   
                    
                </table>
                
               

            </form>

            <p>
                <a href="registrasi.html">
                    <button name="kirim" class="button" >Kembali</button>
                </a>
            </p>
            
        </div>

    </body>
    <script src="assets/login.js"></script>
</html>

<?php }else{
    header("location:registrasi.html");
} ?>