<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News System</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="dashboard.php">NewsSys</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navmenu">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <?php if(isset($_SESSION['user_id'])): ?>
              <li class="nav-item"><a class="nav-link" href="dashboard.php">الرئيسية</a></li>
              <li class="nav-item"><a class="nav-link" href="add_category.php">إضافة فئة</a></li>
              <li class="nav-item"><a class="nav-link" href="view_categories.php">عرض الفئات</a></li>
              <li class="nav-item"><a class="nav-link" href="add_news.php">إضافة خبر</a></li>
              <li class="nav-item"><a class="nav-link" href="view_news.php">عرض الأخبار</a></li>
              <li class="nav-item"><a class="nav-link" href="deleted_news.php">الأخبار المحذوفة</a></li>
            <?php endif; ?>
          </ul>

          <ul class="navbar-nav ms-auto">
            <?php if(isset($_SESSION['user_id'])): ?>
              <li class="nav-item"><span class="navbar-text text-light me-2">مرحباً، <?=htmlspecialchars($_SESSION['user_name'])?></span></li>
              <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="logout.php">تسجيل خروج</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="btn btn-outline-light btn-sm me-2" href="login.php">تسجيل دخول</a></li>
              <li class="nav-item"><a class="btn btn-warning btn-sm" href="register.php">تسجيل جديد</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-4">
