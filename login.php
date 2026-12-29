<?php
session_start();
require_once 'connexion.php';
$message='';
if ($_SERVER['REQUEST_METHOD']=='POST') {
$email =$_POST['email'];
$password=$_POST['password'];

if (filter_var($email,FILTER_VALIDATE_EMAIL)){
    $sql='select id,email,password from user where email =?';
    $stmt=$connexion->prepare($sql);
    $stmt->bindParam(1,$email);
    $stmt->execute();
    $result=$stmt->fetch(PDO::FETCH_ASSOC);
    if ($result && password_verify($password,$result['password'])) {
        $sql='insert into login (user_id) value (?)';
        $stmt_user=$connexion->prepare($sql);
        $stmt_user->bindParam(1,$result['id']);
        $stmt_user->execute();
        $_SESSION['user_id']=$result['id'];
        header('location:profil.php');
        exit;
    }else{
        $message='email o pwd incorrect';
    }
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">

        <div class="login-logo">🔐</div>

        <h1>Connexion</h1>
        <p class="login-subtitle">Bienvenue dans votre espace membre</p>

        <form method="POST" action="">

            <div class="login-group">
                <label>Email :</label>
                <input type="email" name="email" placeholder="Votre email" required>
            </div>

            <div class="login-group">
                <label>Mot de passe :</label>
                <input type="password" name="password" placeholder="Votre mot de passe" required>
            </div>

            <button type="submit" class="login-button">Se connecter</button>

        </form>

        <p class="login-footer">
            Vous n'avez pas de compte ?
            <a href="register.php">S'inscrire</a>
        </p>

        <p><?= htmlspecialchars($message) ?></p>

    </div>
</div>

</body>
</html>