
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Exercice 9</h1>

    <?php 
        if (isset ($_GET["nom"])) {
            if (is_null($_GET["nom"]) || empty($_GET["nom"])) {
                echo "le paramètre nom est vide dans l'url"; 
            } else {
                echo htmlspecialchars("Joyeux anniversaire " . $_GET["nom"] . " !");
            }
        } else {
            echo "le paramètre nom n'est pas présent dans l'url";
        };

    ?>
    
</body>
</html>