<?php
require 'db.php';
session_start();
if(empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $place = trim($_POST['place']);
  $date = $_POST['date'] ?: null;
  $time = $_POST['time'] ?: null;
  $max = (int)($_POST['max_participants']?:0);
  $desc = trim($_POST['description']);
  $stmt = $pdo->prepare("INSERT INTO activities (title,description,place,date,time,max_participants,organizer_id) VALUES (?,?,?,?,?,?,?)");
  $stmt->execute([$title,$desc,$place,$date,$time,$max,$_SESSION['user_id']]);
  header('Location: index.php'); exit;
}
header('Location: index.php');
