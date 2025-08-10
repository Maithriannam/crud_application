<?php
include 'db.php';
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = intval($_GET['id']);
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();
header("Location: index.php?success=User+deleted");
exit;
