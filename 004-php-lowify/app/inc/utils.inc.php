<?php

function handleError(string $message): void {
    header("Location: error.php?message=" . urlencode($message));
    exit;
}

//fonction pour vérifier un entier
function validateIntInput(mixed $input): null|int {
    // on nettoie l'input
    $sanitized = htmlspecialchars($input ?? "");

    // on valide que c'est un entier
    $validatedInt = filter_var($sanitized, FILTER_VALIDATE_INT);

    // si la validation passe, on renvoie l'entier, sinon null
    return $validatedInt !== false ?
        (int) $validatedInt :
        null ;
}

//modifier le format d'affichage des auditeurs
function formatListeners(int $count): string
{
    // arrondi d'abord : 999 999 auditeurs s'affichent « 1M », pas « 1000k »
    $thousands = round($count / 1000, 1);
    if ($thousands >= 1000) {
        return round($count / 1000000, 1) . 'M';
    }
    if ($count >= 1000) {
        return $thousands . 'k';
    }
    return (string) $count;
}

//modifier le format d'affichage en fonction du nombre de caractère
function viewFormat(int $view): string {
    $view = $view."";
    $formatted = "";

    $size = strlen($view);

    if ($size >= 4 && $size < 6) {
        $formatted = round($view/1000, 1)."k";
    } else if ($size >= 6) {
        $formatted = round($view/1000000, 1)."m";
    } else {
        $formatted = $view;
    }

    return $formatted;
}

//modifier le format d'une durée
function formatDuration(int $seconds): string
{
    $minutes = intdiv($seconds, 60);
    $rest = $seconds % 60;
    return sprintf('%02d:%02d', $minutes, $rest);
}

//fonction pour vérifier la robustesse d'un mot de passe
function validatePassword(string $password): array{
    $passwordSize = iconv_strlen($password);
    $passwordError = [];

    if ($passwordSize < 12){ //Vérifier que le mot de passe est d'au moins 12 caractères
        $passwordError['verifMin12Caract'] = '❌ Votre mot de passe est trop court. Requis : 12 caractères minimum';
    }

    if (preg_match('/[A-Z]/', $password) !== 1){   //Vérifier que le mot de passe ne contient pas de majuscule
        $passwordError['verifMaj'] = '❌ Votre mot de passe ne contient pas de majuscule. Requis : Au moins une majuscule';
    }

    if (preg_match('/[a-z]/', $password) !== 1){   //Vérifier que le mot de passe ne contient pas de minuscule
        $passwordError['verifMin'] ='❌ Votre mot de passe ne contient pas de minuscule. Requis : Au moins une minuscule';
    }

    if (preg_match('/[0-9]/', $password) !== 1){   //Vérifier que le mot de passe ne contient pas de chiffre
        $passwordError['verifNum'] ='❌ Votre mot de passe ne contient pas de chiffre. Requis : Au moins un chiffre';
    }

    if (preg_match('/[^a-zA-Z0-9]/', $password) !== 1){   //Vérifier que le mot de passe ne contient pas de caractères spéciaux
        $passwordError['verifSpeCaract'] = '❌ Votre mot de passe ne contient pas de caractères spéciaux. Requis : Au moins un caractère spécial';
    }

    return $passwordError;
}


//modifier le format d'une durée (format des playlist, hh:mm:ss)
function formatDuration(int $seconds): string
{
    $hours = intdiv($seconds, 3600);
    $minutes = intdiv($seconds % 3600, 60);
    $rest = $seconds % 60;
    return sprintf('%02d:%02d:%02d', $hours, $minutes, $rest);
}
