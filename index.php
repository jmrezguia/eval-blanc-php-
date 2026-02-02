<?php
require 'db.php';

if(!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

if($_SESSION['token_expire'] < time()) {
    session_destroy();
    header("Location: login.html");
    exit;
}

$user = $_SESSION['user'];

echo "<h2>Bienvenue " . $user['prenom_utilisateur'] . "</h2>";
echo "Nom : " . $user['nom_utilisateur'] . "<br>";
echo "Email : " . $user['email_utilisateur'] . "<br><br>";

echo "<h3>Liste des utilisateurs :</h3>";

$users = $pdo->query("SELECT * FROM utilisateurs");

foreach($users as $u) {
    echo $u['prenom_utilisateur'] . " " . $u['nom_utilisateur'];

    if($u['id_utillisateur'] != $user['id_utillisateur']) {
        echo " <a href='edit.php?id=".$u['id_utillisateur']."'>Modifier</a>";
        echo " <a href='delete.php?id=".$u['id_utillisateur']."'>Supprimer</a>";
    }
    echo "<br>";
}
?>
