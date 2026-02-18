<h1>Galerija slika</h1>

<div id="galerija">
<?php
$res = mysqli_query($MySQL, "SELECT ime FROM slika ORDER BY id DESC");

while ($r = mysqli_fetch_assoc($res)) {
    $file = htmlspecialchars($r['ime']);
    $path = "img/" . $file;

    echo '
    <figure>
        <a href="'.$path.'" target="_blank">
            <img src="'.$path.'" alt="Slika">
        </a>
    </figure>
    ';
}
?>
</div>

