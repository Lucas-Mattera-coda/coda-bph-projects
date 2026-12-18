<?php

function handleError(string $message): void {
    echo $message;
    exit;
}

function validateIntInput(mixed $input):null|int {
    
    //on nettoie l'input
    $sanitized = htmlspecialchars($input ?? "");

    //on valide que c'est un entier
    $ValidatedInt = filter_var($sanitized, FILTER_VALIDATE_INT);

    //si la validation passe, on renvoie l'entier, sinon null
    return $validateInt === false ?
        (int) $validatedInt :
        null ;
}


