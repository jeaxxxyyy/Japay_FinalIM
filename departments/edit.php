<?php
require '../config/database.php';
$pdo = getConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dept_name = htmlspecialchars(trim($_POST['dept_name']), ENT_QUOTES, 'UTF-8');
    $dept_head = htmlspecialchars(trim($_POST['dept_head']), ENT_QUOTES, 'UTF-8');
    $stmt = $pdo->prepare("UPDATE departments SET dept_name=:name, dept_head=:head WHERE dept_id=:id");
    $stmt->execute([':name' => $dept_name, ':head' => $dept_head, ':id' => $id]);
    header('Location: index.php?msg=updated');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM departments WHERE dept_id = :id");
$stmt->execute([':id' => $id]);
$dept = $stmt->fetch();
if (!$dept) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Department - DTS</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav class="sidebar">
    <div class="brand">DTS <span>Gov</span></div>
    <a href="../index.php">Dashboard</a>
    <a href="../documents/index.php">Documents</a>
    <a href="../employees/index.php">Employees</a>
    <a href="index.php" class="active">Departments</a>
    <a href="../routing/index.php">Routing</a>
</nav>
<main class="main-content">
    <div class="page-header"><h2>Edit Department</h2></div>
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Department Name <span class="required">*</span></label>
                <input type="text" name="dept_name" value="<?= htmlspecialchars($dept['dept_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Department Head</label>
                <input type="text" name="dept_head" value="<?= htmlspecialchars($dept['dept_head']) ?>">
            </div>
            <button type="submit" class="btn-primary">Update Department</button>
            <a href="index.php" class="btn-sm" style="margin-left:10px;">Cancel</a>
        </form>
    </div>
</main>
</body>
</html>