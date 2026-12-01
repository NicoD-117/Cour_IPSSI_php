<?php 
    $user = [
       'first_name' => 'Prénom', 
       'last_name' => 'Nom',
       'email' => 'email@email.com'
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
    <h1>Bonjour, je m'appelle <?= $user['first_name']?> <?=$user['last_name'] ?>  </h1>
    <p>Mon email : <?= $user['email'] ?></p>
</body>
</html>

