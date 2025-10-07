<?php
require_once __DIR__ . '/auth.php'; 
require_once __DIR__ . '/db.php';   

$errors = [];
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');

  if ($name === '') {
    $errors[] = 'اسم الفئة مطلوب.';
  } else {
    $stmt = $mysqli->prepare('INSERT INTO categories (name) VALUES (?)');
    $stmt->bind_param('s', $name);
    if ($stmt->execute()) {
      $ok = true; 
    } else {
      $errors[] = 'فشل الحفظ';
    }
  }
}





?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة فئة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">نظام الأخبار</a>
    <div class="d-flex">
      <a class="btn btn-outline-secondary btn-sm me-2" href="index.php">الرئيسية</a>
      <a class="btn btn-outline-danger btn-sm" href="logout.php">تسجيل الخروج</a>
    </div>
  </div>
</nav>

<div class="container" style="max-width:600px">
  <h3 class="mb-3">إضافة فئة جديدة</h3>

  <?php if ($ok): ?>
    <div class="alert alert-success">تمت إضافة الفئة بنجاح </div>
  <?php endif; ?>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $e) { echo htmlspecialchars($e) . '<br>'; } ?>
    </div>
  <?php endif; ?>

  <form method="post" class="card card-body">
    <div class="mb-3">
      <label class="form-label">اسم الفئة</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <button class="btn btn-primary">حفظ</button>
    <a href="index.php" class="btn btn-link">رجوع</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
