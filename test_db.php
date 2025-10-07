<?php
require_once __DIR__ . '/db.php';
$res = $mysqli->query('SELECT 1 AS ok');
$row = $res ? $res->fetch_assoc() : null;
echo $row && $row['ok'] == 1 ? " الاتصال بقاعدة البيانات ناجح" : " فشل في الاختبار";
