<?php

include '../koneksi/crud.php';
$db = new crud;


$id_simpan_soal = $_GET['id_simpan_soal'];

$data = array(
    'id_simpan_soal'  => $id_simpan_soal,
    
);

$db->delete('user_soal_simpan',$data);

header("location:daftarsoal.php");



?>