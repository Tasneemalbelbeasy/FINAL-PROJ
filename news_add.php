<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$errors = [];
$ok = false;

$cats = $mysqli->query("SELECT id, name FROM categories ORDER BY name ASC");



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $details = trim($_POST['details'] ?? '');
  $imageName = null;  

  if ($title === '' || $category_id === 0 || $details === '') {
    $errors[] = 'كل الحقول مطلوبة (عدا الصورة اختيارية).';
  }



  if (!empty($_FILES['image']['name'])) {
    $allowed = ['jpg','jpeg','png','gif'];              
    $maxSize = 2 * 1024 * 1024;                        
    $size = (int)($_FILES['image']['size'] ?? 0);
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
      $errors[] = 'امتداد الصورة غير مسموح. المسموح: jpg, jpeg, png, gif';
    } elseif ($size > $maxSize) {
      $errors[] = 'حجم الصورة أكبر من 2MB.';
    } else {
      $imageName = 'img_' . time() . '_' . rand(1000,9999) . '.' . $ext;
      $dest = __DIR__ . '/uploads/' . $imageName;

      if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
        $errors[] = 'فشل رفع الصورة.';
        $imageName = null;
      }
    }
  }




  if (!$errors) {
    $user_id = $_SESSION['user']['id'];
    $status = 'active';
    $stmt = $mysqli->prepare("INSERT INTO news (title, category_id, details, image, user_id, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sissis', $title, $category_id, $details, $imageName, $user_id, $status);

    if ($stmt->execute()) {
      $ok = true;
      $title = $details = '';
      $category_id = 0;
      $imageName = null;
    } else {
      $errors[] = 'فشل حفظ الخبر.';
    }
  }
}
?>






<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إضافة خبر</title>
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

<div class="container" style="max-width:700px">
  <h3 class="mb-3">إضافة خبر جديد</h3>

  <?php if ($ok): ?>
    <div class="alert alert-success">تمت إضافة الخبر بنجاح </div>
  <?php endif; ?>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $e) { echo htmlspecialchars($e) . '<br>'; } ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="card card-body">
    <div class="mb-3">
      <label class="form-label">عنوان الخبر</label>
      <input type="text" name="title" class="form-control" required value="<?= isset($title)?htmlspecialchars($title):'' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">الفئة</label>
      <select name="category_id" class="form-select" required>
        <option value="">— اختر فئة —</option>
        <?php while($c = $cats->fetch_assoc()): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (isset($category_id) && $category_id==$c['id'])?'selected':'' ?>>
            <?= htmlspecialchars($c['name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">تفاصيل الخبر</label>
      <textarea name="details" class="form-control" rows="5" required><?= isset($details)?htmlspecialchars($details):'' ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">صورة الخبر (اختياري)</label>
      <input type="file" name="image" class="form-control" accept="image/*">
      <div class="form-text">المسموح: jpg, jpeg, png, gif — الحد الأقصى: 2MB</div>
    </div>

    <button class="btn btn-primary">حفظ</button>
    <a href="index.php" class="btn btn-link">رجوع</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
