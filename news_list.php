<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $stmt = $mysqli->prepare("UPDATE news SET status='deleted' WHERE id=? LIMIT 1");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  header("Location: news_list.php");
  exit;
}

$query = "
  SELECT n.id, n.title, n.image, n.created_at, c.name AS category_name
  FROM news n
  JOIN categories c ON n.category_id = c.id
  WHERE n.status = 'active'
  ORDER BY n.id DESC
";
$res = $mysqli->query($query);





?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>عرض الأخبار</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>.thumb{width:80px;height:60px;object-fit:cover;border-radius:6px}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">نظام الأخبار</a>
    <div class="d-flex">
      <a class="btn btn-outline-secondary btn-sm me-2" href="news_add.php">إضافة خبر</a>
      <a class="btn btn-outline-danger btn-sm" href="logout.php">تسجيل الخروج</a>
    </div>
  </div>
</nav>

<div class="container">
  <h3 class="mb-3">جميع الأخبار</h3>
  <table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th><th>الصورة</th><th>العنوان</th><th>الفئة</th><th>تاريخ الإضافة</th><th>خيارات</th>
      </tr>
    </thead>
    <tbody>
<?php while ($row = $res->fetch_assoc()): ?>
  <tr>
    <td><?= (int)$row['id'] ?></td>
    <td>
      <?php if (!empty($row['image'])): ?>
        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="thumb" alt="">
      <?php else: ?>
        <span class="text-muted">بدون صورة</span>
      <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><?= htmlspecialchars($row['category_name']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
    <td>
      <a href="news_edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-primary"> تعديل</a>
      <a href="?delete=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-danger"
         onclick="return confirm('هل أنت متأكد من الحذف؟')"> حذف</a>
    </td>
  </tr>
<?php endwhile; ?>
</tbody>

