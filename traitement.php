<?php
// traitement.php

// Vérifier si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sécuriser les entrées
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $prenom = htmlspecialchars(trim($_POST["prenom"]));
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $date_naissance = $_POST["date_naissance"];
    $genre = $_POST["genre"];

    // Vérification des champs obligatoires
    if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($confirm_password)) {
        echo "Tous les champs obligatoires doivent être remplis.";
        exit;
    }

    // Vérification de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Adresse e-mail invalide.";
        exit;
    }

    // Vérification des mots de passe
    if ($password !== $confirm_password) {
        echo "Les mots de passe ne correspondent pas.";
        exit;
    }

    // Hashage du mot de passe pour la sécurité
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Exemple d'affichage (à remplacer par une insertion en base de données)
    echo "<h2>Inscription réussie !</h2>";
    echo "Bienvenue, " . $prenom . " " . $nom . "<br>";
    echo "Votre e-mail : " . $email . "<br>";
    echo "Date de naissance : " . $date_naissance . "<br>";
    echo "Genre : " . $genre . "<br>";

    // Ici tu pourrais ajouter :
    // - Une insertion dans une base MySQL
    // - L'envoi d'un e-mail de confirmation
}
else {
    echo "Méthode de soumission invalide.";
}
?>
