<?php 
    $villes = [
        ["name" => "Montpellier", "météo" => "ensoleillé", "temp_min" => 4, "temp_max" => 12],
        ["name" => "Quimper", "météo" => "pluie", "temp_min" => 0, "temp_max" => 8],
        ["name" => "Bordeaux", "météo" => "ensoleillé", "temp_min" => 2, "temp_max" => 10],
        ["name" => "Strasbourg", "météo" => "nuageux", "temp_min" => 3, "temp_max" => 11]
    ];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tp météo</h1>
    <form action="" method="post">
        <select name="ville" id="ville">
            <option value="Sélection">Sélectionner une ville</option>
            <?php foreach($villes as $index=>$ville): ?>
                <option value="<?= $index ?>"><?= $ville["name"] ?></option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Voir la météo">
    </form>
        <?php if (isset($_POST["ville"])): ?>
        <section>
            <?php 
            $indexVille = $_POST["ville"];
            $ville = $villes[$indexVille];
            ?>
            <h2><?= $ville["name"] ?></h2>
            <ul>
                <li>Temps : <?= $ville["météo"] ?></li>
                <li>Températures minimales : <?= $ville["temp_min"] ?></li>
                <li>Températures maximales : <?= $ville["temp_max"] ?></li>
            </ul>
        </section>
        <?php endif; ?>
</body>
</html>