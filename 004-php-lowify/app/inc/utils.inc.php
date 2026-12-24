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
