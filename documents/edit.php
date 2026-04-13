<?php
require '../config/database.php';
$pdo = getConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }
$departments = $pdo->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doc_title   = htmlspecialchars(trim($_POST['doc_title']),   ENT_QUOTES, 'UTF-8');
    $doc_type    = htmlspecialchars(trim($_POST['doc_type']),    ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars(trim($_POST['description']), ENT_QUOTES, 'UTF-8');
    $status      = $_POST['status'];
    $dept_id     = (int)$_POST['dept_id'];
    $stmt = $pdo->prepare("
        UPDATE documents
        SET doc_title=:title, doc_type=:type, description=:desc, status=:status, dept_id=:dept
        WHERE doc_id=:id
    ");
    $stmt->execute([':title'=>$doc_title,':type'=>$doc_type,':desc'=>$description,':status'=>$status,':dept'=>$dept_id,':id'=>$id]);
    header('Location: index.php?msg=updated');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM documents WHERE doc_id = :id");
$stmt->execute([':id' => $id]);
$doc = $stmt->fetch();
if (!$doc) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Document - DTS</title>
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
    <div class="page-header"><h2>Edit Document</h2></div>
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Document Title <span class="required">*</span></label>
                <input type="text" name="doc_title" value="<?= htmlspecialchars($doc['doc_title']) ?>" required>
            </div>
            <div class="form-group">
                <label>Document Type <span class="required">*</span></label>
                <select name="doc_type" required>
                    <?php foreach (['Memorandum','Request','Technical','Report','Letter'] as $t): ?>
                    <option <?= $doc['doc_type'] === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description"><?= htmlspecialchars($doc['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php foreach (['Pending','In Transit','Received','Approved','Rejected','Archived'] as $s): ?>
                    <option <?= $doc['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Department <span class="required">*</span></label>
                <select name="dept_id" required>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['dept_id'] ?>" <?= $d['dept_id'] == $doc['dept_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['dept_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-primary">Update Document</button>
            <a href="index.php" class="btn-sm" style="margin-left:10px;">Cancel</a>
        </form>
    </div>
</main>
</body>
</html>