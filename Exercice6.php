<?php 

    $longueur = 3;
    $largeur = 3;
    function surface(float $longueur, float $largeur ):float
    {
        return $longueur * $largeur;
    }

    $resultat = surface($longueur, $largeur);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <!--   <form action="" method="get">
        Longueur: <input type="text" name="longueur"><br>
        largeur: <input type="text" name="largeur"><br>
        <input type="submit">
    </form> -->

<p>Avec une surface de longueur : <?= $longueur ?> et de largueur : <?= $largeur ?>, est égale à <?= $resultat ?> m²</p>




</body>
</html>