<?php
require 'db.php';
if(isset($_SESSION['user_id'])) header('Location: dashboard.php');

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if(!$name) $errors[] = "الاسم مطلوب";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "ايميل غير صالح";
    if(strlen($password) < 6) $errors[] = "كلمة السر لازم تكون 6 أحرف على الأقل";
    if($password !== $password_confirm) $errors[] = "كلمتا المرور غير متطابقتين";

    if(empty($errors)){
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            $errors[] = "الايميل مسجل مسبقاً";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $ins->bind_param("sss", $name, $email, $hash);
            if($ins->execute()){
                header('Location: login.php?registered=1');
                exit;
            } else {
                $errors[] = "حدث خطأ، حاول مجدداً";
            }
        }
        $stmt->close();
    }
}
include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4 shadow-sm">
      <h3 class="card-title text-center mb-3">تسجيل حساب جديد</h3>

      <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?>
        </div>
      <?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label>الاسم</label>
          <input type="text" class="form-control" name="name" required value="<?=isset($name)?htmlspecialchars($name):''?>">
        </div>
        <div class="mb-3">
          <label>الايميل</label>
          <input type="email" class="form-control" name="email" required value="<?=isset($email)?htmlspecialchars($email):''?>">
        </div>
        <div class="mb-3">
          <label>كلمة المرور</label>
          <input type="password" class="form-control" name="password" required>
        </div>
        <div class="mb-3">
          <label>تأكيد كلمة المرور</label>
          <input type="password" class="form-control" name="password_confirm" required>
        </div>
        <div class="d-grid">
          <button class="btn btn-custom">سجّل الآن</button>
        </div>
      </form>
      <p class="mt-3 text-center">هل لديك حساب؟ <a href="login.php">تسجيل دخول</a></p>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
