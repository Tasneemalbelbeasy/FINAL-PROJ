<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$q = "
  SELECT n.id, n.title, n.image, n.created_at, c.name AS category_name
  FROM news n
  JOIN categories c ON n.category_id = c.id
  WHERE n.status = 'deleted'
  ORDER BY n.id DESC
";
$res = $mysqli->query($q);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الأخبار المحذوفة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>.thumb{width:80px;height:60px;object-fit:cover;border-radius:6px}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">نظام الأخبار</a>
    <div class="d-flex">
      <a class="btn btn-outline-secondary btn-sm me-2" href="news_list.php">جميع الأخبار</a>
      <a class="btn btn-outline-danger btn-sm" href="logout.php">تسجيل الخروج</a>
    </div>
  </div>
</nav>

<div class="container">
  <h3 class="mb-3">الأخبار المحذوفة</h3>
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
            <?php if($row['image']): ?>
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
