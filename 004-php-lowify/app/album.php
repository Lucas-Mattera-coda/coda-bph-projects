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

$likedSong = [];
try {
    $likedSong = $db->executeQuery(<<<SQL
    SELECT song_id
    FROM song_like
    WHERE user_id = :user_id
    SQL, ['user_id' => $_SESSION['user_id']]);
} catch (PDOException $e) {
    handleError("Une erreur est survenue lors de la récupération des titres likés");
}
$likedSongList = array_column($likedSong, "song_id");

$songList = "";
foreach ($songs as $index => $song) {
    $song["cover"] = $album["cover"];
    $isLiked = in_array($song["id"], $likedSongList);
    $songList .= renderSongRow($song, $index + 1, $isLiked);
}
$songsCount = count($songs) . " morceaux";
$albumHeader = renderAlbumHeader($album, $songsCount);

$html =<<<HTML
<main class="page-shell album-page">

    <header class="album-header">
        $albumHeader
    </header>

    <section class="album-tracks">
            <table class="song-table">
            <tbody>
                $songList
            </tbody>
        </table>
    </section>

</main>
HTML;
$html = renderNavigation() . $html;

echo new HTMLPage("Lowify - Album")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
