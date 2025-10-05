<?php
require 'db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');

$errors = [];
$catsRes = $conn->query("SELECT * FROM categories ORDER BY name");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title']);
    $category = intval($_POST['category']);
    $details = trim($_POST['details']);
    $user_id = $_SESSION['user_id'];

    if(!$title) $errors[] = "عنوان الخبر مطلوب";
    if(!$category) $errors[] = "اختر فئة";
    if(!$details) $errors[] = "تفاصيل الخبر مطلوبة";

    $imageName = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE){
        $img = $_FILES['image'];
        $allowed = ['image/jpeg','image/png','image/gif'];
        if(!in_array($img['type'], $allowed)) $errors[] = "نوع الصورة غير مسموح (jpg/png/gif فقط)";
        if($img['size'] > 2*1024*1024) $errors[] = "حجم الصورة يجب أن لا يتجاوز 2 ميجابايت";

        if(empty($errors)){
            $ext = pathinfo($img['name'], PATHINFO_EXTENSION);
            $imageName = time()."_".bin2hex(random_bytes(5)).".$ext";
            move_uploaded_file($img['tmp_name'], __DIR__ . "/uploads/" . $imageName);
        }
    }

    if(empty($errors)){
        $stmt = $conn->prepare("INSERT INTO news (title,category_id,details,image,user_id) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sissi", $title, $category, $details, $imageName, $user_id);
        if($stmt->execute()){
            header('Location: view_news.php?added=1');
            exit;
        } else {
            $errors[] = "خطأ أثناء الحفظ";
        }
        $stmt->close();
    }
}

include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card p-3">
      <h4>إضافة خبر</h4>

      <?php if(!empty($errors)): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div><?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label>العنوان</label>
          <input type="text" name="title" class="form-control" required value="<?=isset($title)?htmlspecialchars($title):''?>">
        </div>

        <div class="mb-3">
          <label>الفئة</label>
          <select name="category" class="form-select" required>
            <option value="">-- اختر --</option>
            <?php while($c = $catsRes->fetch_assoc()): ?>
              <option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="mb-3">
          <label>تفاصيل الخبر</label>
          <textarea name="details" class="form-control" rows="6" required><?=isset($details)?htmlspecialchars($details):''?></textarea>
        </div>

        <div class="mb-3">
          <label>صورة الخبر (اختياري)</label>
          <input type="file" name="image" class="form-control">
        </div>

        <div class="d-grid">
          <button class="btn btn-custom">حفظ الخبر</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
