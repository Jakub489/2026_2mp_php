<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Z65 - równanie kwadratowe</title>
</head>
<body>

<h1>Z65 - równanie kwadratowe</h1>
<h2>Autor: Jakub Płudowski</h2>
<hr>

<form action="index.php" method="post">
    <input type="text" name="a" id="a"><label>podaj a</label><br>
    <input type="text" name="b" id="b"><label>podaj b</label><br>
    <input type="text" name="c" id="c"><label>podaj c</label><br>
    <input type="submit">
</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];

    if (!is_numeric($a) || !is_numeric($b) || !is_numeric($c)) {
        echo "Podaj poprawne liczby!";
    }
    else {

        $a = (float)$a;
        $b = (float)$b;
        $c = (float)$c;

        if ($a == 0) {
            echo "To nie jest równanie kwadratowe!";
        }
        else {

            $delta = $b * $b - 4 * $a * $c;

            echo "Delta wynosi: " . $delta . "<br>";

            if ($delta < 0) {
                echo "Równanie nie ma rozwiązań rzeczywistych.";
            }
            elseif ($delta == 0) {

                $x = -$b / (2 * $a);

                echo "Równanie ma jeden pierwiastek.<br>";
                echo "x = " . $x;

            }
            else {

                $x1 = (-$b - sqrt($delta)) / (2 * $a);
                $x2 = (-$b + sqrt($delta)) / (2 * $a);

                echo "Równanie ma dwa pierwiastki.<br>";
                echo "x1 = " . $x1 . "<br>";
                echo "x2 = " . $x2;

            }
        }
    }
}
?>

</body>
</html>
