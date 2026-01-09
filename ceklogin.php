<?php
    session_start();
    include 'koneksi/crud.php';
    $db = new crud;

    $user_hp = $_POST['user_hp'];
    $user_password = $_POST['user_password'];

    //Cek Database User
    echo $cek_login = $db->countdata('user', "user_hp = '$user_hp' and user_password = '$user_password'");

    if($cek_login > 0){

        $user_id = $db->select('user','user_id',"user_hp = '$user_hp' and user_password = '$user_password'")->fetchColumn();

        $user_nama = $db->select('user','user_nama',"user_hp = '$user_hp' and user_password = '$user_password'")->fetchColumn();

        $_SESSION['user_id']    = $user_id;
        $_SESSION['user_hp']    = $user_hp;
		$_SESSION['user_nama']  = $user_nama;


        header("location:pages/index.php?m=Login Berhasil");
		
    }else{

        header("location:index.html?m=Aku Tidak Sesuai");

    }


?>