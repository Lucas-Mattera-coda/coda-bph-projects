<?php
session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

//Récupération et vérification du message d'erreur
if (isset($_GET["message"])) {
    $errorMessage = htmlspecialchars($_GET["message"]);
} else {
    $errorMessage = "Oups, une erreur est survenue";
}

$html =<<<HTML
<main class="page-shell error-page">
    <div class="error-content">
        <h1 class="error-title">$errorMessage</h1>

        <a href="index.php" class="error-link">
            ← Retourner à l'accueil
        </a>
    </div>
</main>
HTML;

$html = renderNavigation() . $html;

echo new HTMLPage("Lowify - Erreur")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
