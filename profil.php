<?php
require_once 'auth.php';
require_once 'connexion.php';
$message = '';
$sql = 'select id , full_name ,email,password,center_id,formation_id from user where id =?';
$stmt = $connexion->prepare($sql);
$stmt->bindParam(1, $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->fetch(PDO::FETCH_ASSOC);

//formation
$sql = 'SELECT id, nom_formation FROM formations';
$stmt = $connexion->prepare($sql);
$stmt->execute();
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
//center
$sql = 'SELECT id, nom FROM center';
$stmt = $connexion->prepare($sql);
$stmt->execute();
$center = $stmt->fetchAll(PDO::FETCH_ASSOC);
//date
$sql = 'SELECT date_connexion FROM login
        WHERE user_id = ?
        ORDER BY date_connexion DESC
        LIMIT 1';

$stmt = $connexion->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);

$date = $stmt->fetch(PDO::FETCH_ASSOC);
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

            <form method="POST" action="modifier.php">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="full_name" value=<?= htmlspecialchars($res['full_name']) ?>
                        placeholder="Votre nom complet" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value=<?= htmlspecialchars($res['email']) ?>
                        placeholder="exemple@gmail.com" required>
                </div>

                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" placeholder="Votre mot de passe"
                        required>
                </div>


                <div class="form-group">
                    <label>Centre</label>
                    <select name="center_id" required>
                        <option value="">Choisir un centre</option>

                        <?php foreach ($center as $cente): ?>
                            <option value="<?= $cente['id'] ?>" <?php if ($res['center_id'] == $cente['id']): ?>selected <?php endif; ?>>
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

                            <option value="<?= $formation['id'] ?>" <?php if ($formation['id'] == $res['formation_id']): ?>
                                    selected <?php endif; ?>>

                                <?= htmlspecialchars($formation['nom_formation']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                    <input type="text" value="<?= htmlspecialchars($date['date_connexion'] ?? 'Aucune connexion') ?>"
                        readonly>
                </div>
                <button type="submit" name="action" value="modifier">Modifier</button>
            </form>
  <form method="POST" action="supprimer.php"
      onsubmit="return confirm('Voulez-vous supprimer votre compte ?')">

    <button class="btn" type="submit" name="action" value="supprimer">
        Supprimer
    </button>

</form>
        




            <p><?= htmlspecialchars($message) ?></p>

        </div>
    </div>

</body>

</html>