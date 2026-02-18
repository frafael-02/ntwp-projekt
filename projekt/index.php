<?php
session_start();
$menu = isset($_GET['menu']) ? $_GET['menu'] : 1;
include ("php/dbconn.php");
?>
<!DOCTYPE HTML>
<html>
	<head>
        <link rel="stylesheet" href="style.css">
		<title>eBina</title>
		<meta http-equiv="content-type" content="text/html; charset=UTF-8">
		<meta name="description" content="Web stranica za svijet glazbenih koncerata">
		<meta name="keywords" content="koncerti, glazba, koncertni dnevnik, glazbeni događaji, live svirke, glazbene vijesti">
		<meta name="author" content="Filip Rafael">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
        <link rel="preload" as="image" href="img/banner.jpg">
	</head>
<body>
<header>
    <div class="banner">
        <h1>eBina</h1>
        <p>Glazba uživo. Tvoja priča.</p>
    </div>
    <nav>
        <ul>
            <li><a href="index.php?menu=1" <?php if($menu==1) echo 'class="active"'; ?>>Početna</a></li>
            <li><a href="index.php?menu=2" <?php if($menu==2) echo 'class="active"'; ?>>Nadolazeći koncerti</a></li>
            <li><a href="index.php?menu=3" <?php if($menu==3) echo 'class="active"'; ?>>Novosti</a></li>
             <?php if(isset($_SESSION['korisnik']['valid']) && $_SESSION['korisnik']['valid'] == true): ?>
            <li><a href="index.php?menu=4" <?php if($menu==4) echo 'class="active"'; ?>>Spremljeni koncerti</a></li>
            <?php endif; ?>
            <li><a href="index.php?menu=5" <?php if($menu==5) echo 'class="active"'; ?>>O nama</a></li>
            <li><a href="index.php?menu=6" <?php if($menu==6) echo 'class="active"'; ?>>Galerija</a></li>
            <li><a href="index.php?menu=7" <?php if($menu==7) echo 'class="active"'; ?>>Kontaktirajte nas</a></li>
              <?php if(isset($_SESSION['korisnik']['valid']) && $_SESSION['korisnik']['valid'] == true): ?>
                <li><a href="php/odjava.php">Odjava</a></li>
                <?php if(isset($_SESSION['korisnik']['admin_rola']) && $_SESSION['korisnik']['admin_rola'] == 1): ?>
                     <li><a href="index.php?menu=10" <?php if($menu==10) echo 'class="active"'; ?>>CMS</a></li>
                <?php endif; ?>
            <?php else: ?>
                <li><a href="index.php?menu=8" <?php if($menu==8) echo 'class="active"'; ?>>Registracija</a></li>
                <li><a href="index.php?menu=9" <?php if($menu==9) echo 'class="active"'; ?>>Prijava</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
<?php
switch($menu) {
    case 1:
        include("php/home.php");
        break;
    case 2:
        include("php/buducikoncerti.php");
        break;
    case 3:
        include("php/novosti.php");
        break;
    case 4:
        include("php/mojikoncerti.php");
        break;
    case 5:
        include("php/onama.php");
        break;
    case 6:
        include("php/galerija.php");
        break;
    case 7:
        include("php/kontakt.php");
        break;
    case 8:
        include("php/registracija.php");
        break;
    case 9:
        include("php/prijava.php");
        break;
    case 10:
        include("php/cms.php");
        break;
    default:
        include("php/home.php");
}
?>
</main>


<footer>
    <p>Copyright &copy; 2026 eBina. 
        <a href="https://github.com/frafael-02" target="_blank">
            <img src="img/github.png" alt="GitHub" title="GitHub">
        </a>
        <a href="https://www.facebook.com/" target="_blank">
            <img src="img/facebook.png" alt="Facebook" title="Facebook">
        </a>
        <a href="https://www.instagram.com/" target="_blank">
            <img src="img/instagram.png" alt="Instagram" title="Instagram">
        </a>
    </p>
</footer>


</body>
</html>