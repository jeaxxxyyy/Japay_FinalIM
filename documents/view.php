<?php
require '../config/database.php';
$pdo = getConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("
    SELECT d.*, CONCAT(e.first_name,' ',e.last_name) AS emp_name, dep.dept_name
    FROM documents d
    JOIN employees e    ON d.created_by = e.emp_id
    JOIN departments dep ON d.dept_id   = dep.dept_id
    WHERE d.doc_id = :id
");
$stmt->execute([':id' => $id]);
$doc = $stmt->fetch();
if (!$doc) { header('Location: index.php'); exit; }

$trail = $pdo->prepare("
    SELECT r.*, fd.dept_name AS from_name, td.dept_name AS to_name,
           CONCAT(e.first_name,' ',e.last_name) AS handler
    FROM routing r
    JOIN departments fd ON r.from_dept  = fd.dept_id
    JOIN departments td ON r.to_dept    = td.dept_id
    JOIN employees e    ON r.handled_by = e.emp_id
    WHERE r.doc_id = :id
    ORDER BY r.routed_at ASC
");
$trail->execute([':id' => $id]);
$routes = $trail->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Document - DTS</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav class="sidebar">
    <div class="brand">DTS <span>Gov</span></div>
    <a href="../index.php">Dashboard</a>
    <a href="index.php" class="active">Documents</a>
    <a href="../employees/index.php">Employees</a>
    <a href="../departments/index.php">Departments</a>
    <a href="../routing/index.php">Routing</a>
</nav>
<main class="main-content">
    <div class="page-header">
        <h2>Document Details</h2>
        <div class="action-btns">
            <a href="edit.php?id=<?= $doc['doc_id'] ?>" class="btn-sm">Edit</a>
            <a href="../routing/create.php?doc_id=<?= $doc['doc_id'] ?>" class="btn-primary">+ Route Document</a>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Document routed successfully.</div>
    <?php endif; ?>

    <div class="form-card" style="margin-bottom:24px;">
        <table class="detail-table">
            <tr>
                <td>Document ID</td>
                <td>#<?= $doc['doc_id'] ?></td>
            </tr>
            <tr>
                <td>Title</td>
                <td><?= htmlspecialchars($doc['doc_title']) ?></td>
            </tr>
            <tr>
                <td>Type</td>
                <td><?= htmlspecialchars($doc['doc_type']) ?></td>
            </tr>
            <tr>
                <td>Department</td>
                <td><?= htmlspecialchars($doc['dept_name']) ?></td>
            </tr>
            <tr>
                <td>Created By</td>
                <td><?= htmlspecialchars($doc['emp_name']) ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td><span class="status-pill s-<?= strtolower(str_replace(' ', '-', $doc['status'])) ?>"><?= $doc['status'] ?></span></td>
            </tr>
            <tr>
                <td>Description</td>
                <td><?= htmlspecialchars($doc['description'] ?: '—') ?></td>
            </tr>
            <tr>
                <td>Date Created</td>
                <td><?= date('F d, Y h:i A', strtotime($doc['created_at'])) ?></td>
            </tr>
            <tr>
                <td>Last Updated</td>
                <td><?= date('F d, Y h:i A', strtotime($doc['updated_at'])) ?></td>
            </tr>
        </table>
    </div>

    <div class="table-card">
        <div class="table-card-header">Routing History</div>
        <table>
            <thead>
                <tr>
                    <th>Action</th>
                    <th>From Department</th>
                    <th>To Department</th>
                    <th>Handled By</th>
                    <th>Remarks</th>
                    <th>Date &amp; Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($routes)): ?>
                <tr class="empty-row"><td colspan="6">No routing history yet.</td></tr>
                <?php else: ?>
                <?php foreach ($routes as $r): ?>
                <tr>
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

    <a href="index.php" class="btn-sm">← Back to Documents</a>
</main>
</body>
</html>