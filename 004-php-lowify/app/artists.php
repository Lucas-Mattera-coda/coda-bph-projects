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
    $artistName = htmlspecialchars($artist["name"], ENT_QUOTES, "UTF-8");
    $artistId = $artist["id"];
    $artistUrl = "artist.php?id=" . $artistId;
    $artistLink = "<a href='$artistUrl'>$artistName</a>";
    $artistList .= renderArtistCard($artist, $artistLink);
}


$html =<<<HTML
<main class="page-shell artists-page">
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
