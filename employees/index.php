<?php
require '../config/database.php';
$pdo = getConnection();
$employees = $pdo->query("
    SELECT e.*, d.dept_name
    FROM employees e
    JOIN departments d ON e.dept_id = d.dept_id
    ORDER BY e.last_name, e.first_name
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employees - DTS</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav class="sidebar">
    <div class="brand">DTS <span>Gov</span></div>
    <a href="../index.php">Dashboard</a>
    <a href="../documents/index.php">Documents</a>
    <a href="index.php" class="active">Employees</a>
    <a href="../departments/index.php">Departments</a>
    <a href="../routing/index.php">Routing</a>
</nav>
<main class="main-content">
    <div class="page-header">
        <h2>Employees</h2>
        <a href="create.php" class="btn-primary">+ Add Employee</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Employee <?= htmlspecialchars($_GET['msg']) ?> successfully.</div>
    <?php endif; ?>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($employees)): ?>
                <tr class="empty-row"><td colspan="6">No employees found.</td></tr>
                <?php else: ?>
                <?php foreach ($employees as $e): ?>
                <tr>
                    <td><?= $e['emp_id'] ?></td>
                    <td><?= htmlspecialchars($e['first_name'] . ' ' . $e['last_name']) ?></td>
                    <td><?= htmlspecialchars($e['email']) ?></td>
                    <td><?= htmlspecialchars($e['position']) ?></td>
                    <td><?= htmlspecialchars($e['dept_name']) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="edit.php?id=<?= $e['emp_id'] ?>" class="btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $e['emp_id'] ?>"
                               onclick="return confirm('Delete this employee?')"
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