<?php
require 'db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $pass = $_POST['password'];
  if($name && $email && $pass) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?, ?, ?)");
    try {
      $stmt->execute([$name,$email,$hash]);
      header('Location: login.php');
      exit;
    } catch (PDOException $e) {
      $error = "Email déjà utilisé.";
    }
  } else $error = "Remplir tous les champs.";
}
?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="REGISTER.css"></head><body>
<div class="container">
  <h2>Inscription</h2>
  <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <form method="post">
    <div class="form-row">
      <input name="name" placeholder="Nom">
    </div>
    <div class="form-row">
      <input name="email" type="email" placeholder="Email">
    </div>
    <div class="form-row">
      <input name="password" type="password" placeholder="Mot de passe">
    </div>
    <button class="btn" type="submit">S'inscrire</button>
  </form>
  <p class="small">Déjà inscrit ? <a href="login.php">Connexion</a></p>
</div></body></html>
