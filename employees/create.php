<?php
require '../config/database.php';
$pdo = getConnection();
$departments = $pdo->query("SELECT * FROM departments ORDER BY dept_name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = htmlspecialchars(trim($_POST['first_name']), ENT_QUOTES, 'UTF-8');
    $last_name  = htmlspecialchars(trim($_POST['last_name']),  ENT_QUOTES, 'UTF-8');
    $email      = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $position   = htmlspecialchars(trim($_POST['position']),   ENT_QUOTES, 'UTF-8');
    $dept_id    = (int)$_POST['dept_id'];

    if ($first_name === '' || $last_name === '' || $email === '' || $dept_id === 0) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO employees (dept_id, first_name, last_name, email, position)
            VALUES (:dept_id, :first_name, :last_name, :email, :position)
        ");
        $stmt->execute([
            ':dept_id'    => $dept_id,
            ':first_name' => $first_name,
            ':last_name'  => $last_name,
            ':email'      => $email,
            ':position'   => $position,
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
<title>Add Employee - DTS</title>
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
    <div class="page-header"><h2>Add Employee</h2></div>
    <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>First Name <span class="required">*</span></label>
                <input type="text" name="first_name" required>
            </div>
            <div class="form-group">
                <label>Last Name <span class="required">*</span></label>
                <input type="text" name="last_name" required>
            </div>
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Position</label>
                <input type="text" name="position" placeholder="e.g. Admin Officer">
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
            <button type="submit" class="btn-primary">Save Employee</button>
            <a href="index.php" class="btn-sm" style="margin-left:10px;">Cancel</a>
        </form>
    </div>
</main>
</body>
</html>