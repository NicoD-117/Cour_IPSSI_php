<?php 
    $userName = "Nicolas";
    $score = 150;

    if ($score < 100) {
        echo "Il faut au moins 100 points pour acceder au niveau bonus.";
    } else {
        echo "Bienvenue dans le niveau bonus, $userName ";
    }
?>