<?php
require_once "inc/page.inc.php";

//Récupération et vérification du message d'erreur
if (isset($_GET["message"])){
    $errorMessage = htmlspecialchars($_GET["message"], ENT_QUOTES, "UTF-8");
    $html = <<<HTML
    <main>
        <h1>$errorMessage</h1>
        <a href="artists.php">Revenir en arrière</a>
    </main>
    HTML;
} else {
    $html = <<<HTML
    <main>
        <h1>Oups, une erreur est survenue</h1>
        <a href="artists.php">Revenir en arrière</a>
    </main>
    HTML;
}

echo new HTMLPage("Lowify - Erreur")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "bg-black",
    ])
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();
