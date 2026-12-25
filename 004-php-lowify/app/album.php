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

// album ID
$albumId = validateIntInput($_GET["id"] ?? null);       //?? null pour éviter un avertissement si le paramètre ID est absent

if (true === is_null($albumId)) {
    handleError("ID d'album invalide ou mal formatté passé en paramètre.");
}

// Récupération de l'album
$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
    SELECT
        album.id,
        album.name,
        album.cover,
        album.release_date,
        artist.id AS artist_id,
        artist.name AS artist_name,
        artist.biography AS artist_biography
    FROM album
    JOIN artist ON album.artist_id = artist.id
    WHERE album.id = :id
    SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de lire l'album");
}

if (1 !== count($albums)) {
    handleError('Album non trouvé');
}

$album = $albums[0];

// récupération du morceau
$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
    SELECT *
    FROM song
    WHERE album_id = :id
    ORDER BY id
    SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de lire ce morceau");
}

if (count($songs) === 0) {
    handleError("Aucun morceau trouvé pour cet album");
}

$songList = "";
foreach ($songs as $index => $song) {
    $song["cover"] = $album["cover"];
    $songList .= renderSongRow($song, $index + 1);
}

$albumName = htmlspecialchars($album["name"], ENT_QUOTES, "UTF-8");
$artistName = htmlspecialchars($album["artist_name"], ENT_QUOTES, "UTF-8");
$albumCover = htmlspecialchars($album["cover"], ENT_QUOTES, "UTF-8");
$year = substr($album["release_date"], 0, 4);
$songsCount = count($songs) . " morceaux";

$html =<<<HTML
<div class="container-fluid p-2">
    <main class="album-page rounded-3 p-3 p-md-4">

        <header class="album-header">
            <img src="$albumCover" alt="Pochette de l'album"
                 class="album-cover" />

            <div class="album-info">
                <span class="album-label">ALBUM</span>
                <h1>$albumName</h1>
                <p class="album-artist">$artistName</p>
                <p class="album-meta">$year · $songsCount</p>
            </div>
        </header>

        <section class="album-tracks">
            <h2>$albumName</h2>

            <table class="table table-hover table-borderless align-middle">
                <tbody>
                    $songList
                </tbody>
            </table>
        </section>

    </main>
</div>
HTML;

echo new HTMLPage("Lowify - Album")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "bg-black",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
