<?php
require 'config.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$id = intval($_GET['id'] ?? 0);
$del = $pdo->prepare("DELETE FROM tasks WHERE id = :id AND user_id = :uid");
$del->execute([':id'=>$id, ':uid'=>$_SESSION['user']['id']]);
header('Location: dashboard.php');
exit;
