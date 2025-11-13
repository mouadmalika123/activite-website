<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$comment_id = (int)($_GET['id'] ?? 0);
$activity_id = (int)($_GET['activity_id'] ?? 0);

if ($comment_id > 0) {
  $s = $pdo->prepare('SELECT user_id FROM comments WHERE id = ?');
  $s->execute([$comment_id]);
  $row = $s->fetch();

  if ($row && $row['user_id'] == $_SESSION['user_id']) {
    $d = $pdo->prepare('DELETE FROM comments WHERE id = ?');
    $d->execute([$comment_id]);
  }
}
if ($activity_id > 0) {
  header('Location: comment.php?activity_id=' . $activity_id);
} else {
  header('Location: index.php');
}
exit;
