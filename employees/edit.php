<?php
require '../config/database.php';
$pdo = getConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }
$departments = $pdo->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = htmlspecialchars(trim($_POST['first_name']), ENT_QUOTES, 'UTF-8');
    $last_name  = htmlspecialchars(trim($_POST['last_name']),  ENT_QUOTES, 'UTF-8');
    $email      = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $position   = htmlspecialchars(trim($_POST['position']),   ENT_QUOTES, 'UTF-8');
    $dept_id    = (int)$_POST['dept_id'];
    $stmt = $pdo->prepare("
        UPDATE employees
        SET first_name=:fn, last_name=:ln, email=:em, position=:pos, dept_id=:did
        WHERE emp_id=:id
    ");
    $stmt->execute([':fn'=>$first_name,':ln'=>$last_name,':em'=>$email,':pos'=>$position,':did'=>$dept_id,':id'=>$id]);
    header('Location: index.php?msg=updated');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM employees WHERE emp_id = :id");
$stmt->execute([':id' => $id]);
$emp = $stmt->fetch();
if (!$emp) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Employee - DTS</title>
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
    <div class="page-header"><h2>Edit Employee</h2></div>
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>First Name <span class="required">*</span></label>
                <input type="text" name="first_name" value="<?= htmlspecialchars($emp['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Last Name <span class="required">*</span></label>
                <input type="text" name="last_name" value="<?= htmlspecialchars($emp['last_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="<?= htmlspecialchars($emp['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>Position</label>
                <input type="text" name="position" value="<?= htmlspecialchars($emp['position']) ?>">
            </div>
            <div class="form-group">
                <label>Department <span class="required">*</span></label>
                <select name="dept_id" required>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['dept_id'] ?>" <?= $d['dept_id'] == $emp['dept_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['dept_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-primary">Update Employee</button>
            <a href="index.php" class="btn-sm" style="margin-left:10px;">Cancel</a>
        </form>
    </div>
</main>
</body>
</html>