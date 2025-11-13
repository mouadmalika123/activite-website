<?php
require 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Récupération des activités
$stmt = $pdo->query("
    SELECT a.*, u.name AS organizer_name,
    (SELECT COUNT(*) FROM registrations r WHERE r.activity_id = a.id) AS registered_count
    FROM activities a
    LEFT JOIN users u ON a.organizer_id = u.id
    ORDER BY a.date ASC, a.time ASC
");
$activities = $stmt->fetchAll();

// Activités où l'utilisateur est déjà inscrit
$registered_ids = [];
if (!empty($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT activity_id FROM registrations WHERE user_id=?");
    $stmt->execute([$_SESSION['user_id']]);
    $registered_ids = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Plan'It - Activités</title>
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="container">
  <div class="header">
    <h1>Plan'It - Activités</h1>
    <div>
      <?php if(!empty($_SESSION['user_id'])): ?>
        <span class="small">Bonjour <?=htmlspecialchars($_SESSION['user_name'])?></span>
        <a class="btm" href="dashboard.php">Dashboard</a>
        <a class="btm" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btm" href="login.php">Login</a>
        <a class="btm" href="register.php">Inscription</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="activities-grid">
    <?php foreach($activities as $a): ?>
      <div class="activity">
        <h3><?=htmlspecialchars($a['title'])?></h3>
        <p class="small"><?=htmlspecialchars($a['place'])?> | <?=htmlspecialchars($a['date'])?> <?=htmlspecialchars($a['time'])?></p>
        <p><?=nl2br(htmlspecialchars($a['description']))?></p>
        <p class="small">
          Organisé par: <?=htmlspecialchars($a['organizer_name'] ?? '—')?> — 
          Participants: <?=$a['registered_count']?> / <?=($a['max_participants'] ?: '∞')?>
        </p>

        <?php if(!empty($_SESSION['user_id'])): ?>
          <div class="activity-buttons">
            <?php if(in_array((int)$a['id'], $registered_ids)): ?>
              <button class="btn" disabled>Déjà inscrit</button>
            <?php else: ?>
              <form method="post" action="join_activity.php" style="display:inline">
                <input type="hidden" name="activity_id" value="<?=$a['id']?>">
                <button class="btn" type="submit">Je participe</button>
              </form>
            <?php endif; ?>
            <a href="comment.php?activity_id=<?=$a['id']?>" class="btr">Commenter / Noter</a>
            <?php if($_SESSION['user_id'] == $a['organizer_id']): ?>
              <form method="post" action="delete_activity.php" style="display:inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette activité ?');">
                <input type="hidden" name="activity_id" value="<?=$a['id']?>">
                <button class="btn btn-danger" type="submit">Supprimer</button>
              </form>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <p class="small">Connectez-vous pour participer/commenter.</p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if(!empty($_SESSION['user_id'])): ?>
    <hr>
    <h3>Proposer une activité</h3>
    <form method="post" action="create_activity.php">
      <div class="form-row"><input name="title" placeholder="Titre" required></div>
      <div class="form-row"><input name="place" placeholder="Lieu" required></div>
      <div class="form-row"><input name="date" type="date" required></div>
      <div class="form-row"><input name="time" type="time" required></div>
      <div class="form-row"><input name="max_participants" type="number" placeholder="Max participants (0=illimité)" min="0"></div>
      <div class="form-row"><textarea name="description" placeholder="Description" required></textarea></div>
      <button class="btn" type="submit">Créer</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
