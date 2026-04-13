<?php
require '../config/database.php';
$pdo = getConnection();
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT d.doc_id, d.doc_title, d.doc_type, d.status, d.created_at,
               CONCAT(e.first_name,' ',e.last_name) AS emp_name,
               dep.dept_name
        FROM documents d
        JOIN employees e    ON d.created_by = e.emp_id
        JOIN departments dep ON d.dept_id   = dep.dept_id
        WHERE d.doc_title LIKE :s OR d.status LIKE :s OR d.doc_type LIKE :s
        ORDER BY d.created_at DESC
    ");
    $stmt->execute([':s' => '%' . $search . '%']);
} else {
    $stmt = $pdo->query("
        SELECT d.doc_id, d.doc_title, d.doc_type, d.status, d.created_at,
               CONCAT(e.first_name,' ',e.last_name) AS emp_name,
               dep.dept_name
        FROM documents d
        JOIN employees e    ON d.created_by = e.emp_id
        JOIN departments dep ON d.dept_id   = dep.dept_id
        ORDER BY d.created_at DESC
    ");
}
$documents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Documents - DTS</title>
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
        <h2>Documents</h2>
        <a href="create.php" class="btn-primary">+ New Document</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Document <?= htmlspecialchars($_GET['msg']) ?> successfully.</div>
    <?php endif; ?>

    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search by title, type or status..."
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
        <?php if ($search): ?>
        <a href="index.php" class="btn-sm">Clear</a>
        <?php endif; ?>
    </form>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Department</th>
                    <th>Created By</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($documents)): ?>
                <tr class="empty-row"><td colspan="8">No documents found.</td></tr>
                <?php else: ?>
                <?php foreach ($documents as $doc): ?>
                <tr>
                    <td><?= $doc['doc_id'] ?></td>
                    <td><?= htmlspecialchars($doc['doc_title']) ?></td>
                    <td><?= htmlspecialchars($doc['doc_type']) ?></td>
                    <td><?= htmlspecialchars($doc['dept_name']) ?></td>
                    <td><?= htmlspecialchars($doc['emp_name']) ?></td>
                    <td><span class="status-pill s-<?= strtolower(str_replace(' ', '-', $doc['status'])) ?>"><?= $doc['status'] ?></span></td>
                    <td><?= date('M d, Y', strtotime($doc['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="view.php?id=<?= $doc['doc_id'] ?>" class="btn-sm">View</a>
                            <a href="edit.php?id=<?= $doc['doc_id'] ?>" class="btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $doc['doc_id'] ?>"
                               onclick="return confirm('Delete this document?')"
                               class="btn-sm btn-del">Delete</a>
                            <a href="../routing/create.php?doc_id=<?= $doc['doc_id'] ?>" class="btn-sm">Route</a>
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