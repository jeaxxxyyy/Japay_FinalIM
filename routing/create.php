<?php
require '../config/database.php';
$pdo = getConnection();

$doc_id = (int)($_GET['doc_id'] ?? 0);
if ($doc_id === 0) { header('Location: ../documents/index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM documents WHERE doc_id = :id");
$stmt->execute([':id' => $doc_id]);
$doc = $stmt->fetch();
if (!$doc) { header('Location: ../documents/index.php'); exit; }

$departments = $pdo->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();
$employees   = $pdo->query("SELECT emp_id, CONCAT(first_name,' ',last_name) AS name FROM employees ORDER BY first_name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from_dept  = (int)$_POST['from_dept'];
    $to_dept    = (int)$_POST['to_dept'];
    $handled_by = (int)$_POST['handled_by'];
    $action     = $_POST['action'];
    $remarks    = htmlspecialchars(trim($_POST['remarks']), ENT_QUOTES, 'UTF-8');

    if ($from_dept === 0 || $to_dept === 0 || $handled_by === 0 || $action === '') {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO routing (doc_id, from_dept, to_dept, handled_by, action, remarks)
            VALUES (:doc_id, :from_dept, :to_dept, :handled_by, :action, :remarks)
        ");
        $stmt->execute([
            ':doc_id'     => $doc_id,
            ':from_dept'  => $from_dept,
            ':to_dept'    => $to_dept,
            ':handled_by' => $handled_by,
            ':action'     => $action,
            ':remarks'    => $remarks,
        ]);

        $status_map = [
            'Forwarded' => 'In Transit',
            'Received'  => 'Received',
            'Approved'  => 'Approved',
            'Rejected'  => 'Rejected',
            'Returned'  => 'Pending',
        ];
        $new_status = $status_map[$action] ?? 'In Transit';

        $upd = $pdo->prepare("UPDATE documents SET status=:status WHERE doc_id=:id");
        $upd->execute([':status' => $new_status, ':id' => $doc_id]);

        header("Location: ../documents/view.php?id={$doc_id}&msg=routed");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Route Document - DTS</title>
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
    <div class="page-header"><h2>Route Document</h2></div>
    <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <div class="form-card">
        <div style="background:#f5f7ff;border-radius:8px;padding:14px 16px;margin-bottom:22px;border:1px solid #e0e4f0;">
            <div style="font-size:12px;color:#888;margin-bottom:4px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Routing Document</div>
            <div style="font-size:16px;font-weight:700;color:#1a2744;"><?= htmlspecialchars($doc['doc_title']) ?></div>
            <div style="margin-top:8px;">
                <span class="status-pill s-<?= strtolower(str_replace(' ', '-', $doc['status'])) ?>"><?= $doc['status'] ?></span>
            </div>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>From Department <span class="required">*</span></label>
                <select name="from_dept" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['dept_id'] ?>"><?= htmlspecialchars($d['dept_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>To Department <span class="required">*</span></label>
                <select name="to_dept" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['dept_id'] ?>"><?= htmlspecialchars($d['dept_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Handled By <span class="required">*</span></label>
                <select name="handled_by" required>
                    <option value="">-- Select Employee --</option>
                    <?php foreach ($employees as $e): ?>
                    <option value="<?= $e['emp_id'] ?>"><?= htmlspecialchars($e['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Action <span class="required">*</span></label>
                <select name="action" required>
                    <option value="">-- Select Action --</option>
                    <option>Forwarded</option>
                    <option>Received</option>
                    <option>Approved</option>
                    <option>Rejected</option>
                    <option>Returned</option>
                </select>
            </div>
            <div class="form-group">
                <label>Remarks</label>
                <textarea name="remarks" placeholder="Optional notes or remarks..."></textarea>
            </div>
            <button type="submit" class="btn-primary">Submit Routing</button>
            <a href="../documents/view.php?id=<?= $doc_id ?>" class="btn-sm" style="margin-left:10px;">Cancel</a>
        </form>
    </div>
</main>
</body>
</html>