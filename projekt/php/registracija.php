<?php


function generateUsername($ime, $prezime, $MySQL) {
    $base = strtolower(substr($ime, 0, 1) . $prezime);
    $username = $base;
    $i = 1;

    $query = "SELECT * FROM korisnik WHERE korisnicko_ime = '" . mysqli_real_escape_string($MySQL, $username) . "'";
    $result = mysqli_query($MySQL, $query);

    while (mysqli_num_rows($result) > 0) {
        $username = $base . $i;
        $i++;
        $query = "SELECT * FROM korisnik WHERE korisnicko_ime = '" . mysqli_real_escape_string($MySQL, $username) . "'";
        $result = mysqli_query($MySQL, $query);
    }

    return $username;
}

function generatePassword($length = 10) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}


	print '
	<div id="registracija">
	<h1>Registracija</h1>
	';
	
	if (!isset($_POST['_action_'])) {
		print '
		<form action="" id="registracija_forma" name="registracija_forma" method="POST">
			<input type="hidden" id="_action_" name="_action_" value="TRUE">
			
			<label for="ime">Ime *</label>
			<input type="text" id="ime" name="ime" placeholder="Vaše ime.." required>

			<label for="prezime">Prezime *</label>
			<input type="text" id="prezime" name="prezime" placeholder="Vaše prezime.." required>
				
			<label for="email">Elektronička pošta *</label>
			<input type="email" id="email" name="email" placeholder="Vaš e-mail.." required>

			<label for="datum_rodjenja">Datum rođenja *</label>
			<input type="date" id="datum_rodjenja" name="datum_rodjenja" required>
			
			<label for="username">Korisničko ime: * <small>(Korisničko ime mora sadržavati barem 5 i najviše 10 znakova)</small></label>
			<input type="text" id="username" name="username" pattern=".{5,10}" placeholder="Vaše korisničko ime.."><br>
			
									
			<label for="password">Lozinka: * <small>(Lozinka mora sadržavati barem 8 znakova)</small></label>
			<input type="password" id="password" name="password" placeholder="Vaša lozinka.." pattern=".{8,}">

			<label for="drzava">Država: </label>
			<select name="drzava" id="drzava">
				<option value="">Odaberite vašu državu</option>';
				$query  = "SELECT * FROM drzava";
				$result = @mysqli_query($MySQL, $query);
				while($row = @mysqli_fetch_array($result)) {
    				echo '<option value="' . $row['id'] . '">' . $row['iso_kod'] . ' - ' . $row['naziv'] . '</option>';
				}
			print '
			</select>

			<label for="grad">Grad</label>
			<input type="text" id="grad" name="grad" placeholder="Vaš grad..">

			<label for="ulica">Ulica</label>
			<input type="text" id="ulica" name="ulica" placeholder="Vaša ulica i broj..">

			<input type="submit" value="Registrirajte se	">
		</form>';
	}
	else if ($_POST['_action_'] == TRUE) {

	if (empty($_POST['username'])) {
    $_POST['username'] = generateUsername($_POST['ime'], $_POST['prezime'], $MySQL);
	
	}


	if (empty($_POST['password'])) {
    	$_POST['password'] = generatePassword(10);
    	$generatedPassword = $_POST['password'];
	} 
	else {
    	$generatedPassword = null;
	}
		
		$query  = "SELECT * FROM korisnik";
		$query .= " WHERE email='" .  $_POST['email'] . "'";
		$query .= " OR korisnicko_ime='" .  $_POST['username'] . "'";
		$result = @mysqli_query($MySQL, $query);
		$row = @mysqli_fetch_array($result, MYSQLI_ASSOC);
		
		if (!$row) {
			$pass_hash = password_hash($_POST['password'], PASSWORD_DEFAULT, ['cost' => 12]);
			
			$grad = !empty($_POST['grad']) ? "'" . mysqli_real_escape_string($MySQL, $_POST['grad']) . "'" : "NULL";
			$ulica = !empty($_POST['ulica']) ? "'" . mysqli_real_escape_string($MySQL, $_POST['ulica']) . "'" : "NULL";

			$datum_rodjenja = mysqli_real_escape_string($MySQL, $_POST['datum_rodjenja']);
			$query  = "INSERT INTO korisnik (ime, prezime, email, korisnicko_ime, lozinka, drzava_id, grad, ulica, datum_rodenja)";
			$query .= " VALUES (
    			'" . mysqli_real_escape_string($MySQL, $_POST['ime']) . "',
    			'" . mysqli_real_escape_string($MySQL, $_POST['prezime']) . "',
    			'" . mysqli_real_escape_string($MySQL, $_POST['email']) . "',
    			'" . mysqli_real_escape_string($MySQL, $_POST['username']) . "',
    			'" . $pass_hash . "',
    			'" . mysqli_real_escape_string($MySQL, $_POST['drzava']) . "',
    				$grad,
    				$ulica,
					'" . $datum_rodjenja . "')";			
			$result = @mysqli_query($MySQL, $query);

			if (!$result) {
    			echo "MySQL Error: " . mysqli_error($MySQL
			);
}
			
			echo '<p>' . ucfirst(strtolower($_POST['ime'])) . ' ' .  ucfirst(strtolower($_POST['prezime'])) . ', hvala Vam na registraciji. </p>
			<hr>';

			if ($generatedPassword) {
    			echo '<p>Vaše automatski generirane pristupne podatke:</p>';
    			echo '<ul>';
    			echo '<li>Korisničko ime: ' . $_POST['username'] . '</li>';
   				echo '<li>Lozinka: ' . $generatedPassword . '</li>';
    			echo '</ul>';
			}
		}
		else {
			echo '<p>Korisnik s ovim email-om ili korisničkim imenom već postoji!</p>';
		}
	}
	print '
	</div>';
?>