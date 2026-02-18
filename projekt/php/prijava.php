<?php

print '<div id="registracija">
<h1>Prijava</h1>';

if (!isset($_POST['_action_'])) {

    print '<form action="" id="registracija_forma" method="POST">
        <input type="hidden" name="_action_" value="TRUE">

        <label for="username_or_email">Korisničko ime ili email</label>
        <input type="text" name="username_or_email" id="username_or_email" placeholder="Unesite korisničko ime ili email" required>

        <label for="password">Lozinka</label>
        <input type="password" name="password" id="password" placeholder="Unesite lozinku" required>

        <input type="submit" value="Prijavi se">
    </form>';

} else if ($_POST['_action_'] == TRUE) {

    $username_or_email = mysqli_real_escape_string($MySQL, $_POST['username_or_email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM korisnik 
              WHERE korisnicko_ime='$username_or_email' 
              OR email='$username_or_email' 
              LIMIT 1";
    $result = mysqli_query($MySQL, $query);

    if ($row = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $row['lozinka'])) {

            if($row['suspendiran'] == 0) {
                $_SESSION['korisnik']['valid'] = 'true';
			$_SESSION['korisnik']['id'] = $row['id'];
			$_SESSION['korisnik']['ime'] = $row['ime'];
			$_SESSION['korisnik']['prezime'] = $row['prezime'];
            $_SESSION['korisnik']['drzava_id'] = $row['drzava_id'];
            $_SESSION['korisnik']['korisnicko_ime'] = $row['korisnicko_ime'];
            $_SESSION['korisnik']['email'] = $row['email'];
            $_SESSION['korisnik']['admin_rola'] = $row['admin_rola'];

            header("Location: index.php?menu=1");
            exit;
            }
            else {
            unset($_SESSION['korisnik']);
            echo '<p>Korisnik je trenutno suspendiran.</p>';
            }

        } else {
            unset($_SESSION['korisnik']);
            echo '<p>Lozinka nije točna. Pokušajte ponovno.</p>';
        }

    } else {
        unset($_SESSION['korisnik']);
        echo '<p>Korisnik s ovim korisničkim imenom ili email-om ne postoji.</p>';
    }
}

print '</div>';
?>
