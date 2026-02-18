<?php

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    
    $query = "SELECT v.*, s.ime AS naslovnica_ime, s.opis as slika_opis
              FROM vijest v
              LEFT JOIN slika s ON v.naslovnica_id = s.id
              WHERE v.id = $id AND v.arhivirano = 0
              LIMIT 1";

    $result = mysqli_query($MySQL, $query);

    if (!$row = mysqli_fetch_assoc($result)) {
        echo "<p>Vijest nije pronađena.</p>";
        exit;
    }

    
    $vrijeme = date("d.m.Y H:i", strtotime($row['vrijeme_unosa']));
    $vrijeme_promjene = date("d.m.Y H:i", strtotime($row['vrijeme_promjene']));
    $autor = htmlspecialchars($row['autor']);
    $naslov = htmlspecialchars($row['naslov']);
    $kratki_opis = htmlspecialchars($row['kratki_opis']);
    $tekst = nl2br(htmlspecialchars($row['text_vijesti']));
    $naslovnica = "img/" . htmlspecialchars($row['naslovnica_ime']);
    $slika_opis = htmlspecialchars($row['slika_opis']);
    ?>

    <h1 class="novostiDetaljiH1"><?php echo $naslov; ?></h1>
    <h3 class="novostiDetaljiH3">Autor: <?php echo $autor; ?> <?php echo $vrijeme; ?></h3>

    <div id="novosti_galerija">
        
        <figure id="naslovnica">
            <img src="<?php echo $naslovnica; ?>" alt="<?php echo $naslov; ?>" title="<?php echo $naslov; ?>">
            <figcaption><?php echo $slika_opis; ?></figcaption>
        </figure>

        <?php
        
        $galleryQuery = "SELECT s.ime AS slika_ime, s.opis 
                         FROM vijest_slika vs
                         JOIN slika s ON vs.slika_id = s.id
                         WHERE vs.vijest_id = $id";
        $galleryResult = mysqli_query($MySQL, $galleryQuery);

        $figureId = 1;
        while ($img = mysqli_fetch_assoc($galleryResult)) {
            $slikaPath = "img/" . htmlspecialchars($img['slika_ime']);
            $opis = htmlspecialchars($img['opis'] ?? '');
            echo '<figure id="' . $figureId . '">';
            echo '<img src="' . $slikaPath . '" alt="' . $naslov . '" title="' . $naslov . '">';
            echo '<figcaption>' . $opis . '</figcaption>';
            echo '</figure>';
            $figureId++;
        }
        ?>
    </div>

    <hr>

    <div class="novostiDetalji">
        <h2 class="novostiDescription"><?php echo $kratki_opis; ?></h2>
        <p class="detaljiTekst"><?php echo $tekst; ?></p>
        <?php if ($row['vrijeme_promjene'] !== $row['vrijeme_unosa']): ?>
            <p><em>Ažurirano: <time datetime="<?php echo date("Y-m-d\TH:i", strtotime($row['vrijeme_promjene'])); ?>">
            <?php echo $vrijeme_promjene; ?>
            </time></em></p>
        <?php endif; ?>        
        <p><a href="index.php?menu=3">Natrag na novosti</a></p>
    </div>

<?php
} else {
    echo '<h1 class="novostiNaslov">Najnovije iz svijeta glazbe i zabave</h1>';
    echo '<div class="novosti">';

    $query = "
        SELECT v.id, v.naslov, v.kratki_opis, v.vrijeme_unosa, s.ime AS slika_ime, s.opis
        FROM vijest v
        LEFT JOIN slika s ON v.naslovnica_id = s.id
        WHERE v.arhivirano = 0
        ORDER BY v.vrijeme_unosa DESC
    ";

    $result = mysqli_query($MySQL, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $newsId = $row['id'];
        $naslov = htmlspecialchars($row['naslov']);
        $kratkiOpis = htmlspecialchars($row['kratki_opis']);
        $vrijeme = date("d F Y", strtotime($row['vrijeme_unosa']));
        $slika = !empty($row['slika_ime']) ? 'img/' . $row['slika_ime'] : 'img/placeholder.jpg';

        echo '
        <a href="index.php?menu=3&id=' . $newsId . '">
            <img src="' . $slika . '" alt="' . $naslov . '" title="' . $naslov . '">
        </a>
        <h2><a href="index.php?menu=3&id=' . $newsId . '">' . $naslov . '</a></h2>
        <p>' . $kratkiOpis . ' <a href="index.php?menu=3&id=' . $newsId . '">Više ...</a></p>
        <p>
            <time datetime="' . date("Y-m-d\TH:i", strtotime($row['vrijeme_unosa'])) . '">
            ' . date("d.m.Y H:i", strtotime($row['vrijeme_unosa'])) . '
            </time>
        </p>        
        <hr>
        ';
    }

    echo '</div>';
}
?>
