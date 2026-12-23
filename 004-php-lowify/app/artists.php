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
<div class="container-fluid p-2">
    <main class="bg-body rounded-3 min-vh-100 p-3 p-md-4">
        <h1 class="fs-2 fw-bold mb-4">
            Artistes
        </h1>

        <ul class="list-unstyled row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 row-cols-xxl-6 g-3">
            $artistList
        </ul>
    </main>
</div>
HTML;

echo new HTMLPage("Lowify - Artistes")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "bg-black",
    ])
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
