<?php 
    $produits = [
        ['titre_produit' => 'produit_1', 'annee_produit' => 'année_1', 'categorie_produit' => 'catégorie_1'],
        ['titre_produit' => 'produit_2', 'annee_produit' => 'année_2', 'categorie_produit' => 'catégorie_2'],
        ['titre_produit' => 'produit_3', 'annee_produit' => 'année_3', 'categorie_produit' => 'catégorie_3'],
        ['titre_produit' => 'produit_4', 'annee_produit' => 'année_4', 'categorie_produit' => 'catégorie_4']
    ];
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
        <h1>Voici la liste de tous les produits : </h1>
        <!-- Méthode 1 -->
        <?php 
            foreach ($produits as $produit) {
                echo "<li>" . " || " . $produit["titre_produit"] . " || " . $produit["annee_produit"] . " || " . $produit["categorie_produit"] . " || " . "</li>";
            }
        ?>
        <p>----------------------------------------------</p>

        <!-- Méthode 2 => à favoriser -->
        <?php foreach ($produits as $produit): ?>
        <li> || <?= $produit["titre_produit"] ?> || <?= $produit["annee_produit"] ?> || <?= $produit["categorie_produit"] ?> ||</li>
        <?php endforeach; ?>

    </ul>
</body>
</html>