<?php

if (!isset($_SESSION['korisnik']['admin_rola']) || $_SESSION['korisnik']['admin_rola'] != 1) {
    echo '<p>Nemate ovlasti za pristup CMS-u.</p>';
    return;
}

$tab = $_GET['tab'] ?? 'vijesti';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entity'], $_POST['action'])) {

    $entity = $_POST['entity'];
    $action = $_POST['action'];
    $id = (int)($_POST['id'] ?? 0);

    if ($entity === 'vijesti') {
        $naslov = mysqli_real_escape_string($MySQL, $_POST['naslov'] ?? '');
        $autor = mysqli_real_escape_string($MySQL, $_POST['autor'] ?? '');
        $kratki_opis = mysqli_real_escape_string($MySQL, $_POST['kratki_opis'] ?? '');
        $text_vijesti = mysqli_real_escape_string($MySQL, $_POST['text_vijesti'] ?? '');
        $arhivirano = isset($_POST['arhivirano']) ? 1 : 0;

        if ($action === 'add') {
            mysqli_query($MySQL, "
                INSERT INTO vijest (autor, naslov, kratki_opis, text_vijesti, arhivirano)
                VALUES ('$autor', '$naslov', '$kratki_opis', '$text_vijesti', $arhivirano)
            ");

            $vijest_id = (int)mysqli_insert_id($MySQL);

            $uploadDir = __DIR__ . '/../img/'; 
            if (isset($_FILES['naslovnica']) && $_FILES['naslovnica']['error'] === UPLOAD_ERR_OK && $_FILES['naslovnica']['name'] !== '') {

                $ext = strtolower(strrchr($_FILES['naslovnica']['name'], '.'));
                $allowed = ['.jpg', '.jpeg', '.png', '.gif', '.webp'];

                if (in_array($ext, $allowed, true)) {

                    $filename = $vijest_id . '-' . rand(1, 100) . $ext;
                    $destPath = $uploadDir . $filename;

                    if (move_uploaded_file($_FILES['naslovnica']['tmp_name'], $destPath)) {

                        $ime = mysqli_real_escape_string($MySQL, $filename);
                        $opis = mysqli_real_escape_string($MySQL, 'Naslovnica vijesti');

                        mysqli_query($MySQL, "
                        INSERT INTO slika (ime, opis)
                        VALUES ('$ime', '$opis')
                        ");

                    $slika_id = (int)mysqli_insert_id($MySQL);

                    mysqli_query($MySQL, "
                        UPDATE vijest
                        SET naslovnica_id = $slika_id
                        WHERE id = $vijest_id");
                }
            }
    }
    
            if (isset($_FILES['galerija']) && isset($_FILES['galerija']['name']) && is_array($_FILES['galerija']['name'])) {

                $count = count($_FILES['galerija']['name']);
            

                for ($i = 0; $i < $count; $i++) {

                    if ($_FILES['galerija']['error'][$i] !== UPLOAD_ERR_OK || $_FILES['galerija']['name'][$i] === '') {
                    continue;
                }

                $ext = strtolower(strrchr($_FILES['galerija']['name'][$i], '.'));
                $allowed = ['.jpg', '.jpeg', '.png', '.gif', '.webp'];

                    if (!in_array($ext, $allowed, true)) {
                    continue;
                    }

                $filename = $vijest_id . '-gal-' . ($i + 1) . '-' . rand(1, 100) . $ext;
                $destPath = $uploadDir . $filename;

                if (!move_uploaded_file($_FILES['galerija']['tmp_name'][$i], $destPath)) {
                    continue;
                }

                $ime = mysqli_real_escape_string($MySQL, $filename);
                $opis = mysqli_real_escape_string($MySQL, 'Slika vijesti');

                mysqli_query($MySQL, "
                    INSERT INTO slika (ime, opis)
                    VALUES ('$ime', '$opis')
                ");

                $slika_id = (int)mysqli_insert_id($MySQL);

                 mysqli_query($MySQL, "
                    INSERT INTO vijest_slika (vijest_id, slika_id)
                    VALUES ($vijest_id, $slika_id)
                ");
    }
}

        } elseif ($action === 'edit' && $id) {
            mysqli_query($MySQL, "
                UPDATE vijest
                SET autor='$autor', naslov='$naslov', kratki_opis='$kratki_opis', text_vijesti='$text_vijesti', arhivirano=$arhivirano
                WHERE id=$id
            ");

            $vijest_id = $id;

            $uploadDir = __DIR__ . '/../img/'; 
            if (isset($_FILES['naslovnica']) && $_FILES['naslovnica']['error'] === UPLOAD_ERR_OK && $_FILES['naslovnica']['name'] !== '') {

                $ext = strtolower(strrchr($_FILES['naslovnica']['name'], '.'));
                $allowed = ['.jpg', '.jpeg', '.png', '.gif', '.webp'];

                if (in_array($ext, $allowed, true)) {

            
                    $filename = $vijest_id . '-' . rand(1, 100) . $ext;
                    $destPath = $uploadDir . $filename;

                    if (move_uploaded_file($_FILES['naslovnica']['tmp_name'], $destPath)) {

                        $ime = mysqli_real_escape_string($MySQL, $filename);
                        $opis = mysqli_real_escape_string($MySQL, 'Naslovnica vijesti');

                        mysqli_query($MySQL, "
                        INSERT INTO slika (ime, opis)
                        VALUES ('$ime', '$opis')
                        ");

                    $slika_id = (int)mysqli_insert_id($MySQL);

                    mysqli_query($MySQL, "
                        UPDATE vijest
                        SET naslovnica_id = $slika_id
                        WHERE id = $vijest_id");
                }
            }
    }
    
            if (isset($_FILES['galerija']) && isset($_FILES['galerija']['name']) && is_array($_FILES['galerija']['name'])) {

                $count = count($_FILES['galerija']['name']);
            

                for ($i = 0; $i < $count; $i++) {

                    if ($_FILES['galerija']['error'][$i] !== UPLOAD_ERR_OK || $_FILES['galerija']['name'][$i] === '') {
                    continue;
                }

                $ext = strtolower(strrchr($_FILES['galerija']['name'][$i], '.'));
                $allowed = ['.jpg', '.jpeg', '.png', '.gif', '.webp'];

                    if (!in_array($ext, $allowed, true)) {
                    continue;
                    }

                $filename = $vijest_id . '-gal-' . ($i + 1) . '-' . rand(1, 100) . $ext;
                $destPath = $uploadDir . $filename;

                if (!move_uploaded_file($_FILES['galerija']['tmp_name'][$i], $destPath)) {
                    continue;
                }

                $ime = mysqli_real_escape_string($MySQL, $filename);
                $opis = mysqli_real_escape_string($MySQL, 'Slika vijesti');


                mysqli_query($MySQL, "DELETE FROM vijest_slika WHERE vijest_id=$id");


                mysqli_query($MySQL, "
                    INSERT INTO slika (ime, opis)
                    VALUES ('$ime', '$opis')
                ");

                $slika_id = (int)mysqli_insert_id($MySQL);

                 mysqli_query($MySQL, "
                    INSERT INTO vijest_slika (vijest_id, slika_id)
                    VALUES ($vijest_id, $slika_id)
                ");
        }
    }
        } elseif ($action === 'delete' && $id) {
            mysqli_query($MySQL, "DELETE FROM vijest_slika WHERE vijest_id=$id");
            mysqli_query($MySQL, "DELETE FROM vijest WHERE id=$id");
        }
    }

    if ($entity === 'koncerti') {
        $vrijeme = mysqli_real_escape_string($MySQL, $_POST['vrijeme'] ?? '');
        $drzava_id = (int)($_POST['drzava_id'] ?? 0);
        $lokacija = mysqli_real_escape_string($MySQL, $_POST['lokacija'] ?? '');
        $opis = mysqli_real_escape_string($MySQL, $_POST['opis'] ?? '');
        $zanr_id = (int)($_POST['zanr_id'] ?? 0);
        $izvodac_id = mysqli_real_escape_string($MySQL, $_POST['izvodac_id'] ?? '');
        $rasprodan = isset($_POST['rasprodan']) ? 1 : 0;

        if ($action === 'add') {
            mysqli_query($MySQL, "
                INSERT INTO koncert (vrijeme, drzava_id, lokacija, rasprodan, opis, zanr_id, izvodac_id)
                VALUES ('$vrijeme', $drzava_id, '$lokacija', $rasprodan, '$opis', $zanr_id, '$izvodac_id')
            ");
        } elseif ($action === 'edit' && $id) {
            mysqli_query($MySQL, "
                UPDATE koncert
                SET vrijeme='$vrijeme', drzava_id=$drzava_id, lokacija='$lokacija', rasprodan=$rasprodan, opis='$opis', zanr_id=$zanr_id, izvodac_id='$izvodac_id'
                 WHERE id=$id
            ");
        } elseif ($action === 'delete' && $id) {
            mysqli_query($MySQL, "DELETE FROM korisnik_koncert WHERE koncert_id=$id");
            mysqli_query($MySQL, "DELETE FROM koncert WHERE id=$id");
        }
    }

    if ($entity === 'zanr' || $entity === 'drzava') {
        $naziv = mysqli_real_escape_string($MySQL, $_POST['naziv'] ?? '');

        if ($action === 'add') {
            mysqli_query($MySQL, "INSERT INTO $entity (naziv) VALUES ('$naziv')");
        } elseif ($action === 'edit' && $id) {
            mysqli_query($MySQL, "UPDATE $entity SET naziv='$naziv' WHERE id=$id");
        } elseif ($action === 'delete' && $id) {

            if($entity === 'zanr') {
            mysqli_query($MySQL, "UPDATE koncert SET zanr_id = NULL WHERE zanr_id=$id");
            mysqli_query($MySQL, "DELETE FROM $entity WHERE id=$id");
            }
            else {
                   $q1 = mysqli_query($MySQL, "SELECT COUNT(*) AS cnt FROM korisnik WHERE drzava_id = $id");
                   $c1 = (int)(mysqli_fetch_assoc($q1)['cnt'] ?? 0);
                   $q2 = mysqli_query($MySQL, "SELECT COUNT(*) AS cnt FROM koncert WHERE drzava_id = $id");
                   $c2 = (int)(mysqli_fetch_assoc($q2)['cnt'] ?? 0);
                    if ($c1 > 0 || $c2 > 0) {
                    $_SESSION['cms_msg'] = "Ne mogu obrisati državu: korisnik i/ili koncert je ima odabranu.";
                    }
                    else {
                          mysqli_query($MySQL, "DELETE FROM drzava WHERE id = $id");
                    }
            }
        }
    }

    if ($entity === 'korisnik') {
        $korisnicko_ime = mysqli_real_escape_string($MySQL, $_POST['korisnicko_ime'] ?? '');
        $ime            = mysqli_real_escape_string($MySQL, $_POST['ime'] ?? '');
        $prezime         = mysqli_real_escape_string($MySQL, $_POST['prezime'] ?? '');
        $email           = mysqli_real_escape_string($MySQL, $_POST['email'] ?? '');
        $drzava_id       = (int)($_POST['drzava_id'] ?? 0);
        $grad            = mysqli_real_escape_string($MySQL, $_POST['grad'] ?? '');
        $ulica           = mysqli_real_escape_string($MySQL, $_POST['ulica'] ?? '');
        $datum_rodenja  = trim($_POST['datum_rodenja'] ?? '');
        
        if (($action === 'deactivate' || $action === 'activate') && $id) {

        $aktivanNovo =  $action === 'deactivate' ? 1 : 0;

        mysqli_query($MySQL, "
            UPDATE korisnik
            SET suspendiran = $aktivanNovo
            WHERE id = $id
        ");
    }

        if ($action === 'edit' && $id) {
            $aktivan = isset($_POST['aktivan']) ? 1 : 0;
            mysqli_query($MySQL, "
                UPDATE korisnik
                SET korisnicko_ime ='$korisnicko_ime',
                ime = '$ime',
                prezime = '$prezime',
                email = '$email',
                drzava_id = $drzava_id,
                grad = '$grad',
                ulica = '$ulica',
                datum_rodenja = '$datum_rodenja'
                WHERE id=$id
            ");
        }
    }
    header("Location: index.php?menu=10&tab=" . urlencode($tab));
    exit;
}

echo '<div class="cmsWrap">';
echo '<h1>CMS</h1>';

echo '<div class="cmsTabs">
    <a href="index.php?menu=10&tab=vijesti" '.($tab==='vijesti'?'class="activeTab"':'').'>Vijesti</a>
    <a href="index.php?menu=10&tab=koncerti" '.($tab==='koncerti'?'class="activeTab"':'').'>Koncerti</a>
    <a href="index.php?menu=10&tab=zanr" '.($tab==='zanr'?'class="activeTab"':'').'>Žanrovi</a>
    <a href="index.php?menu=10&tab=drzava" '.($tab==='drzava'?'class="activeTab"':'').'>Države</a>
    <a href="index.php?menu=10&tab=korisnik" '.($tab==='korisnik'?'class="activeTab"':'').'>Korisnici</a>
</div>';

if (!empty($_SESSION['cms_msg'])) {
    echo '<p class="form-error">'.htmlspecialchars($_SESSION['cms_msg']).'</p>';
    unset($_SESSION['cms_msg']);
}

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$addMode = isset($_GET['add']) ? true : false;

echo '<div class="cmsTableContainer">';

if ($tab === 'vijesti') {
    echo '<p><a class="dodaj" href="index.php?menu=10&tab=vijesti&add=1">Dodaj vijest</a></p>';

    $res = mysqli_query($MySQL, "SELECT id, naslov, autor, vrijeme_unosa, arhivirano FROM vijest ORDER BY vrijeme_unosa DESC");
    echo '<table class="koncertiTable"><tr><th>ID</th><th>Naslov</th><th>Autor</th><th>Vrijeme</th><th>Arhiv.</th><th>Akcija</th></tr>';
    while($r = mysqli_fetch_assoc($res)) {
        echo '<tr>
            <td>'.$r['id'].'</td>
            <td>'.htmlspecialchars($r['naslov']).'</td>
            <td>'.htmlspecialchars($r['autor']).'</td>
            <td>'.date("d.m.Y H:i", strtotime($r['vrijeme_unosa'])).'</td>
            <td>'.($r['arhivirano'] ? 'DA' : 'NE').'</td>
            <td>
                <a href="index.php?menu=10&tab=vijesti&edit='.$r['id'].'">Uredi</a>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="entity" value="vijesti">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="'.$r['id'].'">
                    <button type="submit" onclick="return confirm(\'Obrisati vijest?\')">🗑️</button>
                </form>
            </td>
        </tr>';
    }
    echo '</table>';

    if ($addMode || $editId) {
        $row = ['autor'=>'', 'naslov'=>'', 'kratki_opis'=>'', 'text_vijesti'=>'', 'arhivirano'=>0];
        if ($editId) {
            $q = mysqli_query($MySQL, "SELECT * FROM vijest WHERE id=$editId LIMIT 1");
            $row = mysqli_fetch_assoc($q) ?: $row;
        }

        echo '<div class="cmsFormBox">
            <h2>'.($editId ? 'Uredi vijest' : 'Dodaj vijest').'</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="entity" value="vijesti">
                <input type="hidden" name="action" value="'.($editId ? 'edit' : 'add').'">
                <input type="hidden" name="id" value="'.$editId.'">

                <label for="autor">Autor</label>
                <input type="text" name="autor" id="autor" value="'.htmlspecialchars($row['autor']).'" required>

                <label for="naslov">Naslov</label>
                <input type="text" name="naslov" id="naslov" value="'.htmlspecialchars($row['naslov']).'" required>

                <label for="kratki_opis">Kratki opis</label>
                <input type="text" id="kratki_opis" name="kratki_opis" value="'.htmlspecialchars($row['kratki_opis']).'" required>

                <label for ="text_vijesti">Tekst vijesti</label>
                <textarea name="text_vijesti" rows="15" id="text_vijesti" required>'.htmlspecialchars($row['text_vijesti']).'</textarea>

                <label for = "arhivirano"><input type="checkbox" id="arhivirano" name="arhivirano" '.($row['arhivirano']? 'checked':'').'> Arhivirano</label>
                
                <label for = "naslovnica" >Odaberite naslovnicu</label>
                <input type="file" accept="image/*" name="naslovnica" id="naslovnica">

                <label for = "galerija" >Odaberite dodatne slike</label>
                <input type="file" accept="image/*" name="galerija[]" id="galerija" multiple>

                <button type="submit">Spremi</button>
                <a class="cmsCancel" href="index.php?menu=10&tab=vijesti">Odustani</a>
            </form>
        </div>';
    }
}

if ($tab === 'koncerti') {
    echo '<p><a class="dodaj" href="index.php?menu=10&tab=koncerti&add=1">Dodaj koncert</a></p>';

    $res = mysqli_query($MySQL, "
        SELECT k.id, k.vrijeme, k.drzava_id, k.lokacija, k.rasprodan, k.izvodac_id, z.naziv AS zanr
        FROM koncert k
        LEFT JOIN zanr z ON k.zanr_id = z.id
        ORDER BY k.vrijeme DESC
    ");

    echo '<table class="koncertiTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Datum</th>
                <th>Lokacija</th>
                <th>Država ID</th>
                <th>Žanr</th>
                <th>Status</th>
                <th>Izvođač</th>
                <th>Akcija</th>
            </tr>
        </thead>
        <tbody>';

    while ($r = mysqli_fetch_assoc($res)) {
        echo '<tr>
            <td>'.$r['id'].'</td>
            <td>'.date("d.m.Y H:i", strtotime($r['vrijeme'])).'</td>
            <td>'.htmlspecialchars($r['lokacija'] ?? '').'</td>
            <td>'.(int)$r['drzava_id'].'</td>
            <td>'.htmlspecialchars($r['zanr'] ?? '').'</td>
            <td class="'.($r['rasprodan'] ? 'rasprodan' : 'dostupno').'">'.($r['rasprodan'] ? 'Rasprodano' : 'Dostupno').'</td>
            <td>'.htmlspecialchars($r['izvodac_id'] ?? '').'</td>
            <td class="akcijaCell">
                <a href="index.php?menu=10&tab=koncerti&edit='.$r['id'].'">Uredi</a>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="entity" value="koncerti">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="'.$r['id'].'">
                    <button type="submit" onclick="return confirm(\'Obrisati koncert?\')" class="koncert-btn remove">🗑️</button>
                </form>
            </td>
        </tr>';
    }

    echo '</tbody></table>';

    if ($addMode || $editId) {

        $row = [
            'vrijeme' => '',
            'drzava_id' => '',
            'lokacija' => '',
            'rasprodan' => 0,
            'opis' => '',
            'izvodac_id' => '',
            'zanr_id' => ''
        ];

        if ($editId) {
            $q = mysqli_query($MySQL, "SELECT * FROM koncert WHERE id=$editId LIMIT 1");
            $row = mysqli_fetch_assoc($q) ?: $row;
        }

        $zanrRes = mysqli_query($MySQL, "SELECT id, naziv FROM zanr ORDER BY naziv ASC");
        $zanrOptions = '<option value="">-- odaberi žanr --</option>';
        while ($z = mysqli_fetch_assoc($zanrRes)) {
            $sel = ((int)$z['id'] === (int)($row['zanr_id'] ?? 0)) ? 'selected' : '';
            $zanrOptions .= '<option value="'.(int)$z['id'].'" '.$sel.'>'.htmlspecialchars($z['naziv']).'</option>';
        }

        $drzavaRes = mysqli_query($MySQL, "SELECT id, naziv, iso_kod FROM drzava ORDER BY naziv ASC");
        $drzavaOptions = '<option value="">-- odaberi državu --</option>';
        while ($d = mysqli_fetch_assoc($drzavaRes)) {
            $sel = ((int)$d['id'] === (int)($row['drzava_id'] ?? 0)) ? 'selected' : '';
            $label = htmlspecialchars($d['iso_kod'] . ' - ' . $d['naziv']);
            $drzavaOptions .= '<option value="'.(int)$d['id'].'" '.$sel.'>'.$label.'</option>';
        }

        $dtValue = '';
        if (!empty($row['vrijeme'])) {
            $dtValue = date('Y-m-d\TH:i', strtotime($row['vrijeme']));
        }

        echo '<div class="cmsFormBox">
            <h2>'.($editId ? 'Uredi koncert' : 'Dodaj koncert').'</h2>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="entity" value="koncerti">
                <input type="hidden" name="action" value="'.($editId ? 'edit' : 'add').'">
                <input type="hidden" name="id" value="'.$editId.'">

                <label>Vrijeme</label>
                <input type="datetime-local" name="vrijeme" value="'.htmlspecialchars($dtValue).'" required>

                <label>Država</label>
                <select name="drzava_id" required>
                '.$drzavaOptions.'
                </select>

                <label>Lokacija</label>
                <input type="text" name="lokacija" value="'.htmlspecialchars($row['lokacija'] ?? '').'">

                <label>Žanr</label>
                <select name="zanr_id">
                    '.$zanrOptions.'
                </select>

                <label>Izvođač</label>
                <input type="text" name="izvodac_id" value="'.htmlspecialchars($row['izvodac_id'] ?? '').'">

                <label>Opis</label>
                <textarea name="opis" rows="6">'.htmlspecialchars($row['opis'] ?? '').'</textarea>

                <label>
                    <input type="checkbox" name="rasprodan" '.(!empty($row['rasprodan']) ? 'checked' : '').'>
                    Rasprodano
                </label>

                <button type="submit" class="koncert-btn add">Spremi</button>
                <a href="index.php?menu=10&tab=koncerti" style="margin-left:10px;">Odustani</a>
            </form>
        </div>';
    }
}

if ($tab === 'zanr') {

    echo '<p><a class="dodaj" href="index.php?menu=10&tab=zanr&add=1">Dodaj žanr</a></p>';

    $res = mysqli_query($MySQL, "SELECT id, naziv FROM zanr ORDER BY id ASC");

    echo '<table class="koncertiTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Naziv</th>
                <th>Akcija</th>
            </tr>
        </thead>
        <tbody>';

    while ($r = mysqli_fetch_assoc($res)) {
        echo '<tr>
            <td>'.$r['id'].'</td>
            <td>'.htmlspecialchars($r['naziv']).'</td>
            <td class="akcijaCell">
                <a href="index.php?menu=10&tab=zanr&edit='.$r['id'].'">Uredi</a>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="entity" value="zanr">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="'.$r['id'].'">
                    <button type="submit" onclick="return confirm(\'Obrisati žanr?\')" class="koncert-btn remove">🗑️</button>
                </form>
            </td>
        </tr>';
    }

    echo '</tbody></table>';

    if ($addMode || $editId) {

        $row = ['naziv' => ''];

        if ($editId) {
            $q = mysqli_query($MySQL, "SELECT * FROM zanr WHERE id=$editId LIMIT 1");
            $row = mysqli_fetch_assoc($q) ?: $row;
        }

        echo '<div class="cmsFormBox">
            <h2>'.($editId ? 'Uredi žanr' : 'Dodaj žanr').'</h2>

            <form method="POST">
                <input type="hidden" name="entity" value="zanr">
                <input type="hidden" name="action" value="'.($editId ? 'edit' : 'add').'">
                <input type="hidden" name="id" value="'.$editId.'">

                <label>Naziv</label>
                <input type="text" name="naziv" value="'.htmlspecialchars($row['naziv']).'" required>

                <button type="submit" class="koncert-btn add">Spremi</button>
                <a href="index.php?menu=10&tab=zanr" style="margin-left:10px;">Odustani</a>
            </form>
        </div>';
    }
}

if ($tab === 'drzava') {

    echo '<p><a class="dodaj" href="index.php?menu=10&tab=drzava&add=1">Dodaj državu</a></p>';

    $res = mysqli_query($MySQL, "SELECT id, naziv FROM drzava ORDER BY id ASC");

    echo '<table class="koncertiTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Naziv</th>
                <th>Akcija</th>
            </tr>
        </thead>
        <tbody>';

    while ($r = mysqli_fetch_assoc($res)) {
        echo '<tr>
            <td>'.$r['id'].'</td>
            <td>'.htmlspecialchars($r['naziv']).'</td>
            <td class="akcijaCell">
                <a href="index.php?menu=10&tab=drzava&edit='.$r['id'].'">Uredi</a>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="entity" value="drzava">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="'.$r['id'].'">
                    <button type="submit" onclick="return confirm(\'Obrisati državu?\')" class="koncert-btn remove">🗑️</button>
                </form>
            </td>
        </tr>';
    }

    echo '</tbody></table>';

    if ($addMode || $editId) {

        $row = ['naziv' => ''];

        if ($editId) {
            $q = mysqli_query($MySQL, "SELECT * FROM drzava WHERE id=$editId LIMIT 1");
            $row = mysqli_fetch_assoc($q) ?: $row;
        }

        echo '<div class="cmsFormBox">
            <h2>'.($editId ? 'Uredi državu' : 'Dodaj državu').'</h2>

            <form method="POST">
                <input type="hidden" name="entity" value="drzava">
                <input type="hidden" name="action" value="'.($editId ? 'edit' : 'add').'">
                <input type="hidden" name="id" value="'.$editId.'">

                <label>Naziv</label>
                <input type="text" name="naziv" value="'.htmlspecialchars($row['naziv']).'" required>

                <button type="submit" class="koncert-btn add">Spremi</button>
                <a href="index.php?menu=10&tab=drzava" style="margin-left:10px;">Odustani</a>
            </form>
        </div>';
    }
}

if ($tab === 'korisnik') {
    $res = mysqli_query($MySQL, "
        SELECT k.id, k.ime, k.prezime, k.email, k.korisnicko_ime, k.drzava_id, k.grad, k.ulica, k.datum_rodenja, k.suspendiran,
               d.iso_kod, d.naziv AS drzava_naziv, k.admin_rola
        FROM korisnik k
        LEFT JOIN drzava d ON k.drzava_id = d.id
        ORDER BY k.id ASC
    ");

    echo '<table class="koncertiTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Korisničko ime</th>
                <th>Ime</th>
                <th>Prezime</th>
                <th>Email</th>
                <th>Država</th>
                <th>Status</th>
                <th>Akcija</th>
            </tr>
        </thead>
        <tbody>';

while ($r = mysqli_fetch_assoc($res)) {

    $drzavaLabel = '';
    if (!empty($r['iso_kod']) || !empty($r['drzava_naziv'])) {
        $drzavaLabel = trim(($r['iso_kod'] ?? '') . ' - ' . ($r['drzava_naziv'] ?? ''), ' -');
    }

    echo '<tr>
        <td>'.$r['id'].'</td>
        <td>'.htmlspecialchars($r['korisnicko_ime'] ?? '').'</td>
        <td>'.htmlspecialchars($r['ime'] ?? '').'</td>
        <td>'.htmlspecialchars($r['prezime'] ?? '').'</td>
        <td>'.htmlspecialchars($r['email'] ?? '').'</td>
        <td>'.htmlspecialchars($drzavaLabel).'</td>
        <td class="'.((int)$r['suspendiran'] === 1 ? 'rasprodan' : 'dostupno').'">
            '.((int)$r['suspendiran'] === 1 ? 'SUSPENDIRAN' : 'AKTIVAN').'
        </td>
        <td class="akcijaCell">';
   
    if (
        
            (int)$r['admin_rola']  !==1 &&
            (int)$r['id'] !== (int)$_SESSION['korisnik']['id']
    ) {
        echo '
            <form method="POST" style="display:inline;">
                <input type="hidden" name="entity" value="korisnik">
                <input type="hidden" name="action" value="'.(((int)$r['suspendiran'] === 1) ? 'activate' : 'deactivate').'">
                <input type="hidden" name="id" value="'.$r['id'].'">
                <button type="submit" class="koncert-btn remove">
                    '.(((int)$r['suspendiran'] === 1) ? 'Aktiviraj' : 'Deaktiviraj').'
                </button>
           </form>';

    }

    if((int)$r['admin_rola']  !==1 ||    (int)$r['id'] === (int)$_SESSION['korisnik']['id']) {
         echo '<a href="index.php?menu=10&tab=korisnik&edit='.$r['id'].'">Uredi</a>';
    }
   
    echo '</td></tr>';
    }

    echo '</tbody></table>';

    if ($editId) {

        $editId = (int)$editId;

        $q = mysqli_query($MySQL, "SELECT * FROM korisnik WHERE id=$editId LIMIT 1");
        $row = mysqli_fetch_assoc($q);

        if (!$row) {
            echo '<p class="form-error">Korisnik nije pronađen.</p>';
        } else {

            $drzavaRes = mysqli_query($MySQL, "SELECT id, naziv, iso_kod FROM drzava ORDER BY naziv ASC");
            $drzavaOptions = '<option value="">-- odaberi državu --</option>';
            while ($d = mysqli_fetch_assoc($drzavaRes)) {
                $sel = ((int)$d['id'] === (int)($row['drzava_id'] ?? 0)) ? 'selected' : '';
                $label = htmlspecialchars($d['iso_kod'] . ' - ' . $d['naziv']);
                $drzavaOptions .= '<option value="'.(int)$d['id'].'" '.$sel.'>'.$label.'</option>';
            }

        
            $dateVal = '';
            if (!empty($row['datum_rodenja'])) {
                $dateVal = date('Y-m-d', strtotime($row['datum_rodenja']));
            }

            echo '<div class="cmsFormBox">
                <h2>Uredi korisnika</h2>

                <form method="POST">
                    <input type="hidden" name="entity" value="korisnik">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="'.$editId.'">

                    <label>Korisničko ime</label>
                    <input type="text" name="korisnicko_ime" value="'.htmlspecialchars($row['korisnicko_ime'] ?? '').'" required>

                    <label>Ime</label>
                    <input type="text" name="ime" value="'.htmlspecialchars($row['ime'] ?? '').'" required>

                    <label>Prezime</label>
                    <input type="text" name="prezime" value="'.htmlspecialchars($row['prezime'] ?? '').'" required>

                    <label>Email</label>
                    <input type="email" name="email" value="'.htmlspecialchars($row['email'] ?? '').'" required>

                    <label>Država</label>
                    <select name="drzava_id">
                        '.$drzavaOptions.'
                    </select>

                    <label>Grad</label>
                    <input type="text" name="grad" value="'.htmlspecialchars($row['grad'] ?? '').'">

                    <label>Ulica</label>
                    <input type="text" name="ulica" value="'.htmlspecialchars($row['ulica'] ?? '').'">

                    <label>Datum rođenja</label>
                    <input type="date" name="datum_rodenja" value="'.htmlspecialchars($dateVal).'"> ';

                    if (
                    (int)$row['admin_rola']  !==1 &&
                    (int)$row['id'] !== (int)$_SESSION['korisnik']['id'] 
                    )  { echo '
                    <label>
                        <input type="checkbox" name="suspendiran" '.(!empty($row['suspendiran']) ? 'checked' : '').'>
                        Suspendiran
                    </label> ';  } echo ' 
                    <button type="submit" class="koncert-btn add">Spremi</button>
                    <a href="index.php?menu=10&tab=korisnik" style="margin-left:10px;">Odustani</a>
                </form>
            </div>';
        }
    }
}

echo '</div>';
echo '</div>';
