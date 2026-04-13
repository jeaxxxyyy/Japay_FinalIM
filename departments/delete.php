<?php
require '../config/database.php';
$pdo = getConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare("DELETE FROM departments WHERE dept_id = :id");
$stmt->execute([':id' => $id]);
header('Location: index.php?msg=deleted');
exit;