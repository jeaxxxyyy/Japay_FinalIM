<?php
require '../config/database.php';
$pdo = getConnection();
$employees   = $pdo->query("SELECT emp_id, CONCAT(first_name,' ',last_name) AS name FROM employees ORDER BY first_name")->fetchAll();
$departments = $pdo->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doc_title   = htmlspecialchars(trim($_POST['doc_title']),   ENT_QUOTES, 'UTF-8');
    $doc_type    = htmlspecialchars(trim($_POST['doc_type']),    ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars(trim($_POST['description']), ENT_QUOTES, 'UTF-8');
    $created_by  = (int)$_POST['created_by'];
    $dept_id     = (int)$_POST['dept_id'];

    if ($doc_title === '' || $doc_type === '' || $created_by === 0 || $dept_id === 0) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO documents (created_by, dept_id, doc_title, doc_type, description, status)
            VALUES (:created_by, :dept_id, :doc_title, :doc_type, :description, 'Pending')
        ");
        $stmt->execute([
            ':created_by'  => $created_by,
            ':dept_id'     => $dept_id,
            ':doc_title'   => $doc_title,
            ':doc_type'    => $doc_type,
            ':description' => $description,
        ]);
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
<title>New Document - DTS</title>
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
    <div class="page-header"><h2>New Document</h2></div>
    <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Document Title <span class="required">*</span></label>
                <input type="text" name="doc_title" placeholder="Enter document title" required>
            </div>
            <div class="form-group">
                <label>Document Type <span class="required">*</span></label>
                <select name="doc_type" required>
                    <option value="">-- Select Type --</option>
                    <option>Memorandum</option>
                    <option>Request</option>
                    <option>Technical</option>
                    <option>Report</option>
                    <option>Letter</option>
                </select>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" placeholder="Optional description..."></textarea>
            </div>
            <div class="form-group">
                <label>Created By <span class="required">*</span></label>
                <select name="created_by" required>
                    <option value="">-- Select Employee --</option>
                    <?php foreach ($employees as $e): ?>
                    <option value="<?= $e['emp_id'] ?>"><?= htmlspecialchars($e['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Department <span class="required">*</span></label>
                <select name="dept_id" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['dept_id'] ?>"><?= htmlspecialchars($d['dept_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-primary">Save Document</button>
            <a href="index.php" class="btn-sm" style="margin-left:10px;">Cancel</a>
        </form>
    </div>
</main>
</body>
</html>