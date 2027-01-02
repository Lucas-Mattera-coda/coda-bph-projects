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

//Recherche des playlists de l'utilisateur
$userPlaylist = [];
try {
    $userPlaylist = $db->executeQuery(<<<SQL
    SELECT COUNT (playlist_song.song_id) AS song_count,
        playlist.id,
        playlist.name,
        COALESCE(SUM(song.duration), 0) AS total_duration
    FROM playlist
    LEFT JOIN playlist_song
    ON playlist_song.playlist_id = playlist.id
    LEFT JOIN song
    ON song.id = playlist_song.song_id
    WHERE playlist.user_id = :user_id
    GROUP BY playlist.id, playlist.name
    SQL, ['user_id' => $_SESSION['user_id']]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche de playlist");
}



$html =<<<HTML
<main class="page-shell artist-page">
</main>>
HTML;

$html = renderNavigation() . $html;

echo new HTMLPage("Lowify - Vos playlists")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
