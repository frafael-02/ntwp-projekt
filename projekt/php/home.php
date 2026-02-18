
<?php

   if(isset($_SESSION['korisnik']['valid']) && $_SESSION['korisnik']['valid'] == true) {
    echo '<h1>Dobrodošli na eBinu, ' . $_SESSION['korisnik']['korisnicko_ime'] . '</h1>';
   }

   else {
     echo '<h1>Dobrodošli na eBinu </h1>';
   }
    echo '
    <h2>Prati koncerte, bilježi svoja iskustva i otkrivaj glazbene novosti</h2>
    <figure>
        <img src="img/home_pic.jpg" alt="Publika na koncertu" title="Koncert uživo">
        <figcaption>Par uživa u koncertu uživo, stvarajući nezaboravne trenutke.</figcaption>
    </figure>
    <p class="onama-tekst">eBina je platforma za sve ljubitelje glazbe koji žele pratiti koncerte i zapisivati gdje su sve bili. Naša misija je povezati fanove i omogućiti im jednostavno praćenje glazbenih događaja. Na eBini također možete dijeliti svoja iskustva i preporučiti koncerte prijateljima.</p>
    <p class="onama-tekst">Osim bilježenja koncerata koje ste posjetili, eBina donosi i najnovije vijesti iz svijeta glazbe. Saznajte prvi kada se najavljaju koncerti vaših omiljenih izvođača. Redovito objavljujemo intervjue s izvođačima i recenzije koncerata kako biste uvijek bili informirani.</p>
    <p class="onama-tekst">Pridružite se zajednici, pregledajte galerije s koncerata, te ostavite svoj trag u osobnom koncertnom dnevniku. S eBinom je svaki koncert nezaboravan. Uz naše alate, svaki posjećeni koncert postaje trajna uspomena koju možete uvijek ponovno doživjeti.  </p>
';