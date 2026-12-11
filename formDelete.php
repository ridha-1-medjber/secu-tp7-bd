<?php
    // Ouverture d'un script PHP (cours PHP, slide 58)

    // Session pour lire un éventuel message d'erreur de deletePerson.php (cours PHP, slide 76)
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
    <title>TP7 - Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Supprimer une personne</h2>

        <?php
            // Affichage de l'erreur si elle existe (cours PHP, slides 61 et 67)
            if ($erreur != "") {
                echo "<p class='form_error'>" . htmlspecialchars($erreur) . "</p>";
            }
        ?>

        <p class="form_hint">Entrez l'id (N°) de la personne à supprimer.</p>

        <!-- Exercice 15 : Action="deletePerson.php" Method="POST" (TP7 slide 40) -->
        <form action="deletePerson.php" method="POST">
            <div class="form_group">
                <label class="form_label" for="form_id">ID:</label>
                <!-- name="valId" et id="form_id" imposés par l'énoncé (TP7 slide 40) -->
                <input type="number" name="valId" id="form_id" class="form_field" min="1">
            </div>

            <div class="form_buttons">
                <!-- Bouton Supprimer : envoie le formulaire à deletePerson.php -->
                <button type="submit" class="btn-form">Supprimer</button>
                <!-- Bouton Annuler : retour à index.php (TP7 slide 44) -->
                <a href="index.php" class="btn-form">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
