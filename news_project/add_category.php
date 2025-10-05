<?php
require 'db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    if(!$name) $errors[] = "اسم الفئة مطلوب";
    if(empty($errors)){
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s",$name);
        if($stmt->execute()){
            header('Location: view_categories.php?added=1');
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
  <div class="col-md-6">
    <div class="card p-4">
      <h4>إضافة فئة</h4>

      <?php if(!empty($errors)): ?>
        <div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label>اسم الفئة</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="d-grid">
          <button class="btn btn-custom">حفظ الفئة</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
