<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Exercice 10 : Post</h1>
    <?php if (isset($_POST["nom"]) && isset($_POST["prenom"])): ?>
        <section>
            <?php if (is_null($_POST["nom"]) || empty($_POST["nom"])): ?>
                <h3 style="color: red;">Les champs sont vides, recommencez</h3>
                <form action="" method="post">
                    <input type="text" name="nom" id="nom" placeholder="Entrer votre nom" required>
                    <input type="text" name="prenom" id="prenom" placeholder="Entrer votre prénom" required>
                    <input type="submit" value="Envoyer">
                </form>
                <?php else: ?>
            <h2>Affichage des données</h2>
            <ul>
                <li>Nom : <?= $_POST["nom"] ?></li>
                <li>Prénom : <?= $_POST["prenom"] ?></li>
            </ul>
            <p>Bonjour <?= $_POST["nom"] ?> <?= $_POST["prenom"] ?></p>
            <?php endif; ?>
        </section>
        <?php else: ?>
        <form action="" method="post">
            <input type="text" name="nom" id="nom" placeholder="Entrer votre nom" required>
            <input type="text" name="prenom" id="prenom" placeholder="Entrer votre prénom" required>
            <input type="submit" value="Envoyer">
        </form>
        <?php endif; ?>
</body>
</html>