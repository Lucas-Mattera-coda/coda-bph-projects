<?php
session_start();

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

//top 5 des artistes
$topArtists = [];
try {
    $topArtists = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist
    ORDER BY monthly_listeners DESC
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération du top des artistes.");
}

//Les 5 albums les plus récents
$lastAlbums = [];
try {
    $lastAlbums = $db->executeQuery(<<<SQL
    SELECT *
    FROM album
    ORDER BY release_date DESC
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des albums.");
}

//Les 5 meilleurs albums
$topAlbums = [];
try {
    $topAlbums = $db->executeQuery(<<<SQL
    SELECT *
    FROM album
    JOIN (
        SELECT
            album_id,
            AVG(note) AS average_note
        FROM song
        GROUP BY album_id
    ) AS album_rating
    ON album.id = album_rating.album_id
    ORDER BY album_rating.average_note DESC
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des albums.");
}

//génération du html du top artiste
$artistList = "";
foreach ($topArtists as $artist) {

    $artistId = $artist["id"];
    $artistLink = "artist.php?id=" . $artistId;
    $artistList .= renderArtistCard($artist, $artistLink);
}

// génération du HTML des albums récents
$newAlbums = "";
foreach ($lastAlbums as $album) {

    $albumId = $album["id"];
    $albumLink = "album.php?id=" . $albumId;
    $newAlbums .= renderAlbumCard($album, $albumLink);
}

// génération du HTML des albums meilleurs albums
$bestAlbums = "";
foreach ($topAlbums as $album) {

    $albumId = $album["id"];
    $albumLink = "album.php?id=" . $albumId;
    $bestAlbums .= renderAlbumCard($album, $albumLink);
}

$html =<<<HTML
<main class="page-shell artist-page">

    <form action="search.php" method="GET" class="search-form">
        <div class="search-control">
            <input type="search" name="query" placeholder="Rechercher un artiste, un album ou un morceau..." class="search-input">
            <button type="submit" class="search-button">
                Rechercher
            </button>
        </div>
    </form>


    <section class="content-section">
    <h1 class="page-title">Top sorties</h1>

    <ul class="album-grid">
        $newAlbums
    </ul>
    </section>

    <section class="content-section">
    <h1 class="page-title">Top trending</h1>

    <ul class="artist-grid">
        $artistList
    </ul>
    </section>

    <section class="content-section">
    <h1 class="page-title">Top albums</h1>

    <ul class="album-grid">
        $bestAlbums
    </ul>
    </section>
</main>
HTML;

$html = renderNavigation() . $html;

echo new HTMLPage("Lowify - Accueil")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
