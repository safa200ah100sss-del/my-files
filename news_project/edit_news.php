<?php
require 'db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');

if(!isset($_GET['id'])) header('Location: view_news.php');
$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$news = $res->fetch_assoc();
$stmt->close();

if(!$news) header('Location: view_news.php');

$errors = [];
$catsRes = $conn->query("SELECT * FROM categories ORDER BY name");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title']);
    $category = intval($_POST['category']);
    $details = trim($_POST['details']);

    if(!$title) $errors[] = "عنوان الخبر مطلوب";
    if(!$category) $errors[] = "اختر فئة";
    if(!$details) $errors[] = "تفاصيل الخبر مطلوبة";

    $imageName = $news['image'];
    if(isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE){
        $img = $_FILES['image'];
        $allowed = ['image/jpeg','image/png','image/gif'];
        if(!in_array($img['type'], $allowed)) $errors[] = "نوع الصورة غير مسموح";
        if($img['size'] > 2*1024*1024) $errors[] = "حجم الصورة يجب أن لا يتجاوز 2 ميجابايت";

        if(empty($errors)){
            $ext = pathinfo($img['name'], PATHINFO_EXTENSION);
            $imageName = time()."_".bin2hex(random_bytes(5)).".$ext";
            move_uploaded_file($img['tmp_name'], __DIR__ . "/uploads/" . $imageName);
            if($news['image'] && file_exists(__DIR__ . "/uploads/" . $news['image'])){
                @unlink(__DIR__ . "/uploads/" . $news['image']);
            }
        }
    }

    if(empty($errors)){
        $stmt = $conn->prepare("UPDATE news SET title=?, category_id=?, details=?, image=? WHERE id=?");
        $stmt->bind_param("sissi", $title, $category, $details, $imageName, $id);
        if($stmt->execute()){
            header('Location: view_news.php?updated=1');
            exit;
        } else {
            $errors[] = "حدث خطأ أثناء التعديل";
        }
        $stmt->close();
    }
}

include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card p-3">
      <h4>تعديل الخبر</h4>

      <?php if(!empty($errors)): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div><?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label>العنوان</label>
          <input type="text" name="title" class="form-control" required value="<?=htmlspecialchars($news['title'])?>">
        </div>

        <div class="mb-3">
          <label>الفئة</label>
          <select name="category" class="form-select" required>
            <option value="">-- اختر --</option>
            <?php while($c = $catsRes->fetch_assoc()): ?>
              <option value="<?=$c['id']?>" <?=($c['id'] == $news['category_id'])?'selected':''?>><?=htmlspecialchars($c['name'])?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="mb-3">
          <label>تفاصيل الخبر</label>
          <textarea name="details" class="form-control" rows="6" required><?=htmlspecialchars($news['details'])?></textarea>
        </div>

        <div class="mb-3">
          <label>الصورة الحالية</label><br>
          <?php if($news['image']): ?><img src="uploads/<?=htmlspecialchars($news['image'])?>" style="width:120px;height:80px;object-fit:cover;"><?php else: ?>لا توجد صورة<?php endif; ?>
        </div>

        <div class="mb-3">
          <label>تغيير الصورة (اختياري)</label>
          <input type="file" name="image" class="form-control">
        </div>

        <div class="d-grid">
          <button class="btn btn-custom">حفظ التعديلات</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
