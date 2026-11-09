<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="style.css">

    <title>Zadanie T83 - zaprojektuj własne trampki
    </title>
</head>
<body>

<h1>Formularz konkursu "Podrasuj swoje buty!"</h1>
<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Assumenda beatae culpa eveniet. Consectetur, enim in inventore maxime possimus quo tempora!</p>

<form action="index.php" method="post">
    <p>podstawowe dane</p>
    <label>imię i nazwisko</label><input type="text" name="imie" id="imie"><br>
    <label>E-mail</label><input type="email" name="mail" id="mail"><br>
    <label>nr. telefonu</label><input type="number" name="telefon" id="telefon"><br>
    <p>moje buty sa takie:</p><br>
    <input type="text" name="opinia" id="opinia"><br><br>

    <h2>Zaprojektuj własne trampki</h2>

    <p>Kolor (wybierz jeden)</p>
    <input type="radio" name="kolor" value="czerwony"> Czerwony<br>
    <input type="radio" name="kolor" value="niebieski"> Niebieski<br>
    <input type="radio" name="kolor" value="czarny"> Czarny<br>
    <input type="radio" name="kolor" value="srebrny"> srebrny<br><br>

    <p>Opcje (możesz wybrać kilka)</p>
    <input type="checkbox" name="opcje[]" value="sznurówki"> Kolorowe sznurówki<br>
    <input type="checkbox" name="opcje[]" value="napisy"> Własny napis<br>
    <input type="checkbox" name="opcje[]" value="grafika"> Grafika na butach<br>
    <input type="checkbox" name="opcje[]" value="świecące"> Świecące elementy<br><br>

    <p>Wybierz rozmiar!</p>
    <input type="number" name="rozmiar" min="30" max="50"><br><br>

    <input type="submit" value="podrasuj swoje buty!" name="oblicz" id="oblicz"><input type="reset" value="reset" name="reset" id="reset">

</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $imie = $_POST['imie'];
    $numer = $_POST['telefon'];
    $mail = $_POST['mail'];
    $opinia = $_POST['opinia'];
    $kolor = $_POST['kolor'] ?? 'Nie wybrano';
    $opcje = $_POST['opcje'] ?? [];
    $rozmiar = $_POST['rozmiar'];

    echo "<h2>Twoje zamówienie:</h2>";

    echo "Imię i nazwisko: $imie <br>";
    echo "Numer telefonu: $numer <br>";
    echo "E-mail: $mail <br>";
    echo "Moje buty są takie: $opinia <br>";
    echo "Wybrany kolor: $kolor <br>";

    echo "Wybrane opcje: ";

    foreach ($opcje as $opcja) {
        echo "$opcja, ";
    }

    echo "<br>Rozmiar: $rozmiar";

}


?>

</body>
</html>
