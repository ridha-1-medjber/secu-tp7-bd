<?php
    // Script PHP seul : il traite le formulaire de formAdd.php (cours PHP, slide 58)

    // Session pour transmettre erreurs et messages (cours PHP, slide 76)
    session_start();

    // Accès direct sans formulaire : retour à l'accueil. Superglobale $_SERVER (cours PHP, slide 76)
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: index.php");
        exit;
    }

    // Connexion MySQL : variable $conn (TP7 slide 9)
    require_once "db.php";

    // Exercice 13 : récupération des données reçues par POST avec $_POST (TP7 slide 33, cours PHP slide 76)
    // ?? donne "" si le champ est absent ; trim() enlève les espaces autour
    $nom = trim($_POST["valNom"] ?? "");
    $prenom = trim($_POST["valPrenom"] ?? "");
    $points = trim($_POST["valPoints"] ?? "");

    // ---------- Validation côté serveur ----------
    $erreur = "";

    // Conditions if / elseif (cours PHP, slide 67) et opérateur logique || (cours PHP, slide 66)
    if ($nom == "" || $prenom == "" || $points == "") {
        $erreur = "Veuillez remplir tous les champs !";
    } elseif (mb_strlen($nom) > 20 || mb_strlen($prenom) > 20) {
        // Les colonnes nom et prenom sont des VARCHAR(20) (TP7 slide 15)
        $erreur = "Le nom et le prénom ne doivent pas dépasser 20 caractères !";
    } elseif (!is_numeric($points) || $points < 0) {
        // Les points sont un FLOAT : un nombre positif ou nul suffit
        $erreur = "Les points doivent être un nombre positif !";
    }

    if ($erreur != "") {
        $_SESSION["erreur"] = $erreur;
        header("Location: formAdd.php");
        exit;
    }

    // La colonne id n'est pas AUTO_INCREMENT (TP7 slide 15) : on calcule le prochain id = MAX(id) + 1
    // COALESCE donne 0 si la table est vide
    $res = $conn->query("SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM person");
    $next_id = (int) $res->fetch_assoc()["next_id"];

    // Exercice 13 : INSERT INTO ... VALUES (TP7 slides 23 et 33)
    // Requête préparée : les ? évitent les injections SQL
    $stmt = $conn->prepare("INSERT INTO person (id, nom, prenom, points) VALUES (?, ?, ?, ?)");

    // bind_param : i = entier, s = chaîne, d = nombre décimal. Casting (float) (cours PHP, slide 62)
    $points_f = (float) $points;
    $stmt->bind_param("issd", $next_id, $nom, $prenom, $points_f);
    $stmt->execute();

    // Message de succès affiché par index.php (cours PHP, slide 76)
    $_SESSION["message"] = "Personne ajoutée avec succès (id " . $next_id . ").";

    // Redirection vers la page d'accueil avec header('Location: ...') (TP7 slide 33)
    header("Location: index.php");
    exit;
?>
