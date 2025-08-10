<?php
include 'db.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=users.csv');

$out = fopen('php://output','w');
fputcsv($out, ['ID','name','Role','Created At']);

$stmt = $conn->prepare("SELECT id, name, role, created_at FROM users ORDER BY id");
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
    fputcsv($out, [$row['id'], $row['name'], $row['role'], $row['created_at']]);
}
$stmt->close();
fclose($out);
exit;
