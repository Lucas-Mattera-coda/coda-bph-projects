<?php
session_start();
if (!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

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

//Recherche de morceaux likés par l'utilisateur
$likedSong = [];
try {
    $likedSong = $db->executeQuery(<<<SQL
    SELECT
        song.id AS song_id,
        artist.name AS artist_name,
        album.id AS album_id,
        album.name AS album_name,
        album.cover AS cover,
        song.duration,
        song.note,
        song.name AS song_name
    FROM song
    JOIN artist ON song.artist_id = artist.id
    JOIN album ON song.album_id = album.id
    JOIN song_like ON song_like.song_id = song.id
    WHERE song_like.user_id = :user_id
    SQL, ['user_id' => $_SESSION['user_id']]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche de morceau");
}

$foundSong = "";
if (count($likedSong) === 0) {
    $foundSong = ("Aucune musique trouvée");
}else foreach ($likedSong as $index => $song) {
    $foundSong .= renderSearchSongRow($song, $index + 1, true);
}

$html =<<<HTML
<main class="page-shell artist-page">
    <section class="album-tracks">
        <h3 class="page-title">Vos titres likés :</h3>
        <table class="song-table">
            <tbody>
                $foundSong
            </tbody>
        </table>
    </section>
</main>>
HTML;

$html = renderNavigation() . $html;

echo new HTMLPage("Lowify - Titres likés")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
