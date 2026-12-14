<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>T84a - data ostatnich odwiedzin na stronie</title>
</head>
<body>

<h1>T84a - data ostatnich odwiedzin na stronie</h1>
<h2>Autor: Jakub Płudowski</h2>
<hr>



<?php
$data = date("Y-m-d H:i:s");

setcookie("pismo", "Na skróty", time()+3600, "/", "localhost", false);
setcookie("date", $data, time()+3600, "/", "localhost", false);

if(isset($_COOKIE["pismo"])) {
    echo "<p>Jesteś naszym stałym klientem.</p>";
    echo "<p>Data zapisania ciasteczka: " . $_COOKIE["date"] . "</p>";
} else {
    echo "<p>Witamy po raz pierwszy na naszej stronie.</p>";
    echo "<p>Data zapisania ciasteczka: " . $data . "</p>";
}
?>

</body>
</html>
