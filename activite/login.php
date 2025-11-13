<?php
// login.php

require 'db.php'; // fichier qui crée $pdo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

// Helper: détecter si une valeur ressemble à un hash
function looks_like_hash($s) {
    return is_string($s) && preg_match('/^\$(2y|2a|argon2)/i', $s);
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Veuillez fournir une adresse e-mail valide.";
    } elseif ($pass === '') {
        $error = "Veuillez fournir le mot de passe.";
    } else {
        // Vérifier si l'utilisateur existe
        $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = "Identifiants invalides.";
        } else {
            $stored = $user['password'];

            // Vérifier mot de passe hashé
            if (looks_like_hash($stored) && password_verify($pass, $stored)) {

                // Rehash si nécessaire
                if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                    $new = password_hash($pass, PASSWORD_DEFAULT);
                    $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$new, $user['id']]);
                }

                // Login réussi
                session_regenerate_id(true);
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
                exit;

            // Si ancien mot de passe non hashé
            } elseif ($stored === $pass) {
                $newHash = password_hash($pass, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$newHash, $user['id']]);

                session_regenerate_id(true);
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
                exit;
            } else {
                $error = "Identifiants invalides.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Connexion</title>
  <link rel="stylesheet" href="REGISTER.css">
</head>
<body>
  <div class="container">
    <h2>Connexion</h2>

    <?php if (!empty($error)) : ?>
      <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <!-- ✅ نضيف action="login.php" باش الفورم يعرف فين يمشي -->
    <form method="post" action="login.php" autocomplete="off">
      <div class="form-row">
        <input name="email" type="email" placeholder="Email" required>
      </div>
      <div class="form-row">
        <input name="password" type="password" placeholder="Mot de passe" required>
      </div>
      <button class="btn" type="submit">Se connecter</button>
    </form>

    <p class="small">
      Pas encore inscrit ? <a href="register.php">Créer un compte</a>
    </p>
  </div>
</body>
</html>
