<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Z62 - ocena zachowania</title>
</head>
<body>
<h1>Z62 - ocena zachowania</h1>
<h2>Autor: Jakub Płudowski</h2>
<hr>

<form action="index.php" method="post">
    <input type="text" name="ocena" id="ocena"><label>podaj ocene</label><br>
    <input type="submit">
</form>

<?php

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ocena = $_POST['ocena'];
    if($ocena==0)
        echo"nieklasyfikowany";
    elseif ($ocena==1||$ocena==2||$ocena==3)
        echo"poprawny";
    elseif ($ocena==4||$ocena==5)
        echo"dobry";
    elseif ($ocena==6)
        echo"wyróżniający";
    else
        echo"niewlasciwa liczba";
}

?>

</body>
</html>
