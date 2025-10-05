<?php
require 'db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');

include 'header.php';

$res1 = $conn->query("SELECT COUNT(*) as c FROM news WHERE status='active'");
$totalNews = $res1->fetch_assoc()['c'];
$res2 = $conn->query("SELECT COUNT(*) as c FROM categories");
$totalCats = $res2->fetch_assoc()['c'];
$res3 = $conn->query("SELECT COUNT(*) as c FROM news WHERE status='deleted'");
$deleted = $res3->fetch_assoc()['c'];
?>
<div class="row">
  <div class="col-md-12">
    <div class="p-4 rounded shadow-sm" style="background: rgba(255,255,255,0.06);">
      <h2>لوحة التحكم</h2>
      <p>مرحبًا <strong><?=htmlspecialchars($_SESSION['user_name'])?></strong> — هنا تقدر تدير الأخبار والفئات</p>

      <div class="row mt-4">
        <div class="col-md-4">
          <div class="card text-center p-3">
            <h5>الأخبار النشطة</h5>
            <h2><?=$totalNews?></h2>
            <a href="view_news.php" class="btn btn-sm btn-outline-primary">عرض</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center p-3">
            <h5>الفئات</h5>
            <h2><?=$totalCats?></h2>
            <a href="view_categories.php" class="btn btn-sm btn-outline-primary">عرض</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center p-3">
            <h5>الأخبار المحذوفة</h5>
            <h2><?=$deleted?></h2>
            <a href="deleted_news.php" class="btn btn-sm btn-outline-primary">عرض</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
