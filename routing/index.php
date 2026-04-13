<?php
require '../config/database.php';
$pdo = getConnection();
$routes = $pdo->query("
    SELECT r.route_id, r.action, r.remarks, r.routed_at,
           d.doc_title,
           fd.dept_name AS from_name,
           td.dept_name AS to_name,
           CONCAT(e.first_name,' ',e.last_name) AS handler
    FROM routing r
    JOIN documents d    ON r.doc_id     = d.doc_id
    JOIN departments fd ON r.from_dept  = fd.dept_id
    JOIN departments td ON r.to_dept    = td.dept_id
    JOIN employees e    ON r.handled_by = e.emp_id
    ORDER BY r.routed_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Routing - DTS</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav class="sidebar">
    <div class="brand">DTS <span>Gov</span></div>
    <a href="../index.php">Dashboard</a>
    <a href="../documents/index.php">Documents</a>
    <a href="../employees/index.php">Employees</a>
    <a href="../departments/index.php">Departments</a>
    <a href="index.php" class="active">Routing</a>
</nav>
<main class="main-content">
    <div class="page-header">
        <h2>Routing History</h2>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Document</th>
                    <th>Action</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Handled By</th>
                    <th>Remarks</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($routes)): ?>
                <tr class="empty-row">
                    <td colspan="8">No routing records yet. Go to Documents and click "Route".</td>
                </tr>
                <?php else: ?>
                <?php foreach ($routes as $r): ?>
                <tr>
                    <td><?= $r['route_id'] ?></td>
                    <td><?= htmlspecialchars($r['doc_title']) ?></td>
                    <td><span class="status-pill s-<?= strtolower($r['action']) ?>"><?= $r['action'] ?></span></td>
                    <td><?= htmlspecialchars($r['from_name']) ?></td>
                    <td><?= htmlspecialchars($r['to_name']) ?></td>
                    <td><?= htmlspecialchars($r['handler']) ?></td>
                    <td><?= htmlspecialchars($r['remarks'] ?: '—') ?></td>
                    <td><?= date('M d, Y h:i A', strtotime($r['routed_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>