<?php

include '../koneksi/crud.php';
$db = new crud;

$narasi_soal_kode = $_POST['narasi_soal_kode'];
$soal = $_POST['soal'];
$ulasan = $_POST['ulasan'];
$jawaban = $_POST['jawaban'];
$user_id = $_POST['user_id'];

$data = array(
    'narasi_soal_kode'  => $narasi_soal_kode,
    'soal'              => $soal,
    'ulasan'            => $ulasan,
    'jawaban'           => $jawaban,
    'user_id'           => $user_id
);

$db->insert('user_soal_simpan',$data);

header("location:daftarsoal.php");



?>