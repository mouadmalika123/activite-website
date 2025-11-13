<?php
require 'db.php';
session_start();
if(empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$uid = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT a.* FROM activities a JOIN
 registrations r ON a.id=r.activity_id WHERE
  r.user_id=? AND a.date >= CURDATE() ORDER BY a.date LIMIT 10");
$stmt->execute([$uid]); $myActivities = $stmt->fetchAll();
$stmt2 = $pdo->prepare("SELECT * FROM activities WHERE organizer_id = ? ORDER BY date DESC LIMIT 10");
$stmt2->execute([$uid]); $created = $stmt2->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="board.css"></head><body>
<div class="container">
  <h2>Dashboard — <?=htmlspecialchars($_SESSION['user_name'])?></h2>
  <h3>Mes inscriptions</h3>
  <?php foreach($myActivities as $a): ?>
    <div class="activity">
      <strong><?=htmlspecialchars($a['title'])?></strong> <div class="small"><?=htmlspecialchars($a['date'])?> <?=htmlspecialchars($a['time'])?></div>
    </div>
  <?php endforeach; ?>
  <h3>Activités que j'ai créées</h3>
  <?php foreach($created as $a): ?>
    <div class="activity">
      <strong><?=htmlspecialchars($a['title'])?></strong>
      <div class="small"><?=htmlspecialchars($a['date'])?> — <?=htmlspecialchars($a['status'])?></div>
    </div>
  <?php endforeach; ?>
  <p><a href="index.php" class="btn">Retour</a></p>
</div></body></html>
