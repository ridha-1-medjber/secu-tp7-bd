<?php
    // Script PHP seul : il traite le formulaire de formDelete.php (cours PHP, slide 58)

    // Session pour transmettre erreurs et messages (cours PHP, slide 76)
    session_start();

    // Accès direct sans formulaire : retour à l'accueil. Superglobale $_SERVER (cours PHP, slide 76)
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: index.php");
        exit;
    }

    // Connexion MySQL : variable $conn (TP7 slide 9)
    require_once "db.php";

    // Exercice 15 : lecture du champ valId envoyé en POST (TP7 slide 41, cours PHP slide 76)
    $id = trim($_POST["valId"] ?? "");

    // ---------- Validation côté serveur ----------
    $erreur = "";

    // Conditions if / elseif (cours PHP, slide 67), opérateurs || et ! (cours PHP, slide 66)
    if ($id == "" || !ctype_digit($id) || (int) $id < 1) {
        $erreur = "Veuillez saisir un id valide (entier positif) !";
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
        header("Location: formDelete.php");
        exit;
    }

    // Exercice 15 : DELETE FROM person WHERE id = ... (TP7 slides 23 et 41)
    $stmt = $conn->prepare("DELETE FROM person WHERE id = ?");
    $stmt->bind_param("i", $id_int);
    $stmt->execute();

    // Message de succès affiché par index.php (cours PHP, slide 76)
    $_SESSION["message"] = "Personne " . $id_int . " supprimée avec succès.";

    // Redirection vers la page d'accueil (TP7 slide 44)
    header("Location: index.php");
    exit;
?>
