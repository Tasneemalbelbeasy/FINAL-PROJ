<?php
require_once __DIR__ . '/db.php';

$errors = [];
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';



  
  
  if ($name === '' || $email === '' || $password === '') {
    $errors[] = 'جميع الحقول مطلوبة.';
  } else {

    $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();




    if ($stmt->num_rows > 0) {
      $errors[] = 'هذا البريد مستخدم بالفعل.';
    } else {

      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $mysqli->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
      $stmt->bind_param('sss', $name, $email, $hash);
      if ($stmt->execute()) {
        $ok = true;
      } else {
        $errors[] = 'فشل ';
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل حساب</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">نظام الأخبار</a>
  </div>
</nav>

<div class="container" style="max-width:600px">
  <h3 class="mb-3">تسجيل حساب جديد</h3>

  <?php if ($ok): ?>
    <div class="alert alert-success">تم إنشاء الحساب بنجاح </div>
  <?php endif; ?>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $e) { echo htmlspecialchars($e) . '<br>'; } ?>
    </div>
  <?php endif; ?>

  <form method="post" class="card card-body">
    <div class="mb-3">
      <label class="form-label">الاسم</label>
      <input type="text" name="name" class="form-control" required value="<?= isset($name)?htmlspecialchars($name):'' ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">البريد الإلكتروني</label>
      <input type="email" name="email" class="form-control" required value="<?= isset($email)?htmlspecialchars($email):'' ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">كلمة المرور</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button class="btn btn-primary">تسجيل</button>
    <a href="index.php" class="btn btn-link">رجوع</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
