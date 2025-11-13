<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$activity_id = (int)($_GET['activity_id'] ?? $_POST['activity_id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $content = trim($_POST['content']);
  $rating = (int)($_POST['rating'] ?? 0);

  if ($content) {
    $stmt = $pdo->prepare("INSERT INTO comments (user_id, activity_id, content, rating) VALUES (?,?,?,?)");
    $stmt->execute([
      $_SESSION['user_id'],
      $activity_id,
      $content,
      $rating > 0 ? $rating : null
    ]);
    header('Location: comment.php?activity_id=' . $activity_id);
    exit;
  }
}
$stmt = $pdo->prepare("
  SELECT c.*, u.name 
  FROM comments c 
  JOIN users u ON c.user_id = u.id 
  WHERE activity_id=? 
  ORDER BY created_at DESC
");
$stmt->execute([$activity_id]);
$comments = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="CMNTS.css">
<title>Commentaires</title>
</head>
<body>
<div class="container">
  <h2>Commenter cette activité</h2>

  <form method="post">
    <input type="hidden" name="activity_id" value="<?=$activity_id?>">
    <div class="form-row">
      <textarea name="content" placeholder="Votre commentaire" required></textarea>
    </div>
    <div class="form-row">
      <label>Note (1-5)</label>
      <select name="rating">
        <option value="">--</option>
        <?php for($i=1;$i<=5;$i++): ?>
          <option value="<?=$i?>"><?=$i?></option>
        <?php endfor; ?>
      </select>
    </div>
    <button class="btn" type="submit">Envoyer</button>
  </form>

  <hr>
  <h3>Commentaires</h3>

  <?php if (empty($comments)): ?>
    <p>Aucun commentaire pour le moment.</p>
  <?php else: ?>
    <?php foreach($comments as $c): ?>
      <div class="activity">
        <p>
          <strong><?=htmlspecialchars($c['name'])?></strong>
          <span class="small"><?=htmlspecialchars($c['created_at'])?></span>
        </p>
        <p><?=nl2br(htmlspecialchars($c['content']))?></p>
        <?php if($c['rating']): ?>
          <p class="small">Note: <?=$c['rating']?> / 5</p>
        <?php endif; ?>

        <?php if($_SESSION['user_id'] == $c['user_id']): ?>
          <a href="remove_comment.php?id=<?=$c['id']?>&activity_id=<?=$activity_id?>" 
             class="btn danger" 
             onclick="return confirm('Supprimer ce commentaire ?');">
            Supprimer
          </a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <p><a href="index.php" class="btn">Retour</a></p>
</div>
</body>
</html>
