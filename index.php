<?php
require 'config/database.php';
$pdo = getConnection();

$total    = $pdo->query("SELECT COUNT(*) FROM documents")->fetchColumn();
$pending  = $pdo->query("SELECT COUNT(*) FROM documents WHERE status='Pending'")->fetchColumn();
$transit  = $pdo->query("SELECT COUNT(*) FROM documents WHERE status='In Transit'")->fetchColumn();
$approved = $pdo->query("SELECT COUNT(*) FROM documents WHERE status='Approved'")->fetchColumn();

$recent = $pdo->query("
    SELECT d.doc_id, d.doc_title, d.doc_type, d.status, d.created_at,
           CONCAT(e.first_name,' ',e.last_name) AS emp_name,
           dep.dept_name
    FROM documents d
    JOIN employees e    ON d.created_by = e.emp_id
    JOIN departments dep ON d.dept_id   = dep.dept_id
    ORDER BY d.created_at DESC LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - DTS</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="sidebar">
    <div class="brand">DTS <span>Gov</span></div>
    <a href="index.php" class="active">Dashboard</a>
    <a href="documents/index.php">Documents</a>
    <a href="employees/index.php">Employees</a>
    <a href="departments/index.php">Departments</a>
    <a href="routing/index.php">Routing</a>
</nav>
<main class="main-content">
    <div class="page-header">
        <h2>Dashboard</h2>
    </div>

    <div class="stat-grid">
        <div class="stat-card blue">
            <div class="stat-label">Total Documents</div>
            <div class="stat-value"><?= $total ?></div>
        </div>
        <div class="stat-card amber">
            <div class="stat-label">Pending</div>
            <div class="stat-value"><?= $pending ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">In Transit</div>
            <div class="stat-value"><?= $transit ?></div>
        </div>
        <div class="stat-card green">
            <div class="stat-label">Approved</div>
            <div class="stat-value"><?= $approved ?></div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-card-header">Recent Documents</div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent)): ?>
                <tr class="empty-row"><td colspan="7">No documents yet. <a href="documents/create.php">Add one</a></td></tr>
                <?php else: ?>
                <?php foreach ($recent as $doc): ?>
                <tr>
                    <td><?= $doc['doc_id'] ?></td>
                    <td><?= htmlspecialchars($doc['doc_title']) ?></td>
                    <td><?= htmlspecialchars($doc['doc_type']) ?></td>
                    <td><?= htmlspecialchars($doc['dept_name']) ?></td>
                    <td><span class="status-pill s-<?= strtolower(str_replace(' ', '-', $doc['status'])) ?>"><?= $doc['status'] ?></span></td>
                    <td><?= date('M d, Y', strtotime($doc['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="documents/view.php?id=<?= $doc['doc_id'] ?>" class="btn-sm">View</a>
                            <a href="documents/edit.php?id=<?= $doc['doc_id'] ?>" class="btn-sm">Edit</a>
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