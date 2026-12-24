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
        SELECT id, name, cover, release_date, artist_id
        FROM album
        WHERE id = :id
        SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de lire l'album");
}

if (1 !== count($albums)) {
    handleError('Album non trouvé');
}

$album = $albums[0];
$artistId = $album ["artist_id"];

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

echo new HTMLPage("Lowify - Album")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "bg-black",
    ])
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
