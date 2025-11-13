<?php
require 'db.php';
session_start();

// ✅ Vérification du rôle admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$activity_id = (int)($_GET['id'] ?? 0);
if (!$activity_id) {
    die("Aucune activité sélectionnée.");
}

// 🔹 Récupérer les infos de l'activité
$stmt = $pdo->prepare("SELECT * FROM activities WHERE id = ?");
$stmt->execute([$activity_id]);
$activity = $stmt->fetch();

if (!$activity) {
    die("Activité non trouvée.");
}

// 🔹 Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $place = trim($_POST['place']);
    $date = $_POST['date'] ?: null;
    $time = $_POST['time'] ?: null;
    $max_participants = (int)($_POST['max_participants'] ?? 0);

    if ($title && $place) {
        $stmt = $pdo->prepare("
            UPDATE activities
            SET title = ?, place = ?, date = ?, time = ?, max_participants = ?
            WHERE id = ?
        ");
        $stmt->execute([$title, $place, $date, $time, $max_participants, $activity_id]);

        header("Location: admin.php?msg=updated");
        exit;
    } else {
        $error = "Veuillez remplir les champs obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier une activité</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f8f9fa; }
    .container { max-width: 600px; margin-top: 60px; }
</style>
</head>
<body>

<div class="container">
  <h3 class="text-center mb-4">✏ Modifier une activité</h3>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" class="card p-4 shadow-sm bg-white rounded">
    <div class="mb-3">
      <label class="form-label">Titre</label>
      <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($activity['title']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Lieu</label>
      <input type="text" name="place" class="form-control" value="<?= htmlspecialchars($activity['place']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Date</label>
      <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($activity['date']) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Heure</label>
      <input type="time" name="time" class="form-control" value="<?= htmlspecialchars($activity['time']) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Nombre maximum de participants</label>
      <input type="number" name="max_participants" class="form-control" value="<?= htmlspecialchars($activity['max_participants']) ?>">
    </div>

    <div class="d-flex justify-content-between mt-4">
      <a href="admin.php" class="btn btn-secondary">⬅ Retour</a>
      <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
    </div>
  </form>
</div>

</body>
</html>
