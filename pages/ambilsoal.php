<?php


include 'get.php';


//Hitung Jumlah Model Soal
$jum_model_soal = $db->countdata('narasi_soal');

//Random Soal Ke
$angka = mt_rand(1, $jum_model_soal);
//$angka = 5;
$soal_ke =  $angka - 1;

//Ambil Narasi Soal
foreach($db->select('narasi_soal','*',"1","narasi_soal_kode","$soal_ke,1") as $soal){
    $narasi_soal_kode       = $soal['narasi_soal_kode'];
    $objek_kategori_id      = $soal['objek_kategori_id'];
    $subjek_kategori_id     = $soal['subjek_kategori_id'];
    $keterangan_kategori_id = $soal['keterangan_kategori_id'];
    $narasi_soal            = $soal['narasi_soal'];
}


    //Random dan Ambik Subjek, Objek dan Keterangan 

    $subjek_1 = ambilsubjek($subjek_kategori_id)['subjek'];
    $subjek_2 = ambilsubjek($subjek_kategori_id)['subjek'];
    $subjek_3 = ambilsubjek($subjek_kategori_id)['subjek'];

    $obj_1 = ambilobjek($objek_kategori_id);
    $objek_1 = $obj_1['objek'];
    $min_1   = $obj_1['min'];
    $max_1   = $obj_1['max'];

    $obj_2 = ambilobjek($objek_kategori_id);
    $objek_2 = $obj_2['objek'];
    $min_2   = $obj_2['min'];
    $max_2   = $obj_2['max'];

    $obj_3 = ambilobjek($objek_kategori_id);
    $objek_3 = $obj_3['objek'];
    $min_3   = $obj_3['min'];
    $max_3   = $obj_3['max'];

    $keterangan_1 = ambilketerangan($keterangan_kategori_id)['keterangan'];

    
    //Subsitusikan Subjek, Objek dan Keterangan 
    $narasi_1 = str_replace("SUBJEK_1", $subjek_1, $narasi_soal);
    $narasi_2 = str_replace("SUBJEK_2", $subjek_2, $narasi_1);
    $narasi_3 = str_replace("SUBJEK_3", $subjek_3, $narasi_2);
    $narasi_4 = str_replace("OBJEK_1", $objek_1, $narasi_3);
    $narasi_5 = str_replace("OBJEK_2", $objek_2, $narasi_4);
    $narasi_6 = str_replace("OBJEK_3", $objek_3, $narasi_5);
    $narasi_7 = str_replace("KET", $keterangan_1, $narasi_6);

    //Random dan Ambil Variabel
    $a = rand(1,5);
    $b = rand(1,5);
    $c = rand(3,7);
    $d = rand(3,7);
    $e = rand(1,7);
    $f = rand(1,7);

    //Subsitusikan Variabel
    $narasi_8 = str_replace(" A ", ' '.$a.' ', $narasi_7);
    $narasi_9 = str_replace(" B ", ' '.$b.' ', $narasi_8);
    $narasi_10 = str_replace(" C ", ' '.$c.' ', $narasi_9);
    $narasi_11 = str_replace(" D ", ' '.$d.' ', $narasi_10);
    $narasi_12 = str_replace(" E ", ' '.$e.' ', $narasi_11);
    $narasi_13 = str_replace(" F ", ' '.$f.' ', $narasi_12);
    
   

