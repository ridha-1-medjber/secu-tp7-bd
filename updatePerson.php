<?php
    // Script PHP seul : il traite le formulaire de formUpdate.php (cours PHP, slide 58)

    // Session pour transmettre erreurs et messages (cours PHP, slide 76)
    session_start();

    // Accès direct sans formulaire : retour à l'accueil. Superglobale $_SERVER (cours PHP, slide 76)
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: index.php");
        exit;
    }

    // Connexion MySQL : variable $conn (TP7 slide 9)
    require_once "db.php";

    // Exercice 14 : récupération des données POST avec $_POST (TP7 slide 37, cours PHP slide 76)
    $id = trim($_POST["valId"] ?? "");
    $nom = trim($_POST["valNom"] ?? "");
    $prenom = trim($_POST["valPrenom"] ?? "");
    $points = trim($_POST["valPoints"] ?? "");

    // ---------- Validation côté serveur ----------
    $erreur = "";

    // Conditions if / elseif (cours PHP, slide 67)
    if ($id == "" || $nom == "" || $prenom == "" || $points == "") {
        $erreur = "Veuillez remplir tous les champs !";
    } elseif (!ctype_digit($id) || (int) $id < 1) {
        // ctype_digit() : l'id doit être un entier positif
        $erreur = "L'id doit être un entier positif !";
    } elseif (mb_strlen($nom) > 20 || mb_strlen($prenom) > 20) {
        // VARCHAR(20) (TP7 slide 15)
        $erreur = "Le nom et le prénom ne doivent pas dépasser 20 caractères !";
    } elseif (!is_numeric($points) || $points < 0) {
        $erreur = "Les points doivent être un nombre positif !";
    } else {
        // Vérifier que l'id existe : SELECT ... WHERE id = ? (TP7 slide 23)
        $id_int = (int) $id;   // casting (cours PHP, slide 62)
        $check = $conn->prepare("SELECT id FROM person WHERE id = ?");
        $check->bind_param("i", $id_int);
        $check->execute();
        if ($check->get_result()->num_rows == 0) {
            $erreur = "Aucune personne ne porte l'id " . $id . " !";
        }
    }

    if ($erreur != "") {
        $_SESSION["erreur"] = $erreur;
        header("Location: formUpdate.php");
        exit;
    }

    // Exercice 14 : UPDATE person SET ... WHERE id = ... (TP7 slides 23 et 37)
    $stmt = $conn->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
    $points_f = (float) $points;   // casting (cours PHP, slide 62)
    $stmt->bind_param("ssdi", $nom, $prenom, $points_f, $id_int);
    $stmt->execute();

    // Message de succès affiché par index.php (cours PHP, slide 76)
    $_SESSION["message"] = "Personne " . $id_int . " modifiée avec succès.";

    // Redirection vers la page d'accueil (TP7 slide 37)
    header("Location: index.php");
    exit;
?>
