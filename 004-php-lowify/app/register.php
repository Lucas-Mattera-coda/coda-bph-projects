<?php
session_start();
if (isset($_SESSION['user_id'])){
    header("Location: index.php");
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

// Messages d'erreur pour les données invalides
$errorMessage = [];
$passwordError = [];

// Vérifier que le formulaire est envoyé et récupérer les informations
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $passwordConfirmation = $_POST["passwordConfirmation"] ?? "";

    $checkEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    if ($checkEmail === false) {
        $errorMessage['invalidMail'] = "L'adresse mail est invalide ou déjà utilisée.";

    } else if ($password !== $passwordConfirmation) {
        $errorMessage['invalidPassword'] = "Les mots de passe ne correspondent pas.";

    } else {
        $existingUser = [];
        $passwordError = validatePassword($password);

        if (empty($passwordError)) {
            try {
                $existingUser = $db->executeQuery(<<<SQL
                    SELECT *
                    FROM user
                    WHERE email = :email
                SQL, [':email' => $email]);

            } catch (PDOException $e) {
                handleError("Erreur lors de la vérification de l'adresse email");
            }
        }

        if (empty($existingUser) && empty($passwordError)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            try {
                $db->executeQuery(<<<SQL
                    INSERT INTO user (email, password)
                    VALUES (:email, :password)
                SQL, [":email" => $email, ":password" => $hash]);

            } catch (PDOException $e) {
                handleError("Erreur lors de la création du compte");
            }

            header("Location: login.php?registered=1");
            exit;

        } else if (!empty($existingUser)) {
            $errorMessage['invalidMail'] = "L'adresse mail est invalide ou déjà utilisée.";
        }
    }
}

// Préparer les messages d'erreur pour l'affichage HTML
$passwordErrorHTML = "";
$errorMessageHTML = "";

foreach ($passwordError as $key => $message) {
    $messageForPassword = htmlspecialchars($message, ENT_QUOTES, "UTF-8");
    $passwordErrorHTML .= '<p class="passwordError">' . $messageForPassword . '</p>';
}

foreach ($errorMessage as $key => $message) {
    $messageForError = htmlspecialchars($message, ENT_QUOTES, "UTF-8");
    $errorMessageHTML .= '<p class="errorMessage">' . $messageForError . '</p>';
}

// Construire la page HTML
$html = <<<HTML
<main class="auth-page">
    <div class="auth-card">
        <h1 class="registerAndLogin-title">LOW<span>IFY</span></h1>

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

            <div class="password-requirements">
                <h3 class="password-requirement">
                    Ton mot de passe doit contenir :
                </h3>

                <ul class="password-list">
                    <li>12 caractères minimum</li>
                    <li>Une majuscule (ABC...)</li>
                    <li>Une minuscule (abc...)</li>
                    <li>Un chiffre (123...)</li>
                    <li>Un caractère spécial (!@#...)</li>
                </ul>
            </div>

            <div class="registerAndLogin-error">
                $errorMessageHTML
                $passwordErrorHTML
            </div>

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
