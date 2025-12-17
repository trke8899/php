<?php
require 'config.php';
if (isset($_SESSION['user'])) header('Location: dashboard.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($username === '' || $password === '') $errors[] = 'Vui lòng nhập username và mật khẩu.';
    if ($password !== $password2) $errors[] = 'Mật khẩu xác nhận không khớp.';

    if (empty($errors)) {
        // check username/email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u OR (email IS NOT NULL AND email = :e) LIMIT 1");
        $stmt->execute([':u'=>$username, ':e'=>$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Username hoặc email đã tồn tại.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (:u, :p, :e)");
            $ins->execute([':u'=>$username, ':p'=>$hash, ':e'=>($email ?: null)]);
            $_SESSION['user'] = ['id'=>$pdo->lastInsertId(), 'username'=>$username];
            header('Location: dashboard.php');
            exit;
        }
    }
}
include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title mb-3">Đăng ký</h4>

        <?php if($errors): ?>
          <div class="alert alert-danger">
            <?php foreach($errors as $e) echo "<div>" .htmlspecialchars($e). "</div>"; ?>
          </div>
        <?php endif; ?>

        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" required value="<?=htmlspecialchars($_POST['username'] ?? '')?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email (tuỳ chọn)</label>
            <input name="email" type="email" class="form-control" value="<?=htmlspecialchars($_POST['email'] ?? '')?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input name="password" type="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Xác nhận mật khẩu</label>
            <input name="password2" type="password" class="form-control" required>
          </div>
          <div class="d-grid">
            <button class="btn btn-primary">Tạo tài khoản</button>
          </div>
        </form>
        <hr>
        <small>Đã có tài khoản? <a href="login.php">Đăng nhập</a></small>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