if($narasi_soal_kode == 'S251226001'){

    $harga_objek_1 = (rand($min_1, $max_1))*1000;
    $harga_objek_2 = (rand($min_2, $max_2))*1000;

    $x = ($a * $harga_objek_1) + ($b * $harga_objek_2);
    $y = ($c * $harga_objek_1) + ($d * $harga_objek_2);

    $x_str = 'Rp '.fnumber_format($x);
    $y_str = 'Rp '.fnumber_format($y);

    $narasi_14 = str_replace(" X ", ' '.$x_str.' ', $narasi_13);
    $narasi_15 = str_replace(" Y ", ' '.$y_str.' ', $narasi_14);

    $jawaban = ($e * $harga_objek_1) + ($f * $harga_objek_2);

    $ulasan_1 = "Persamaan 1 : <br>";
    $ulasan_2 = $a.'x + '.$b.'y = '.$x_str.'<br>';
    $ulasan_3 = "Persamaan 2 : <br>";
    $ulasan_4 = $c.'x + '.$d.'y = '.$y_str.'<br><br>';
    $ulasan_5 = "Dari kedua persamaan tersebut, dapat kamu eliminasi nilai x atau y sehingga didapat <br>";
    $ulasan_6 = "x = ".fnumber_format($harga_objek_1).' , ';
    $ulasan_7 = "y = ".fnumber_format($harga_objek_2);
    $ulasan_8 = "<br>Maka harga untuk ".$e." ".$objek_1." dan ".$f." ".$objek_2." adalah : <br>";
    $ulasan_9 = $e."x + ".$f."y = ".fnumber_format($jawaban);

    $ulasan = $ulasan_1.$ulasan_2.$ulasan_3.$ulasan_4.$ulasan_5.$ulasan_6.$ulasan_7.$ulasan_8.$ulasan_9.'<br><br>';

    
    //echo$narasi_15;

}else if($narasi_soal_kode == 'S251226002'){

    $harga_objek_1 = (rand($min_1, $max_1))*1000;
    $harga_objek_2 = (rand($min_2, $max_2))*1000;

    $x = ($a * $harga_objek_1) + ($b * $harga_objek_2);
    $y = ($c * $harga_objek_1) + ($d * $harga_objek_2);

    $x_str = 'Rp '.fnumber_format($x);
    $y_str = 'Rp '.fnumber_format($y);

    $narasi_14 = str_replace(" X ", ' '.$x_str.' ', $narasi_13);
    $narasi_15 = str_replace(" Y ", ' '.$y_str.' ', $narasi_14);

    $jawaban = abs($harga_objek_1 - $harga_objek_2);

    $ulasan_1 = "Persamaan 1 : <br>";
    $ulasan_2 = $a.'x + '.$b.'y = '.$x_str.'<br>';
    $ulasan_3 = "Persamaan 2 : <br>";
    $ulasan_4 = $c.'x + '.$d.'y = '.$y_str.'<br><br>';
    $ulasan_5 = "Dari kedua persamaan tersebut, dapat kamu eliminasi nilai x atau y sehingga didapat <br>";
    $ulasan_6 = "x = ".fnumber_format($harga_objek_1).' , ';
    $ulasan_7 = "y = ".fnumber_format($harga_objek_2);
    $ulasan_8 = "<br>Maka selisih harga antara kedua tiket adalah : <br>";
    $ulasan_9 = "|x - y| = ".fnumber_format($jawaban);

    $ulasan = $ulasan_1.$ulasan_2.$ulasan_3.$ulasan_4.$ulasan_5.$ulasan_6.$ulasan_7.$ulasan_8.$ulasan_9.'<br><br>';
 

    //echo$narasi_15;

}else if($narasi_soal_kode == 'S251226003'){

    $nilai_1 = rand(10,50);
    $nilai_2 = rand(3,20);

    $suhu_objek_1 = $nilai_1;
    $suhu_objek_2 = $nilai_1 + $nilai_2;

    $x = $nilai_2;
    $y = (2*$nilai_1) + $nilai_2;

    $x_str = ' '.fnumber_format($x);
    $y_str = ' '.fnumber_format($y);

    $narasi_14 = str_replace(" X ", ' '.$x_str.' ', $narasi_13);
    $narasi_15 = str_replace(" Y ", ' '.$y_str.' ', $narasi_14);

    $jawaban = $suhu_objek_1;

    $ulasan_1 = "Selisih suhu antara   ".$objek_2.' dan '.$objek_1.' adalah : <br>';
    $ulasan_2 = 'x - y = '.$x_str.'<br>';
    $ulasan_3 = "Jumlah suhu  ".$objek_1." dan ".$objek_2." adalah : <br>";
    $ulasan_4 = 'x + y = '.$y_str.'<br><br>';
    $ulasan_5 = "Dari kedua persamaan tersebut, dapat kamu eliminasi sehingga didapat suhu dari ".$objek_1." dan ".$objek_2." adalah sebagai berikut <br>";
    $ulasan_6 = "x = ".fnumber_format($suhu_objek_2).' dan ';
    $ulasan_7 = "y = ".fnumber_format($suhu_objek_1);
    $ulasan_8 = "<br><br>Maka suhu dari  ".$objek_1." adalah ";
    $ulasan_9 = fnumber_format($jawaban)."<br>";

    $ulasan = $ulasan_1.$ulasan_2.$ulasan_3.$ulasan_4.$ulasan_5.$ulasan_6.$ulasan_7.$ulasan_8.$ulasan_9.'<br><br>';
 

    //echo$narasi_15;
    
}else if($narasi_soal_kode == 'S251226004'){

    $umur_subjek_1 = rand(12,25);
    $selisih = rand(3,10);
    $umur_subjek_2 = $umur_subjek_1 - $selisih;

    $x = $selisih;
    $y = (2*$umur_subjek_1) - $selisih;

    $x_str = ' '.fnumber_format($x);
    $y_str = ' '.fnumber_format($y);

    $narasi_14 = str_replace(" X ", ' '.$x_str.' ', $narasi_13);
    $narasi_15 = str_replace(" Y ", ' '.$y_str.' ', $narasi_14);

    $jawaban = $umur_subjek_1 + $c;

    $ulasan_1 = "Selisih umur antara   ".$subjek_1.' dan '.$subjek_2.' adalah : <br>';
    $ulasan_2 = 'x - y = '.$x_str.'<br>';
    $ulasan_3 = "Sedangkan jumlah umur  ".$subjek_1." dan ".$subjek_2." adalah : <br>";
    $ulasan_4 = 'x + y = '.$y_str.'<br><br>';
    $ulasan_5 = "Dari kedua persamaan tersebut, dapat kamu eliminasi sehingga didapat umur ".$subjek_1." dan ".$subjek_2." adalah sebagai berikut <br>";
    $ulasan_6 = "x = ".fnumber_format($umur_subjek_1).' dan ';
    $ulasan_7 = "y = ".fnumber_format($umur_subjek_2);
    $ulasan_8 = "<br><br>Maka pada  ".$c." tahun kemudian umur ".$subjek_1." adalah ";
    $ulasan_9 = "x + ".$c." = ".fnumber_format($jawaban)." tahun<br>";

    $ulasan = $ulasan_1.$ulasan_2.$ulasan_3.$ulasan_4.$ulasan_5.$ulasan_6.$ulasan_7.$ulasan_8.$ulasan_9.'<br><br>';

    //echo$narasi_15;
    
}else if($narasi_soal_kode == 'S251226005'){

    $suku_1 = rand(20,50)*10000;
    $beda = rand(15,30)*1000;
    $n = rand(8,25);

    $x = $suku_1;
    $y = $beda;
    $z = $suku_1 + (($n - 1)*$beda);

    $x_str = ' '.fnumber_format($x);
    $y_str = ' '.fnumber_format($y);
    $z_str = ' '.fnumber_format($z);

    $narasi_14 = str_replace(" X ", ' '.$x_str.' ', $narasi_13);
    $narasi_15 = str_replace(" Y ", ' '.$y_str.' ', $narasi_14);
    $narasi_15 = str_replace(" Z ", ' '.$z_str.' ', $narasi_15);
    
    $jawaban = $n - 1;

    $ulasan_1 = "Kita dapat menggunakan formula barisan aritmatika untuk contoh kasuh ini dengan suku pertama u1 adalah  ".$x_str." <br>";
    $ulasan_2 = 'Sedangkan selisih (b) adalah penambahan tabungan dari '.$subjek_1.' yaitu sebesar '.$y_str.'<br><br>';
    $ulasan_3 = "suku ke n = un = u1 + (n - 1) x b = ".$z."<br>";
    $ulasan_4 = $z." = ".$x." + (n - 1) x ".$y;
    $ulasan_5 = "<br>Dengan memasukkan nilai dari un , u1 dan beda kita bisa mendapatkan nilai n <br>";
    $ulasan_6 = "n = ".$n;
    $ulasan_7 = "<br>Karena suku pertama tidak dihitung (bukan bagia dari jumlah bulan) maka lama menabung adalah : <br>";
    $ulasan_8 = "n - 1 = ".$jawaban;
    
    $ulasan = $ulasan_1.$ulasan_2.$ulasan_3.$ulasan_4.$ulasan_5.$ulasan_6.$ulasan_7.$ulasan_8.'<br><br>';

    //echo$narasi_15;
    
}

?>