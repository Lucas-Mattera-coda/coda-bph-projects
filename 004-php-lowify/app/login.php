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

if (isset($_GET["registered"]) && $_GET["registered"] === "1") {
    $registeredMessage = "Votre compte a été créé, vous pouvez vous connecter.";
}

$loginError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $checkedPassword = false;

    $foundUser = [];
    try {
        $foundUser = $db->executeQuery(<<<SQL
            SELECT *
            FROM user
            WHERE email = :email
        SQL, [':email' => $email]);

    } catch (PDOException $e) {
        handleError("Erreur lors de la vérification de l'adresse email");
    }

    if (!empty($foundUser)){
        $passwordHash = $foundUser[0]["password"];
        $checkedPassword = password_verify($password, $passwordHash);
    }

    if (!empty($foundUser) && $checkedPassword === true){
        session_regenerate_id(true);
        $_SESSION['user_id'] = $foundUser[0]["id"];
        $_SESSION['user_email'] = $foundUser[0]["email"];
        header("Location: index.php");
        exit;
    } else {
        $loginError = "Email ou mot de passe incorrect.";
    }
}

$errorMessageHTML = "";

$html = <<<HTML
<main class="auth-page">
    <div class="auth-card">
        <h1 class="registerAndLogin-title">LOW<span>IFY</span></h1>

        <h2 class="auth-title">Se connecter</h2>
        <p class="auth-description">Déjà un compte ? Connecte-toi et profite de ta musique.</p>

        <form action="login.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" placeholder="exemple@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="Ton mot de passe" required>
            </div>

            <div class="registerAndLogin-error">
                $errorMessageHTML
            </div>

            <button type="submit" class="auth-button">Se connecter</button>
        </form>
    </div>
</main>
HTML;

echo new HTMLPage("Lowify - Se connecter")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->addContent($html)
    ->render();
