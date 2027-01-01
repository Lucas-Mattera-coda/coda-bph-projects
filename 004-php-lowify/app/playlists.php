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
