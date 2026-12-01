<?php 

    $prix = 1000;
    $tva = 20;

    function prix_tva(float $prix, float $tva ):float
    {
        return $prix + (($prix * $tva) /100);
    }

    $prix_ttc = prix_tva( $prix, $tva );
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
        <li>Prix HT : <?= $prix ?>€</li>
        <li>Taux TVA : <?= $tva ?>%</li>
        <li>Prix TTC : <?= $prix_ttc ?>€</li>
    </ul>
</body>
</html>