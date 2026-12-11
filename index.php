<?php
    // Ouverture d'un script PHP (cours PHP, slide 58)

    // Session : uniquement pour transmettre les messages entre les pages (cours PHP, slide 76)
    session_start();

    // Connexion à MySQL et accès à la variable $conn (TP7 slide 9)
    require_once "db.php";

    // Exercice 12 / 15 : sélection de toutes les lignes de la table person (TP7 slides 23 et 30)
    // ORDER BY id : affichage dans l'ordre des numéros
    $result = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

    // fetch_all(MYSQLI_ASSOC) donne un tableau de tableaux associatifs nom / prenom / points (cours PHP, slide 64)
    $persons = $result->fetch_all(MYSQLI_ASSOC);

    // Nombre de lignes : fonction essentielle count() (cours PHP, slide 65)
    $lignes = count($persons);

    // Total des points : variable initialisée à 0 puis boucle foreach (cours PHP, slides 60 et 69)
    $points = 0;
    foreach ($persons as $person) {
        // Affectation combinée += (cours PHP, slide 66)
        $points += $person["points"];
    }

    // Message de succès éventuel envoyé par une autre page (cours PHP, slide 76)
    $message = "";
    if (isset($_SESSION["message"])) {
        $message = $_SESSION["message"];
        unset($_SESSION["message"]);
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP7 - Gestion Persons (PHP + MySQL)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Le code PHP est mélangé avec du HTML (cours PHP, slide 58) -->
    <div id="table_container">

        <?php
            // Affichage du message de succès s'il existe (cours PHP, slide 67 : condition if)
            if ($message != "") {
                echo "<p class='form_success'>" . htmlspecialchars($message) . "</p>";
            }
        ?>

        <!-- Mêmes id et classes que dans le TP4 / TP6 -->
        <table id="persons_table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Points</th>
                    <th>Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    // Boucle foreach sur les lignes lues dans MySQL (cours PHP, slide 69)
                    foreach ($persons as $person) {

                        // htmlspecialchars() protège l'affichage contre les caractères spéciaux (cours PHP, slide 57)
                        $nom = htmlspecialchars($person["nom"]);
                        $prenom = htmlspecialchars($person["prenom"]);

                        // Le N° affiché est l'id MySQL : c'est lui qu'on tape dans formUpdate / formDelete
                        // Lignes de classe row, colonnes : col_number, col_text, col_text, col_number, col_chkbox
                        echo "<tr class='row'>";
                        echo "<td class='col_number'>" . $person["id"] . "</td>";
                        echo "<td class='col_text'>" . $nom . "</td>";
                        echo "<td class='col_text'>" . $prenom . "</td>";
                        echo "<td class='col_number'>" . $person["points"] . "</td>";
                        echo "<td class='col_chkbox'><input type='checkbox'></td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>

        <!-- Espace résumé : p1 = nombre de lignes, p3 = total des points -->
        <div id="container_summary">
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <!-- Boutons de contrôle : chaque bouton ouvre la page correspondante (TP7 slide 44) -->
        <div id="container_btn">
            <form action="dataJson.php" method="get">
                <button type="submit" id="btn_console" class="btn-consol">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="get">
                <button type="submit" id="btn_del" class="btn-del">Supprimer</button>
            </form>
            <form action="formUpdate.php" method="get">
                <button type="submit" id="btn_upd" class="btn-upd">Modifier</button>
            </form>
            <form action="formAdd.php" method="get">
                <button type="submit" id="btn_add" class="btn-add">Ajouter</button>
            </form>
        </div>

    </div>
</body>
</html>
