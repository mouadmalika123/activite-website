<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if(empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['activity_id'])) {
    $activity_id = intval($_POST['activity_id']);
    $stmt = $pdo->prepare("SELECT organizer_id FROM activities WHERE id = ?");
    $stmt->execute([$activity_id]);
    $activity = $stmt->fetch();

    if($activity && $activity['organizer_id'] == $_SESSION['user_id']) {
        
        $pdo->prepare("DELETE FROM registrations WHERE activity_id = ?")->execute([$activity_id]);

        $pdo->prepare("DELETE FROM activities WHERE id = ?")->execute([$activity_id]);

        header("Location: index.php");
        exit;
    } else {
        echo "Vous n'êtes pas autorisé à supprimer cette activité.";
        exit;
    }
}
header("Location: index.php");
exit;