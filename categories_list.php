<?php
require_once __DIR__ . '/auth.php'; 
require_once __DIR__ . '/db.php';   

$res = $mysqli->query("SELECT id, name, created_at FROM categories ORDER BY id DESC");
?>




<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>عرض الفئات</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">نظام الأخبار</a>
    <div class="d-flex">
      <a class="btn btn-outline-secondary btn-sm me-2" href="categories_add.php">إضافة فئة</a>
      <a class="btn btn-outline-danger btn-sm" href="logout.php">تسجيل الخروج</a>
    </div>
  </div>
</nav>

<div class="container">
  <h3 class="mb-3">جميع الفئات</h3>

  <table class="table table-striped table-bordered text-center align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>اسم الفئة</th>
        <th>تاريخ الإضافة</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?= (int)$row['id'] ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
