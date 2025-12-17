<?php
require 'config.php';
if (isset($_SESSION['user'])) header('Location: dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') $error = 'Vui lòng nhập đầy đủ.';
    else {
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = :u LIMIT 1");
        $stmt->execute([':u'=>$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = ['id'=>$user['id'],'username'=>$username];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username hoặc mật khẩu không đúng.';
        }
    }
}
include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Đăng nhập</h4>
        <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" value="<?=htmlspecialchars($_POST['username'] ?? '')?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input name="password" type="password" class="form-control">
          </div>
          <div class="d-grid">
            <button class="btn btn-success">Đăng nhập</button>
          </div>
        </form>
        <hr>
        <small>Chưa có tài khoản? <a href="register.php">Đăng ký</a></small>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
