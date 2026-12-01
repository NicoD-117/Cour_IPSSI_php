<?php 
$prenom ="John";
$age = 10;
// echo $prenom;

?>

<h1>Le prénom est : <?=$prenom?> </h1>

<?php 
    if ($age >= 18) {
        echo "Vous pouvez jouer à GTA VI";
    } else {
        echo "Vous ne pouvez pas jouer à GTA VI";
    }
?>

