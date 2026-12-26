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

if (isset($_GET["query"]) && trim($_GET["query"]) !== "") {
    $query = trim($_GET["query"]);
} else {
    header("Location: index.php");
    exit;
}

$queryParam = "%" . $query . "%";

$searchArtist = [];
try {
    $searchArtist = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist
    WHERE name LIKE :query
    SQL, ['query' => $queryParam]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche d'artiste");
}

$searchAlbum = [];
try {
    $searchAlbum = $db->executeQuery(<<<SQL
    SELECT *
    FROM album
    WHERE name LIKE :query
    SQL, ['query' => $queryParam]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche d'album");
}

$searchSong = [];
try {
    $searchSong = $db->executeQuery(<<<SQL
    SELECT *
    FROM song
    WHERE name LIKE :query
    SQL, ['query' => $queryParam]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche de morceau");
}
