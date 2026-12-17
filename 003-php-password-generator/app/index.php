
<?php

const DEFAULT_PASSWORD_SIZE = 10;

function generateSelectOptions(int $selected = 10): string
{
    $options = "";

    foreach (range(8, 42) as $value) {
        $selectedAttribute = ($selected === $value) ? "selected" : "";

        $options .= <<<HTML
            <option value="$value" $selectedAttribute>$value</option>
        HTML;
    }

    return $options;
}

$hasLowerCase = 1;
$hasUpperCase = 1;
$hasNumbers = 1;
$hasSymbols = 1;
$size = DEFAULT_PASSWORD_SIZE;

function generatePassword(
    int $size,
    int $hasLowerCase,
    int $hasUpperCase,
    int $hasNumbers,
    int $hasSymbols
): string {

    $characters = "";

    if ($hasLowerCase === 1) {
        $characters .= "abcdefghijklmnopqrstuvwxyz";
    }

    if ($hasUpperCase === 1) {
        $characters .= "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    }

    if ($hasNumbers === 1) {
        $characters .= "0123456789";
    }

    if ($hasSymbols === 1) {
        $characters .= "!@#$%^&*()-_=+";
    }

    if ($characters === "") {
        return "";
    }

    $password = "";

    for ($i = 0; $i < $size; $i++) {
        $index = random_int(0, strlen($characters) - 1);
        $password .= $characters[$index];
    }

    return $password;
}

$password = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasLowerCase = (int) htmlspecialchars($_POST["hasLowerCase"] ?? "0");
    $hasUpperCase = (int) htmlspecialchars($_POST["hasUpperCase"] ?? "0");
    $hasNumbers = (int) htmlspecialchars($_POST["hasNumbers"] ?? "0");
    $hasSymbols= (int) htmlspecialchars($_POST["hasSymbols"] ?? "0");
    $size = (int) htmlspecialchars($_POST["size"] ?? "0");
    $password = generatePassword(
    $size,
    $hasLowerCase,
    $hasUpperCase,
    $hasNumbers,
    $hasSymbols
);
}

if ($size < 8 || $size > 42) {
    $size = DEFAULT_PASSWORD_SIZE;
}

$isUpperCaseChecked = $hasUpperCase === 1 ? 'checked' : '';
$isLowerCaseChecked = $hasLowerCase === 1 ? 'checked' : '';
$isNumbersChecked = $hasNumbers === 1 ? 'checked' : '';
$isSymbolsChecked = $hasSymbols === 1 ? 'checked' : '';

$sizeOptions = generateSelectOptions($size);

$html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEON//PASS - Password Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="system-status">
    <span class="status-dot"></span>
    SYSTEM ONLINE
    <span class="system-version">VER. 2.077</span>
    </div>

<div class="container">
    <form method="POST" action="/">
    <h1 data-text="NEON//PASS">NEON//PASS</h1>

    <div class="options">
    <div>
        <input id="hasUpperCase" name="hasUpperCase" type="checkbox" value="1"
        {$isUpperCaseChecked}
        >
        <label for="hasUpperCase">Majuscules</label>
    </div>

    <div>
        <input id="hasLowerCase" name="hasLowerCase" type="checkbox" value="1"
        {$isLowerCaseChecked}
        >
        <label for="hasLowerCase">Minuscules</label>
    </div>

    <div>
        <input id="hasNumbers" name="hasNumbers" type="checkbox" value="1"
        {$isNumbersChecked}
        >
        <label for="hasNumbers">Chiffres</label>
    </div>

    <div>
        <input id="hasSymbols" name="hasSymbols" type="checkbox" value="1"
        {$isSymbolsChecked}
        >
        <label for="hasSymbols">Symboles</label>
    </div>
    </div>
    <select name="size">
        {$sizeOptions}
    </select>

    <button type="submit" name="generate">Créer</button>

<div class="password-group">

    <label for="password">
        Generated password
    </label>

    <input id="password" name="password" type="text" value="{$password}" readonly 
    placeholder="Waiting for generation..."
    >
</div>
</form>
</div>
</body>
</html>
HTML;

echo $html;
