<?php
require 'db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');

include 'header.php';

$sql = "SELECT n.*, c.name AS category_name, u.name AS author
        FROM news n
        JOIN categories c ON n.category_id = c.id
        JOIN users u ON n.user_id = u.id
        WHERE n.status='active'
        ORDER BY n.id DESC";
$res = $conn->query($sql);
?>
<div class="row">
  <div class="col-md-12">
    <div class="card p-3">
      <h4>قائمة الأخبار</h4>
      <?php if(isset($_GET['added'])): ?><div class="alert alert-success">تم الإضافة</div><?php endif; ?>
      <table class="table table-striped table-bordered align-middle">
        <thead>
          <tr><th>#</th><th>العنوان</th><th>الفئة</th><th>الكاتب</th><th>الصورة</th><th>تاريخ</th><th>عمليات</th></tr>
        </thead>
        <tbody>
          <?php while($row = $res->fetch_assoc()): ?>
            <tr>
              <td><?=$row['id']?></td>
              <td><?=htmlspecialchars($row['title'])?></td>
              <td><?=htmlspecialchars($row['category_name'])?></td>
              <td><?=htmlspecialchars($row['author'])?></td>
              <td>
                <?php if($row['image']): ?>
                  <img src="uploads/<?=htmlspecialchars($row['image'])?>" style="width:80px; height:50px; object-fit:cover;">
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td><?=date('Y-m-d', strtotime($row['created_at']))?></td>
              <td>
                <a href="edit_news.php?id=<?=$row['id']?>" class="btn btn-sm btn-primary">تعديل</a>
                <a href="delete_news.php?id=<?=$row['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('هل تريد حذف هذا الخبر؟')">حذف</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
