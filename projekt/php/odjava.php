<?php
	# Stop Hacking attempt
    define('__APP__', TRUE);

	# Start session
	session_start();
	
	
	unset($_POST);
	unset($_SESSION['korisnik']);

	
	header("Location: ../index.php?menu=1");
	exit;
    ?>