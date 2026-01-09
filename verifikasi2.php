<?php

    include 'koneksi/crud.php';

    $db = new crud;

    echo$user_nama  = ucwords(strtolower($_POST['user_nama']));
    echo$user_email  = $_POST['user_email'];
    echo$user_hp    = $_POST['user_hp'];
    echo$user_tempat_lahir    = ucwords(strtolower($_POST['user_tempat_lahir']));
    echo$user_tanggal_lahir    = $_POST['user_tanggal_lahir'];
    echo$user_password    = $_POST['user_password'];
    echo$user_password_2    = $_POST['user_password_2'];

    $permitted_chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    
    echo $suffix = substr(str_shuffle($permitted_chars), 0, 3);

    echo'<br>';

    echo $user_id = 'U'.substr(date('Y'),2,4).date('m').date('d').substr($user_tanggal_lahir,2,2).substr($user_tanggal_lahir,5,2).$suffix;

    

    if($user_password == $user_password_2){
        echo'Password sama';
        $data = array(
            'user_id'       => $user_id,
            'user_nama'     => $user_nama,
            'user_email'    => $user_email,
            'user_hp'       => $user_hp,
            'user_kategori' => 1,
            'user_tempat_lahir'    => $user_tempat_lahir,
            'user_tanggal_lahir'   => $user_tanggal_lahir,
            'user_password' => $user_password,
            'user_blok'     => 0
        );

        $db->insert('user', $data);

        header("location:index.html?m=Registrasi Berhasil");

    }else{
        echo'Password tidak sama';
        header("location:index.html?m=Ketik Ulang Password Tidak Sesuai");
    }
  
?>