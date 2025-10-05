<?php
require 'db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');

if(!isset($_GET['id'])) header('Location: deleted_news.php');

$id = intval($_GET['id']);
$stmt = $conn->prepare("UPDATE news SET status='active' WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();
header('Location: deleted_news.php');
exit;
