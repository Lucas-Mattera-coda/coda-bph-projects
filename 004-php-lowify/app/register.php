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

//Message d'erreur pour les données invalides
$errorMessage = "";

// Vérifier que le formulaire est envoyé et récupérer les informations
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $passwordConfirmation = $_POST["passwordConfirmation"] ?? "";

    $checkEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    if ($checkEmail === false) {
        $errorMessage = "L'adresse mail est invalide ou déjà utilisée.";
    } else if ($password !== $passwordConfirmation) {
        $errorMessage = "Les mots de passe ne correspondent pas.";
    } else {
        $existingUser = [];

        try {
            $existingUser = $db->executeQuery(<<<SQL
                SELECT *
                FROM user
                WHERE email = :email
            SQL, [':email' => $email]);
        } catch (PDOException $e) {
            handleError("Erreur lors de la vérification de l'adresse email");
        }

        if (empty($existingUser)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            try {
                $db->executeQuery(<<<SQL
                    INSERT INTO user (email, password)
                    VALUES (:email, :password)
                SQL, [":email" => $email, ":password" => $hash]);
            } catch (PDOException $e) {
                handleError("Erreur lors de la création du compte");
            }

            header("Location: login.php");
            exit;
        } else {
            $errorMessage = "l'adresse e-mail est invalide ou déjà utilisée.";
        }
    }
}

if ($errorMessage !== "") {
    $errorMessage = htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8");
}

$html =<<<HTML
<main class="auth-page">
    <div class="auth-card">
        <h1 class="register-title">LOW<span>IFY</span></h1>

        <h2 class="auth-title">Créer un compte</h2>
        <p class="auth-description">Rejoins Lowify et profite de ta musique.</p>

        <form action="register.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email" placeholder="exemple@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="Ton mot de passe" required>
            </div>

            <div class="form-group">
                <label for="passwordConfirmation">Confirmer le mot de passe</label>
                <input type="password" id="passwordConfirmation" name="passwordConfirmation" placeholder="Confirme ton mot de passe" required>
            </div>

            <p class="error-message">$errorMessage</p>

            <button type="submit" class="auth-button">S'inscrire</button>
        </form>
    </div>
</main>
HTML;

echo new HTMLPage("Lowify - S'inscrire")
    ->setupBootstrap([
        "data-bs-theme" => "dark",
        "class" => "app-body",
    ])
    ->addStylesheet("css/style.css")
    ->addContent($html)
    ->render();
