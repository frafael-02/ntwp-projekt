<?php

$korisnik_id = $_SESSION['korisnik']['id'] ?? 0;
if (!$korisnik_id) {
    header("Location: index.php?menu=2");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $koncert_id = (int)($_POST['koncert_id'] ?? 0);

    if (isset($_POST['action']) && $_POST['action'] === 'remove') {
        $delSql = "DELETE FROM korisnik_koncert 
                   WHERE korisnik_id = $korisnik_id 
                   AND koncert_id = $koncert_id";
        mysqli_query($MySQL, $delSql);

    } elseif (isset($_POST['action']) && $_POST['action'] === 'ocjena') {
        $ocjena = (int)($_POST['ocjena'] ?? 0);
        if ($ocjena >= 0 && $ocjena <= 5) {
            $updSql = "UPDATE korisnik_koncert 
                       SET ocjena = $ocjena 
                       WHERE korisnik_id = $korisnik_id 
                       AND koncert_id = $koncert_id";
            mysqli_query($MySQL, $updSql);
        }
    }

    header("Location: index.php?menu=4");
    exit;
}

$sql = "
SELECT 
    k.id,
    k.vrijeme,
    k.lokacija,
    k.rasprodan,
    k.opis,
    z.naziv AS zanr,
    k.izvodac_id,
    kk.ocjena
FROM koncert k
JOIN korisnik_koncert kk ON kk.koncert_id = k.id AND kk.korisnik_id = $korisnik_id
LEFT JOIN zanr z ON k.zanr_id = z.id
ORDER BY k.vrijeme ASC
";

$result = mysqli_query($MySQL, $sql);
?>

<div class="koncertiContainer">
    <h1>Spremljeno</h1>

    <?php if (mysqli_num_rows($result) === 0): ?>
        <p>Nemate spremljenih koncerata.</p>
    <?php else: ?>
        <table class="koncertiTable">
            <thead>
                <tr>
                    <th>Datum</th>
                    <th>Lokacija</th>
                    <th>Žanr</th>
                    <th>Izvođač</th>
                    <th>Status</th>
                    <th>Opis</th>
                    <th>Ocjena</th>
                    <th>Akcija</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo date("d.m.Y H:i", strtotime($row['vrijeme'])); ?></td>
                        <td><?php echo htmlspecialchars($row['lokacija']); ?></td>
                        <td><?php echo htmlspecialchars($row['zanr']); ?></td>
                         <td><?php echo htmlspecialchars($row['izvodac_id']); ?></td>
                        <td class="<?php echo $row['rasprodan'] ? 'rasprodan' : 'dostupno'; ?>">
                            <?php echo $row['rasprodan'] ? 'Rasprodano' : 'Dostupno'; ?>
                        </td>
                        <td class="opisCell"><?php echo nl2br(htmlspecialchars($row['opis'])); ?></td>
                        <td>
                            <form method="POST" style="display:flex; gap:0.3em; align-items:center;">
                                <input type="hidden" name="koncert_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="action" value="ocjena">
                                <select name="ocjena" class="ocjenaSelect" onchange="this.form.submit()">
                                    <?php for($i=0;$i<=5;$i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($row['ocjena']==$i)?'selected':''; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </form>
                        </td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="koncert_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="action" value="remove">
                                <button type="submit" class="koncert-btn remove">Ukloni</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
