<?php
require '../config/database.php';
$pdo = getConnection();
$depts = $pdo->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Departments - DTS</title>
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
    <div class="page-header">
        <h2>Departments</h2>
        <a href="create.php" class="btn-primary">+ Add Department</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Department <?= htmlspecialchars($_GET['msg']) ?> successfully.</div>
    <?php endif; ?>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Department Name</th>
                    <th>Department Head</th>
                    <th>Date Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($depts)): ?>
                <tr class="empty-row"><td colspan="5">No departments found.</td></tr>
                <?php else: ?>
                <?php foreach ($depts as $d): ?>
                <tr>
                    <td><?= $d['dept_id'] ?></td>
                    <td><?= htmlspecialchars($d['dept_name']) ?></td>
                    <td><?= htmlspecialchars($d['dept_head']) ?></td>
                    <td><?= date('M d, Y', strtotime($d['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="edit.php?id=<?= $d['dept_id'] ?>" class="btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $d['dept_id'] ?>"
                               onclick="return confirm('Delete this department? This will also delete related records.')"
                               class="btn-sm btn-del">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>