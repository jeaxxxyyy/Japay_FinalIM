<?php
require '../config/database.php';
$pdo = getConnection();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dept_name = htmlspecialchars(trim($_POST['dept_name']), ENT_QUOTES, 'UTF-8');
    $dept_head = htmlspecialchars(trim($_POST['dept_head']), ENT_QUOTES, 'UTF-8');

    if ($dept_name === '') {
        $error = 'Department name is required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO departments (dept_name, dept_head) VALUES (:name, :head)");
        $stmt->execute([':name' => $dept_name, ':head' => $dept_head]);
        header('Location: index.php?msg=created');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Department - DTS</title>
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
    <div class="page-header"><h2>Add Department</h2></div>
    <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Department Name <span class="required">*</span></label>
                <input type="text" name="dept_name" placeholder="e.g. Finance" required>
            </div>
            <div class="form-group">
                <label>Department Head</label>
                <input type="text" name="dept_head" placeholder="e.g. Juan dela Cruz">
            </div>
            <button type="submit" class="btn-primary">Save Department</button>
            <a href="index.php" class="btn-sm" style="margin-left:10px;">Cancel</a>
        </form>
    </div>
</main>
</body>
</html>