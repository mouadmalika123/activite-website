<?php
session_start();
require 'db.php';

// ✅ Vérification du rôle admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$nom = $_SESSION['user_name'];

// 🧹 Supprimer utilisateur
if (isset($_GET['sup_user'])) {
    $id_sup = (int) $_GET['sup_user'];
    $del = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $del->execute([$id_sup]);
    header("Location: admin.php");
    exit;
}

// 🧹 Supprimer activité
if (isset($_GET['sup_act'])) {
    $id_sup = (int) $_GET['sup_act'];
    $del = $pdo->prepare("DELETE FROM activities WHERE id = ?");
    $del->execute([$id_sup]);
    header("Location: admin.php");
    exit;
}

// 👥 Tous les utilisateurs
$users = $pdo->query("SELECT id, name, email, role FROM users ORDER BY id DESC")->fetchAll();

// 📅 Toutes les activités
$activites = $pdo->query("
    SELECT a.*, u.name AS organisateur 
    FROM activities a
    LEFT JOIN users u ON a.organizer_id = u.id
    ORDER BY a.date DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de bord Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f8f9fa; }
    .navbar { margin-bottom: 30px; }
    table { background: white; }
</style>
</head>
<body>

<!-- ✅ Barre de navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Espace Admin</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item me-3"><a class="nav-link" href="index.php">Accueil</a></li>
        <li class="nav-item me-3"><a class="nav-link" href="logout.php">Déconnexion</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <h3>👋 Bonjour, <?= htmlspecialchars($nom) ?> </h3>
  <p class="text-muted">Bienvenue dans votre tableau de bord administrateur.</p>
  <hr>

  <!-- 👥 Liste des utilisateurs -->
  <h4>👥 Utilisateurs</h4>
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Email</th>
        <th>Rôle</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['role']) ?></td>
        <td>
          <a href="?sup_user=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet utilisateur ?')">🗑 Supprimer</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- 📅 Liste des activités -->
  <h4 class="mt-5">📅 Activités</h4>
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-info">
      <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Organisateur</th>
        <th>Date</th>
        <th>Max participants</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($activites as $act): ?>
      <tr>
        <td><?= $act['id'] ?></td>
        <td><?= htmlspecialchars($act['title'] ?? $act['titre'] ?? '-') ?></td>
        <td><?= htmlspecialchars($act['organisateur'] ?? 'Inconnu') ?></td>
        <td><?= htmlspecialchars($act['date'] ?? '-') ?></td>
        <td><?= htmlspecialchars($act['max_participants'] ?? '-') ?></td>
        <td>
          <a href="modifier_activite.php?id=<?= $act['id'] ?>" class="btn btn-warning btn-sm">✏ Modifier</a>
          <a href="?sup_act=<?= $act['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette activité ?')">🗑 Supprimer</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>
</body>
</html>
