<?php
session_start();
if (!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";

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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $songId = validateIntInput($_POST["song_id"] ?? "");
    if ($songId === null) {
        handleError("Chanson non trouvée");
    } else {
        // récupération du morceau
        $searchSong = [];
        try {
            $searchSong = $db->executeQuery(<<<SQL
            SELECT id
            FROM song
            WHERE id = :id
            SQL, ['id' => $songId]);
        } catch (PDOException $e) {
            handleError("Une erreur est survenue lors de la récupération de la chanson");
        }

        if (empty($searchSong)) {
            handleError("Chanson non trouvée");
        }

        $likedSong = [];
        try {
            $likedSong = $db->executeQuery(<<<SQL
            SELECT *
            FROM song_like
            WHERE song_id = :song_id
            AND user_id = :user_id
            SQL, ['song_id' => $songId, 'user_id' => $_SESSION['user_id']]);
        } catch (PDOException $e) {
            handleError("Une erreur est survenue lors de la récupération de la chanson");
        }

        if (empty($likedSong)) {
            try {
                $db->executeQuery(<<<SQL
                    INSERT INTO song_like (user_id, song_id)
                    VALUES (:user_id, :song_id)
                SQL, [":user_id" => $_SESSION['user_id'], ":song_id" => $songId]);

            } catch (PDOException $e) {
                handleError("Erreur lors de l'ajout aux titres likés");
            }
        } else {
            try {
                $db->executeQuery(<<<SQL
                DELETE FROM song_like
                WHERE song_id = :song_id
                AND user_id = :user_id
                SQL, [":user_id" => $_SESSION['user_id'], ":song_id" => $songId]);

            } catch (PDOException $e) {
                handleError("Erreur lors du retrait aux titres likés");
            }
        }
        if (!empty ($_SERVER['HTTP_REFERER'])) {
            $page = $_SERVER['HTTP_REFERER'];
            header("Location: $page");
            exit;
        } else {
            header("Location: index.php");
            exit;
        }
    }
} else {
    header("Location: index.php");
    exit;
}
