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

if (isset($_GET["query"]) && trim($_GET["query"]) !== "") {
    $query = trim($_GET["query"]);
} else {
    header("Location: index.php");
    exit;
}

$queryParam = "%" . $query . "%";

//Recherche d'artistes
$searchArtist = [];
try {
    $searchArtist = $db->executeQuery(<<<SQL
    SELECT artist.name, artist.cover, artist.id
    FROM artist
    WHERE MATCH(artist.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
        OR artist.name LIKE :like
    SQL, ['search' => $query, 'like' => $queryParam]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche d'artiste");
}

//recherche d'albums
$searchAlbum = [];
try {
    $searchAlbum = $db->executeQuery(<<<SQL
    SELECT album.id, album.artist_id, album.release_date, album.cover,
        album.name AS album_name,
        artist.name AS artist_name
    FROM album
    JOIN artist ON album.artist_id = artist.id
    WHERE MATCH(album.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
        OR album.name LIKE :like
    SQL, ['search' => $query, 'like' => $queryParam]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche d'album");
}

//Recherche de morceaux
$searchSong = [];
try {
    $searchSong = $db->executeQuery(<<<SQL
    SELECT
        artist.name AS artist_name,
        album.id AS album_id,
        album.name AS album_name,
        album.cover AS cover,
        song.duration,
        song.note,
        song.id AS song_id,
        song.name AS song_name
    FROM song
    JOIN artist ON song.artist_id = artist.id
    JOIN album ON song.album_id = album.id
    WHERE MATCH(song.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
        OR song.name LIKE :like
    SQL, ['search' => $query, 'like' => $queryParam]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche de morceau");
}

$foundArtist = "";
if (count($searchArtist) === 0){
    $foundArtist = ("Aucun artiste trouvé");
} else foreach ($searchArtist as $artist) {

    $artistId = $artist["id"];
    $artistLink = "artist.php?id=" . $artistId;
    $foundArtist .= renderArtistCard($artist, $artistLink);
}

$foundAlbum = "";
if(count($searchAlbum) === 0) {
    $foundAlbum = ("Aucun album trouvé");
} else foreach ($searchAlbum as $album) {

    $albumId = $album["id"];
    $albumLink = "album.php?id=" . $albumId;
    $foundAlbum .= renderSearchAlbumCard($album, $albumLink);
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

$foundSong = "";
if (count($searchSong) === 0) {
    $foundSong = ("Aucune musique trouvée");
}else foreach ($searchSong as $index => $song) {
    $isLiked = in_array($song["song_id"], $likedSongList);
    $foundSong .= renderSearchSongRow($song, $index + 1, $isLiked);
}

$queryDisplay = htmlspecialchars($query, ENT_QUOTES, "UTF-8");

$html =<<<HTML
<main class="page-shell artist-page">
    <a href="index.php" class="artist-back-link">
        Accueil
    </a>
    <form action="search.php" method="GET" class="search-form">
        <div class="search-control">
            <input type="search" name="query" placeholder="Rechercher un artiste, un album ou un morceau..." class="search-input">
            <button type="submit" class="search-button">
                Rechercher
            </button>
        </div>
    </form>

    <section class="content-section">
    <h1 class="page-title">Résultat trouvé, pour "$queryDisplay"</h1>
    </section>

    <section class="content-section">
    <h3 class="page-title">Artistes :</h3>

    <ul class="artist-grid">
        $foundArtist
    </ul>
    </section>

    <section class="content-section">
    <h3 class="page-title">Albums :</h3>

    <ul class="album-grid">
        $foundAlbum
    </ul>
    </section>

    <section class="album-tracks">
        <h3 class="page-title">Musiques :</h3>
        <table class="song-table">
            <tbody>
                $foundSong
            </tbody>
        </table>
    </section>
</main>
HTML;

$html = renderNavigation() . $html;

echo new HTMLPage("Lowify - Rechercher")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
