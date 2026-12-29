
<?php
require_once 'connexion.php';

// Récupérer les formations
$sql_formation = 'SELECT id, nom_formation FROM formations';
$stmt_formation = $connexion->prepare($sql_formation);
$stmt_formation->execute();
$formations = $stmt_formation->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les centres
$sql_center = 'SELECT id, nom FROM center';
$stmt_center = $connexion->prepare($sql_center);
$stmt_center->execute();
$center = $stmt_center->fetchAll(PDO::FETCH_ASSOC);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $formation_id = $_POST['formation_id'];
    $center_id = $_POST['center_id'];

    if (
        empty($full_name) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        empty($password) ||
        empty($formation_id) ||
        empty($center_id)
    ) {
        $message = 'Vérifiez toutes les informations.';

    } else {

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = 'INSERT INTO user
        (full_name, email, password, center_id, formation_id)
        VALUES (?, ?, ?, ?, ?)';

        $stmt = $connexion->prepare($sql);

        $stmt->bindParam(1, $full_name);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(3, $password);
        $stmt->bindParam(4, $center_id);
        $stmt->bindParam(5, $formation_id);

        if ($stmt->execute()) {
            $message = 'La création est réussie !';
        }
        header('location:login.php');
    }
}
?>

  <!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte | Espace Membre</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>


<div class="container">
    <div class="register-card">

        <div class="logo">🍎</div>

        <h1>Créer un compte</h1>
        <p class="subtitle">Rejoignez notre espace membre</p>

        <form method="POST" action="">

            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="full_name"
                       placeholder="Votre nom complet" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       placeholder="exemple@gmail.com" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password"
                       placeholder="Votre mot de passe" required>
            </div>

            <div class="form-group">
                <label>Centre</label>
                <select name="center_id" required>
                    <option value="">Choisir un centre</option>

                    <?php foreach ($center as $cente): ?>
                        <option value="<?= $cente['id'] ?>">
                            <?= htmlspecialchars($cente['nom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Formation</label>
                <select name="formation_id" required>
                    <option value="">Choisir une formation</option>

                    <?php foreach ($formations as $formation): ?>
                        <option value="<?= $formation['id'] ?>">
                            <?= htmlspecialchars($formation['nom_formation']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>
            <button type="submit">Créer mon compte</button>
        </form>

        <p class="login-link">
            Vous avez déjà un compte ?
            <a href="login.php">Se connecter</a>
        </p>

        <p><?= htmlspecialchars($message) ?></p>

    </div>
</div>

</body>

</html>