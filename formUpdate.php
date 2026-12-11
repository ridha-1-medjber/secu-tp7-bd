<?php
    // Ouverture d'un script PHP (cours PHP, slide 58)

    // Session pour lire un éventuel message d'erreur de updatePerson.php (cours PHP, slide 76)
    session_start();

    $erreur = "";

    // Condition if + isset() sur $_SESSION (cours PHP, slides 67 et 76)
    if (isset($_SESSION["erreur"])) {
        $erreur = $_SESSION["erreur"];
        unset($_SESSION["erreur"]);
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP7 - Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Modifier une personne</h2>

        <?php
            // Affichage de l'erreur si elle existe (cours PHP, slides 61 et 67)
            if ($erreur != "") {
                echo "<p class='form_error'>" . htmlspecialchars($erreur) . "</p>";
            }
        ?>

        <p class="form_hint">Entrez l'id (N°) de la personne à modifier et ses nouvelles valeurs.</p>

        <!-- Exercice 14 : Action="updatePerson.php" Method="POST" (TP7 slide 36) -->
        <form action="updatePerson.php" method="POST">
            <div class="form_group">
                <label class="form_label" for="form_id">id:</label>
                <!-- name="valId" et id="form_id" imposés par l'énoncé (TP7 slide 36) -->
                <input type="number" name="valId" id="form_id" class="form_field" min="1">
            </div>
            <div class="form_group">
                <label class="form_label" for="form_nom">Nom:</label>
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
                <!-- Bouton Modifier : envoie le formulaire à updatePerson.php -->
                <button type="submit" class="btn-form">Modifier</button>
                <!-- Bouton Annuler : retour à index.php (TP7 slide 44) -->
                <a href="index.php" class="btn-form">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
