<?php
require 'db.php';
session_start();
if(empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $aid = (int)$_POST['activity_id'];
  
  $stmt = $pdo->prepare("SELECT max_participants FROM activities WHERE id=?");
  $stmt->execute([$aid]); $a = $stmt->fetch();
  if(!$a){ header('Location: index.php'); exit; }
  if($a['max_participants']>0){
    $c = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE activity_id=?");
    $c->execute([$aid]); $count = $c->fetchColumn();
    if($count >= $a['max_participants']) {
      $_SESSION['flash'] = "Activité complète.";
      header('Location: index.php'); exit;
    }
  }
  try {
    $ins = $pdo->prepare("INSERT INTO registrations (user_id, activity_id) VALUES (?,?)");
    $ins->execute([$_SESSION['user_id'],$aid]);
    $_SESSION['flash'] = "Inscription confirmée.";
  } catch (PDOException $e) {
    $_SESSION['flash'] = "Vous êtes déjà inscrit(e).";
  }
}
header('Location: index.php');
exit;
