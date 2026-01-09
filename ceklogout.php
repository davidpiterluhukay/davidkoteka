<?php

	session_start();
	
	
	if (empty($_SESSION['user_id'])){
	
		header("location:index.html?pesan=Anda Belum Login.");
		
	} else {
	
		session_destroy();
		
		header("location:index.html?pesan=Anda Sudah Logout. Terima Kasih.");
	}

?>