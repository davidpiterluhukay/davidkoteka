<?php

function datetoindo($date) { // fungsi atau method untuk mengubah tanggal ke format indonesia
   // variabel BulanIndo merupakan variabel array yang menyimpan nama-nama bulan
        // $BulanIndo = array("Januari", "Februari", "Maret",
                           // "April", "Mei", "Juni",
                           // "Juli", "Agustus", "September",
                           // "Oktober", "November", "Desember");
						   
		$BulanIndo = array("-","Jan", "Feb", "Mar",
                           "Apr", "Mei", "Jun",
                           "Jul", "Ags", "Sep",
                           "Okt", "Nov", "Des");
    
        $tahun = substr($date, 0, 4); // memisahkan format tahun menggunakan substring
        $bulan = substr($date, 5, 2); // memisahkan format bulan menggunakan substring
        $tgl   = substr($date, 8, 2); // memisahkan format tanggal menggunakan substring
        
        // $result = $tgl . " " . $BulanIndo[(int)$bulan-1] . " ". $tahun;
        $result = $tgl . " " . $BulanIndo[(int)$bulan] . " ". $tahun;
        
		return $result;
	}
	
	function datetoindofull($date) { // fungsi atau method untuk mengubah tanggal ke format indonesia
   // variabel BulanIndo merupakan variabel array yang menyimpan nama-nama bulan
        $BulanIndo = array("-","Januari", "Februari", "Maret",
                           "April", "Mei", "Juni",
                           "Juli", "Agustus", "September",
                           "Oktober", "November", "Desember");
						   
		// $BulanIndo = array("-","Jan", "Feb", "Mar",
                           // "Apr", "Mei", "Jun",
                           // "Jul", "Ags", "Sep",
                           // "Okt", "Nov", "Des");
    
        $tahun = substr($date, 0, 4); // memisahkan format tahun menggunakan substring
        $bulan = substr($date, 5, 2); // memisahkan format bulan menggunakan substring
        $tgl   = substr($date, 8, 2); // memisahkan format tanggal menggunakan substring
        
        // $result = $tgl . " " . $BulanIndo[(int)$bulan-1] . " ". $tahun;
        $result = $tgl . " " . $BulanIndo[(int)$bulan] . " ". $tahun;
        
		return $result;
	}
	
	function fnumber_format($number, $decimals=0, $dec_point=',', $thousands_sep='.') {
	
        if (($number * pow(10 , $decimals + 1) % 10 ) == 5)  //if next not significant digit is 5
            $number -= pow(10 , -($decimals+1));

        return number_format($number, $decimals, $dec_point, $thousands_sep);
	}
	
	function terbilang($satuan){  
		$huruf = array ("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh","Sebelas");  
		if ($satuan < 12)  
			return " ".$huruf[$satuan];  
		elseif ($satuan < 20)  
			return Terbilang($satuan - 10)." Belas";  
		elseif ($satuan < 100)  
			return Terbilang($satuan / 10)." Puluh".  
			Terbilang($satuan % 10);  
		elseif ($satuan < 200)  
			return "Seratus".Terbilang($satuan - 100);  
		elseif ($satuan < 1000)  
			return Terbilang($satuan / 100)." Ratus".  
			Terbilang($satuan % 100);  
		elseif ($satuan < 2000)  
			return "Seribu".Terbilang($satuan - 1000);   
		elseif ($satuan < 1000000)  
			return Terbilang($satuan / 1000)." Ribu".  
			Terbilang($satuan % 1000);   
		elseif ($satuan < 1000000000)  
			return Terbilang($satuan / 1000000)." Juta".  
			Terbilang($satuan % 1000000);   
		elseif ($satuan >= 1000000000)  
			echo "Angka Terlalu Besar"; 
	}

?>