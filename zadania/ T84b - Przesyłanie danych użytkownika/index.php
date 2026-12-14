<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        T84b - Przesyłanie danych użytkownika</title>
</head>
<body>

<h1>
    T84b - Przesyłanie danych użytkownika</h1>
<h2>Autor: Jakub Płudowski</h2>
<hr>

<form action="index.php" method="post">
    <label>podaj imie</label><input type="text" name="imie" id="imie"><br>
    <label>podaj nazwisko</label><input type="text" name="nazwisko" id="nazwisko"><br>
    <label>podaj date urodzenia</label><input type="date" name="urodziny" id="urodziny"><br>
    <input type="submit">
</form>



<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];
    $urodziny = $_POST['urodziny'];

    setcookie("imie", $imie, time() + 3600, "/");
    setcookie("nazwisko", $nazwisko, time() + 3600, "/");
    setcookie("urodziny", $urodziny, time() + 3600, "/");
}

if (isset($_COOKIE['imie']) && isset($_COOKIE['urodziny'])) {

    echo "<p>Witaj " . htmlspecialchars($_COOKIE['imie']) . "!</p>";

    echo "<p>Twoja data urodzenia: " .
        htmlspecialchars($_COOKIE['urodziny']) . "</p>";


    $dzisiaj = new DateTime();
    $urodziny = new DateTime($_COOKIE['urodziny']);

    $urodziny->setDate(
        $dzisiaj->format('Y'),
        $urodziny->format('m'),
        $urodziny->format('d')
    );
    if ($urodziny < $dzisiaj) {
        $urodziny->modify('+1 year');
    }
    $roznica = $dzisiaj->diff($urodziny);

    echo "<p>Do następnych urodzin zostało: "
        . $roznica->days . " dni.</p>";

} else {
    echo "<p>Witamy po raz pierwszy na naszej stronie.</p>";
}

?>



</body>
</html>
