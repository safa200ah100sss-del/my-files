<?php
require 'db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');

include 'header.php';
$res = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>
<div class="row">
  <div class="col-md-8">
    <div class="card p-3">
      <h4>قائمة الفئات</h4>
      <?php if(isset($_GET['added'])): ?><div class="alert alert-success">تمت الإضافة</div><?php endif; ?>
      <table class="table table-striped table-bordered">
        <thead>
          <tr><th>ID</th><th>الاسم</th></tr>
        </thead>
        <tbody>
          <?php while($row = $res->fetch_assoc()): ?>
            <tr>
              <td><?=$row['id']?></td>
              <td><?=htmlspecialchars($row['name'])?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
