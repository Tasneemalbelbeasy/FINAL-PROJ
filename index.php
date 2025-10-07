<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// نجلب كل الأخبار النشطة مع اسم الفئة
$q = "
  SELECT n.id, n.title, n.image, n.created_at, c.name AS category_name
  FROM news n
  JOIN categories c ON c.id = n.category_id
  WHERE n.status = 'active'
  ORDER BY n.id DESC
";
$res = $mysqli->query($q);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الصفحة الرئيسية</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>.thumb{width:80px;height:60px;object-fit:cover;border-radius:6px}</style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">نظام الأخبار</a>
    <div class="d-flex">
      <span class="navbar-text me-3">أهلاً، <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
      <a class="btn btn-outline-danger btn-sm" href="logout.php">تسجيل الخروج</a>
    </div>
  </div>
</nav>

<div class="container">
  
  <div class="mb-4 d-flex flex-wrap gap-2">
    <a class="btn btn-primary" href="categories_add.php">إضافة فئة</a>
    <a class="btn btn-outline-primary" href="categories_list.php">عرض الفئات</a>
    <a class="btn btn-outline-secondary" href="news_list.php">عرض جميع الأخبار</a>
    <a class="btn btn-success" href="news_add.php">إضافة خبر</a>
    <a class="btn btn-outline-warning" href="news_deleted.php">عرض الأخبار المحذوفة</a>
  </div>

 
  <h4 class="mb-3">جميع الأخبار</h4>
  <table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th><th>الصورة</th><th>العنوان</th><th>الفئة</th><th>تاريخ الإضافة</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?= (int)$row['id'] ?></td>
          <td>
            <?php if(!empty($row['image'])): ?>
              <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="thumb" alt="">
            <?php else: ?>
              <span class="text-muted">بدون صورة</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= htmlspecialchars($row['category_name']) ?></td>
          <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
