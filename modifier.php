
<?php
require_once 'auth.php';
require_once 'connexion.php';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'modifier') {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = 'UPDATE user SET
            full_name = ?,
            email = ?,
            password = ?,
            center_id = ?,
            formation_id = ?
            WHERE id = ?';

    $stmt = $connexion->prepare($sql);

    $stmt->execute([
        $_POST['full_name'],
        $_POST['email'],
        $password,
        $_POST['center_id'],
        $_POST['formation_id'] === '' ? null : $_POST['formation_id'],
        $_SESSION['user_id']
    ]);

    header('Location: profil.php');
    exit;
}
