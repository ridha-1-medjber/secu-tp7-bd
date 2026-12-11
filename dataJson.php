<?php
    // Ouverture d'un script PHP (cours PHP, slide 58)

    // Connexion MySQL : variable $conn (TP7 slide 9)
    require_once "db.php";

    // Lecture de toutes les lignes de la table person (TP7 slides 23 et 30)
    $result = $conn->query("SELECT nom, prenom, points FROM person ORDER BY id");

    // Tableau de tableaux associatifs nom / prenom / points (cours PHP, slide 64)
    $persons = $result->fetch_all(MYSQLI_ASSOC);

    // MySQL renvoie les points sous forme de texte : on les convertit en nombre avec un casting (cours PHP, slide 62)
    // pour obtenir "points": 5 et non "points": "5" dans le JSON
    foreach ($persons as $i => $person) {
        $persons[$i]["points"] = $person["points"] + 0;
    }

    // Nombre de lignes avec count() (cours PHP, slide 65)
    $lignes = count($persons);

    // Total des points avec une boucle foreach (cours PHP, slides 60, 66 et 69)
    $points = 0;
    foreach ($persons as $person) {
        $points += $person["points"];
    }

    // Les 3 variables $persons, $lignes et $points dans un tableau associatif (cours PHP, slide 64)
    $data = [
        "data" => $persons,
        "lignes" => $lignes,
        "points" => $points
    ];

    // json_encode() transforme le tableau en texte JSON (fonction native, cours PHP, slide 57)
    // JSON_UNESCAPED_UNICODE garde les accents lisibles ; | combine deux options (cours PHP, slide 66)
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP7 - Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page json_page">
        <h2>dataJson.php</h2>

        <!-- Affichage du JSON avec echo ; htmlspecialchars() protège l'affichage (cours PHP, slides 57 et 61) -->
        <p id="json_content"><?php echo htmlspecialchars($json); ?></p>

        <div class="form_buttons">
            <!-- Bouton Retour : revient à index.php (TP7 slide 44) -->
            <a href="index.php" class="btn-form">Retour</a>
        </div>
    </div>
</body>
</html>
