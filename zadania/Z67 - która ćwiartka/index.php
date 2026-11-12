
<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Z67 - która ćwiartka</title>
</head>
<body>

<h1>Z67 - która ćwiartka</h1>
<h2>Autor: Jakub Płudowski</h2>
<hr>

<form action="index.php" method="post">
    <label>Podaj a:</label>
    <input type="number" step="any" name="a" required>
    <br>

    <label>Podaj b:</label>
    <input type="number" step="any" name="b" required>
    <br>

    <input type="submit" value="Oblicz">
</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $a = $_POST['a'];
    $b = $_POST['b'];

    if (!is_numeric($a) || !is_numeric($b)) {
        echo "Liczby nie są numeryczne";
    }
    else {

        $a = (float)$a;
        $b = (float)$b;

        echo "<h3>Równanie prostej:</h3>";
        echo "y = " . $a . "x + (" . $b . ")<br>";

        echo "<h3>Wykres przebiega przez ćwiartki:</h3>";

        if ($a > 0 && $b > 0) {
            echo "I, II i III";
        }
        elseif ($a > 0 && $b < 0) {
            echo "I, III i IV";
        }
        elseif ($a < 0 && $b > 0) {
            echo "I, II i IV";
        }
        elseif ($a < 0 && $b < 0) {
            echo "II, III i IV";
        }
        elseif ($a == 0 && $b > 0) {
            echo "I i II";
        }
        elseif ($a == 0 && $b < 0) {
            echo "III i IV";
        }
        elseif ($a > 0 && $b == 0) {
            echo "I i III";
        }
        elseif ($a < 0 && $b == 0) {
            echo "II i IV";
        }
        else {
            echo "Prosta pokrywa się z osią X.";
        }
    }
}

?>

</body>
</html>
