<?php
    // Ouverture d'un script PHP (cours PHP, slide 58)

    // Session pour lire un éventuel message d'erreur de addPerson.php (cours PHP, slide 76)
    session_start();

    // Message d'erreur vide par défaut (cours PHP, slide 60)
    $erreur = "";

    // Condition if + isset() sur $_SESSION (cours PHP, slides 67 et 76)
    if (isset($_SESSION["erreur"])) {
        $erreur = $_SESSION["erreur"];
        unset($_SESSION["erreur"]);   // le message ne s'affiche qu'une fois
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP7 - Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Ajouter une personne</h2>

        <?php
            // Affichage de l'erreur si elle existe (cours PHP, slides 61 et 67)
            if ($erreur != "") {
                echo "<p class='form_error'>" . htmlspecialchars($erreur) . "</p>";
            }
        ?>

        <!-- Exercice 13 : Action="addPerson.php" Method="POST" (TP7 slide 32) -->
        <form action="addPerson.php" method="POST">
            <div class="form_group">
                <label class="form_label" for="form_nom">Nom:</label>
                <!-- name="valNom" et id="form_nom" imposés par l'énoncé (TP7 slide 32) -->
                <input type="text" name="valNom" id="form_nom" class="form_field">
            </div>
            <div class="form_group">
                <label class="form_label" for="form_prenom">Prénom:</label>
                <input type="text" name="valPrenom" id="form_prenom" class="form_field">
            </div>
            <div class="form_group">
                <label class="form_label" for="form_points">Points:</label>
                <input type="number" name="valPoints" id="form_points" class="form_field" step="any" min="0">
            </div>

            <div class="form_buttons">
                <!-- Bouton Ajouter : envoie le formulaire à addPerson.php -->
                <button type="submit" class="btn-form">Ajouter</button>
                <!-- Bouton Annuler : retour à index.php (TP7 slide 44) -->
                <a href="index.php" class="btn-form">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
