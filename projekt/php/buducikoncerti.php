<?php

$korisnik_id = $_SESSION['korisnik']['id'] ?? 0;

$sql = "
SELECT 
    k.id,
    k.vrijeme,
    k.lokacija,
    k.rasprodan,
    k.opis,
    z.naziv AS zanr,
    k.izvodac_id,
    kk.korisnik_id AS spremljen
FROM koncert k
LEFT JOIN zanr z ON k.zanr_id = z.id
LEFT JOIN korisnik_koncert kk 
    ON kk.koncert_id = k.id AND kk.korisnik_id = $korisnik_id
WHERE k.vrijeme > NOW()
ORDER BY k.vrijeme ASC
";

$result = mysqli_query($MySQL, $sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['koncert_id']) && $korisnik_id) {

    $koncert_id = (int)$_POST['koncert_id'];

    $checkSql = "SELECT 1 FROM korisnik_koncert 
                 WHERE korisnik_id = $korisnik_id 
                 AND koncert_id = $koncert_id";
    $checkRes = mysqli_query($MySQL, $checkSql);

    if (mysqli_num_rows($checkRes) > 0) {
        $delSql = "DELETE FROM korisnik_koncert 
                   WHERE korisnik_id = $korisnik_id 
                   AND koncert_id = $koncert_id";
        mysqli_query($MySQL, $delSql);
    } else {
        $insSql = "INSERT INTO korisnik_koncert (korisnik_id, koncert_id, ocjena)
                   VALUES ($korisnik_id, $koncert_id, 0)";
        mysqli_query($MySQL, $insSql);
    }

    header("Location: index.php?menu=2");
    exit;
}
?>

<div class="koncertiContainer">
    <h1>Koncerti</h1>

    <table class="koncertiTable">
        <thead>
            <tr>
                <th>Datum</th>
                <th>Lokacija</th>
                <th>Žanr</th>
                <th>Izvođač</th>
                <th>Status</th>
                <th>Opis</th>
                <?php if (isset($_SESSION['korisnik']['id'])): ?>
                    <th>Akcija</th>
                <?php endif; ?>
            </tr>
        </thead>
       <tbody>
    <?php while($row = mysqli_fetch_assoc($result)):

    $isSaved = $row['spremljen'] != null;
    ?>
    <tr>
        <td>
            <?php echo date("d.m.Y H:i", strtotime($row['vrijeme'])); ?>
        </td>

        <td><?php echo htmlspecialchars($row['lokacija']); ?></td>

        <td><?php echo htmlspecialchars($row['zanr']); ?></td>

        <td><?php echo htmlspecialchars($row['izvodac_id']); ?></td>

        <td class="<?php echo $row['rasprodan'] ? 'rasprodan' : 'dostupno'; ?>">
            <?php echo $row['rasprodan'] ? 'Rasprodano' : 'Dostupno'; ?>
        </td>

        <td class="opisCell">
            <?php echo nl2br(htmlspecialchars($row['opis'])); ?>
        </td>

        <?php if (isset($_SESSION['korisnik']['id'])): ?>
        <td class="akcijaCell">
            <form method="POST" action="">
                <input type="hidden" name="koncert_id" value="<?php echo $row['id']; ?>">
                <button type="submit" class="koncert-btn <?php echo $isSaved ? 'remove' : 'add'; ?>">
                    <?php echo $isSaved ? 'Ukloni' : 'Spremi'; ?>
                </button>
            </form>
        </td>
        <?php endif; ?>

        </tr>
    <?php endwhile; ?>
        </tbody>
    </table>
</div>