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

// artist ID
$artistId = validateIntInput($_GET["id"]);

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

// génération du HTML des top titres
$songList = "";
foreach ($songs as $index => $song) {
    $songList .= renderSongRow($song, $index + 1);
}

//Récupération et vérification de l'id de l'artiste
if (isset($_GET["id"])){    //Vérifie que le paramètre existe
    $artistId = validateIntInput($_GET["id"]);  //Vérifie que la valeur est bien un entier valide

    if ($artistId != null){}
    else {
        header("Location: error.php?message=Identifiant invalide");
        exit;
    }

} else {
    header("Location: error.php?message=Identifiant invalide");    //Redirige vers la page error.php
    exit;
}

// génération du HTML des albums
$albumList = "";
foreach ($albums as $album) {
    $albumList .= renderAlbumCard($album);
}

$artistHeader = renderArtistHeader($artist);
$biography = htmlspecialchars($artist["biography"] ?? "");

$html =<<<HTML
<div class="container-fluid p-2">
    <main class="bg-body rounded-3 min-vh-100 overflow-hidden">
        $artistHeader

        <div class="p-3 p-md-4">
            <section class="mb-5">
                <h2 class="fs-4 fw-bold mb-3">Populaires</h2>
                <table class="table table-hover table-borderless align-middle mb-0">
                    <tbody>
                        $songList
                    </tbody>
                </table>
            </section>

            <section class="mb-5">
                <h2 class="fs-4 fw-bold mb-3">Discographie</h2>
                <ul class="list-unstyled row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 row-cols-xxl-6 g-3">
                    $albumList
                </ul>
            </section>

            <section>
                <h2 class="fs-4 fw-bold mb-3">À propos</h2>
                <p class="text-body-secondary col-lg-8">$biography</p>
            </section>
        </div>
    </main>
</div>
HTML;

echo new HTMLPage("Lowify - " . $artist["name"])
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "bg-black",
    ])
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
