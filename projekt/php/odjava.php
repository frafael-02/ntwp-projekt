<?php

    define('__APP__', TRUE);

	session_start();
	
	unset($_POST);
	unset($_SESSION['korisnik']);
	unset($_SESSION['korisnik']['valid']);
	
	header("Location: ../index.php?menu=1");
	exit;
    ?>