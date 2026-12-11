<?php
    // Fichier de connexion partagé : chaque page l'inclut avec require_once (cours PHP, slide 58 : PHP dans un fichier)
    // Les paramètres MySQL sont ceux imposés par l'énoncé (TP7 slide 2)
    // Host: localhost, Port: 3306, User: root, Password: (vide)
    $db_host = "localhost";
    $db_port = 3306;
    $db_user = "root";
    $db_pass = "";
    $db_name = "db_persons";   // Nom de la base imposé (TP7 slide 11, exercice 4)

    // mysqli lève des exceptions en cas d'erreur SQL, ce qui permet de les attraper avec try / catch
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        // Connexion au serveur MySQL, sans choisir la base : on veut pouvoir la créer si elle n'existe pas (TP7 slide 9)
        $conn = new mysqli($db_host, $db_user, $db_pass, "", $db_port);
        $conn->set_charset("utf8mb4");

        // Exercice 4 : création de la base db_persons (TP7 slide 11)
        $conn->query("CREATE DATABASE IF NOT EXISTS db_persons");

        // Exercice 6 : on sélectionne la base avec USE (TP7 slide 15)
        $conn->select_db($db_name);

        // Exercice 6 : création de la table person (TP7 slide 15)
        // Colonnes exactes de l'énoncé : id INT PRIMARY KEY, nom/prenom VARCHAR(20), points FLOAT
        $conn->query(
            "CREATE TABLE IF NOT EXISTS person (
                id INT PRIMARY KEY,
                nom VARCHAR(20),
                prenom VARCHAR(20),
                points FLOAT
            )"
        );

        // Table neuve (vide) : on insère les 3 lignes de l'affichage initial (TP7 slide 43)
        // Requête SELECT COUNT(*) (TP7 slide 23)
        $res = $conn->query("SELECT COUNT(*) AS total FROM person");
        $row = $res->fetch_assoc();
        if ((int) $row["total"] == 0) {
            // Requête INSERT INTO ... VALUES (TP7 slide 23, exercice 10)
            $conn->query("INSERT INTO person (id, nom, prenom, points) VALUES
                (1, 'nom1', 'prenom1', 5),
                (2, 'nom2', 'prenom2', 10),
                (3, 'nom3', 'prenom3', 15)");
        }
    } catch (mysqli_sql_exception $e) {
        // Serveur MySQL éteint ou mauvais paramètres : message clair au lieu d'une erreur PHP brute
        http_response_code(500);
        die("Connexion MySQL impossible. Vérifiez que MySQL est démarré (localhost:3306, root, sans mot de passe).");
    }
?>
