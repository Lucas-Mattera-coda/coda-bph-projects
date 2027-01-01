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

// artist ID
$artistId = validateIntInput($_GET["id"] ?? null);       //?? null pour éviter un avertissement si le paramètre ID est absent

if (true === is_null($artistId)) {
    handleError("ID d'artiste invalide ou mal formatté passé en paramètre.");
}

// récupération de l'artiste
$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT *
        FROM artist
        WHERE id = :id
        SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire l'artiste");
}

if (1 !== count($artists)) {
    handleError('Artiste non trouvé');
}

$artist = $artists[0];

// récupération des 5 titres les mieux notés, avec la cover de leur album
$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
        SELECT song.id, song.name, song.duration, song.note, album.cover
        FROM song
        INNER JOIN album ON album.id = song.album_id
        WHERE song.artist_id = :id
        ORDER BY song.note DESC
        LIMIT 5
        SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les titres de l'artiste");
}

// récupération des albums de l'artiste
$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
        SELECT id, name, cover, release_date
        FROM album
        WHERE artist_id = :id
        ORDER BY release_date DESC
        SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les albums de l'artiste");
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

// génération du HTML des top titres
$songList = "";
foreach ($songs as $index => $song) {
    $isLiked = in_array($song["id"], $likedSongList);
    $songList .= renderSongRow($song, $index + 1, $isLiked);
}

// génération du HTML des albums
$albumList = "";
foreach ($albums as $album) {

    $albumId = $album["id"];
    $albumLink = "album.php?id=" . $albumId;
    $albumList .= renderAlbumCard($album, $albumLink);
}

$artistHeader = renderArtistHeader($artist);
$biography = htmlspecialchars($artist["biography"] ?? "");


$html =<<<HTML
<main class="page-shell artist-page">
    $artistHeader

    <div class="artist-content">
        <section class="content-section">
            <h2 class="section-title">Populaires</h2>

            <table class="song-table">
                <tbody>
                    $songList
                </tbody>
            </table>
        </section>

        <section class="content-section">
            <h2 class="section-title">Discographie</h2>

            <ul class="album-grid">
                $albumList
            </ul>
        </section>

        <section class="content-section">
            <h2 class="section-title">À propos</h2>

            <p class="artist-biography">$biography</p>
        </section>
    </div>
</main>
HTML;

$html = renderNavigation() . $html;

echo new HTMLPage("Lowify - " . $artist["name"])
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
