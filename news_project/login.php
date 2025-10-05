<?php
require 'db.php';
if(isset($_SESSION['user_id'])) header('Location: dashboard.php');

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "ايميل غير صالح";

    if(empty($errors)){
        $stmt = $conn->prepare("SELECT id,name,password FROM users WHERE email = ?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows == 1){
            $stmt->bind_result($id,$name,$hash);
            $stmt->fetch();
            if(password_verify($password, $hash)){
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = "بيانات الدخول خاطئة";
            }
        } else {
            $errors[] = "بيانات الدخول خاطئة";
        }
        $stmt->close();
    }
}
include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4 shadow-sm">
      <h3 class="card-title text-center mb-3">تسجيل دخول</h3>

      <?php if(isset($_GET['registered'])): ?>
        <div class="alert alert-success">تم التسجيل بنجاح، يمكنك الآن تسجيل الدخول</div>
      <?php endif; ?>

      <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?>
        </div>
      <?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label>الايميل</label>
          <input type="email" class="form-control" name="email" required value="<?=isset($email)?htmlspecialchars($email):''?>">
        </div>
        <div class="mb-3">
          <label>كلمة المرور</label>
          <input type="password" class="form-control" name="password" required>
        </div>
        <div class="d-grid">
          <button class="btn btn-custom">دخول</button>
        </div>
      </form>
      <p class="mt-3 text-center">لا تملك حساب؟ <a href="register.php">سجل الآن</a></p>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
