<?php
require 'db.php';

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO utilisateurs 
(nom_utilisateur, prenom_utilisateur, email_utilisateur, motdepasse_utilisateur, actif_utilisateur, niveau_utilisateur) 
VALUES (?, ?, ?, ?, 'oui', 'utilisateur')";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $prenom, $email, $password]);

echo "Inscription réussie <a href='login.html'>Se connecter</a>";
?>