<?php
require 'db.php';

if(isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM utilisateurs WHERE email_utilisateur = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);
$user = $stmt->fetch();

if($user && password_verify($password, $user['motdepasse_utilisateur'])) {
    $_SESSION['user'] = $user;
    $_SESSION['token'] = bin2hex(random_bytes(32));
    $_SESSION['token_expire'] = time() + 3600;

    setcookie("user_email", $email, time()+3600);

    header("Location: index.php");
} else {
    echo "Identifiants incorrects";
}
?>
