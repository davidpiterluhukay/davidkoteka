<?php

function ambilobjek($objek_kategori_id){

    //include '../koneksi/crud.php';
    $db = new crud;
        
    $jum_objek_soal = $db->countdata('objek',"objek_kategori_id = '$objek_kategori_id'");
    $objek_ke = mt_rand(0, $jum_objek_soal-1);
    foreach($db->select('objek','*',"objek_kategori_id = '$objek_kategori_id'","objek_id","$objek_ke,1") as $objek){
        $objek_id    = $objek['objek_id'];
        $min         = $objek['min'];
        $max         = $objek['max'];
        $objek       = $objek['objek'];
    }
    return array('objek_id' => $objek_id, 'min' => $min, 'max' => $max, 'objek' => $objek );    
}


function ambilsubjek($subjek_kategori_id){

    //include '../koneksi/crud.php';
    $db = new crud;

    $jum_subjek_soal = $db->countdata('subjek',"subjek_kategori_id = '$subjek_kategori_id'");
    $subjek_ke = mt_rand(0, $jum_subjek_soal-1);

    foreach($db->select('subjek','*',"subjek_kategori_id = '$subjek_kategori_id'","subjek_id","$subjek_ke,1") as $subjek){
        $subjek_id   = $subjek['subjek_id'];
        $subjek  = $subjek['subjek'];
    }
    return array( 'subjek_id' => $subjek_id, 'subjek' => $subjek );
}


function ambilketerangan($keterangan_kategori_id){

    //include '../koneksi/crud.php';
    $db = new crud;

    $jum_keterangan_soal = $db->countdata('keterangan',"keterangan_kategori_id = '$keterangan_kategori_id'");
    $keterangan_ke = mt_rand(0, $jum_keterangan_soal-1);
    foreach($db->select('keterangan','*',"keterangan_kategori_id = '$keterangan_kategori_id'","keterangan_id","$keterangan_ke,1") as $keterangan){
        $keterangan_id   = $keterangan['keterangan_id'];
        $keterangan  = $keterangan['keterangan'];
    }   
    return array( 'keterangan_id' => $keterangan_id , 'keterangan' => $keterangan ); 
}


?>