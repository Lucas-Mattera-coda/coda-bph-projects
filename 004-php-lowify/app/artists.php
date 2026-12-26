<?php

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";


$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );
} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base de données.");
}

$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT *
        FROM artist
    SQL);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des artistes.");
}

$artistList = "";
foreach ($artists as $artist) {

    $artistId = $artist["id"];
    $artistLink = "artist.php?id=" . $artistId;
    $artistList .= renderArtistCard($artist, $artistLink);
}


$html =<<<HTML
<main class="page-shell artists-page">
    <a href="index.php" class="artist-back-link">
        Accueil
    </a>
    <h1 class="page-title">Artistes</h1>

    <ul class="artist-grid">
        $artistList
    </ul>
</main>
HTML;


echo new HTMLPage("Lowify - Artistes")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
