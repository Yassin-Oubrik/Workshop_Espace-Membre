<?php
require_once 'connexion.php';
require_once 'auth.php';
if ($_SERVER['REQUEST_METHOD']=='POST' && $_POST['action']==='supprimer') {
    $sql = 'DELETE FROM user WHERE id = ?';
    $stmt=$connexion->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]);
    session_destroy();
    header("Location: login.php");
    exit;
};

?>