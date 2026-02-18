<?php
$poruka_uspjeh = '';
$poruka_greska = '';

$drzave = [];

$sql = "SELECT id, naziv, iso_kod FROM drzava ORDER BY naziv ASC";
$result = mysqli_query($MySQL, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $drzave[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = trim($_POST['ime'] ?? '');
    $prezime = trim($_POST['prezime'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $drzava = trim($_POST['drzava'] ?? '');
    $poruka = trim($_POST['poruka'] ?? '');

    $to = 'info@ebina.hr';
    $subject = 'Kontakt poruka s web stranice';
    $body =
        "Ime: $ime\nPrezime: $prezime\nE-mail: $email\nDržava: $drzava\n\nPoruka:\n$poruka";

    $mailto = "mailto:" . rawurlencode($to)
        . "?subject=" . rawurlencode($subject)
        . "&body=" . rawurlencode($body);

    header("Location: $mailto");
    exit;
}
?>

<h1>Kontakt</h1>
<div id="contact">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2781.7890741539636!2d15.966758816056517!3d45.795453279106205!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4765d68b5d094979%3A0xda8bfa8459b67560!2sUl.+Vrbik+VIII%2C+10000%2C+Zagreb!5e0!3m2!1shr!2shr!4v1509296660756" 
        width="100%" height="400" frameborder="0" style="border:0" allowfullscreen>
    </iframe>

    <?php if ($poruka_uspjeh): ?>
        <p style="padding:10px; border:1px solid #2e7d32; background:#e8f5e9;">
            <?php echo htmlspecialchars($poruka_uspjeh); ?>
        </p>
    <?php endif; ?>

    <?php if ($poruka_greska): ?>
        <p style="padding:10px; border:1px solid #c62828; background:#ffebee;">
            <?php echo htmlspecialchars($poruka_greska); ?>
        </p>
    <?php endif; ?>

    <form id="contact_form" name="contact_form" method="POST" action="">
        <label for="ime">Ime *</label>
        <input type="text" id="ime" name="ime" placeholder="Vaše ime.." required
               value="<?php echo htmlspecialchars($ime ?? ''); ?>">

        <label for="prezime">Prezime *</label>
        <input type="text" id="prezime" name="prezime" placeholder="Vaše prezime.." required
               value="<?php echo htmlspecialchars($prezime ?? ''); ?>">

        <label for="email">E-mail *</label>
        <input type="email" id="email" name="email" placeholder="Vaš e-mail.." required
               value="<?php echo htmlspecialchars($email ?? ''); ?>">

        <label for="drzava">Država</label>
            <select id="drzava" name="drzava">
            <option value="">Odaberite</option>

        <?php foreach ($drzave as $d): ?>
            <option value="<?php echo htmlspecialchars($d['naziv']); ?>"
                <?php echo (($drzava ?? '') === $d['naziv']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($d['naziv']); ?>
            </option>
        <?php endforeach; ?>
        </select>

        <label for="poruka">Poruka *</label>
        <textarea id="poruka" name="poruka" placeholder="Napišite nešto.." style="height:200px"><?php
            echo htmlspecialchars($tekst ?? '');
        ?></textarea>

        <input type="submit" name="contact_submit" value="Pošalji">
    </form>
</div>