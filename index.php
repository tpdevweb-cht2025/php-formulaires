<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form {
            max-width: 250px;
        }

        form>div {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <h1>Formulaire de demande de renseignements</h1>
    <form action="request.php" method="POST">
        <div>
            <label for="nom">Nom : </label>
            <input type="text" name="nom" placeholder="Ex: Dupont" id="nom" value="Jean">
        </div>
        <div>
            <label for="prenom">Prénom : </label>
            <input type="text" name="prenom" placeholder="Ex: Jean" id="prenom" value="Dupont">
        </div>
        <div>
            <label for="email">Email : </label>
            <input type="email" name="email" placeholder="ex: jean.dupont@laposte.net" id="email" value="jean.dupont@laposte.net" required>
            <?php
            if (!empty($_GET["email"])) {
                if ($_GET["email"] === "error") {
                    echo "<p style='color:red'>Erreur lors de la saisie de l'email</p>";
                }
            } ?>
        </div>
        <div>
            <label for="message">Message : </label>
            <textarea name="message" id="message"></textarea>
        </div>
        <div>
            <input type="submit" name="submit" value="Envoyer">
        </div>
    </form>
</body>

</html