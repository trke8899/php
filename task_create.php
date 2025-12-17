<?php
require 'config.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $due = $_POST['due_date'] ?: null;

    if ($title === '') $errors[] = 'Tiêu đề không được rỗng.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, due_date) VALUES (:uid,:t,:d,:dd)");
        $stmt->execute([
            ':uid' => $_SESSION['user']['id'],
            ':t' => $title,
            ':d' => $desc ?: null,
            ':dd' => $due
        ]);
        header('Location: dashboard.php');
        exit;
    }
}

include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4>Thêm công việc mới</h4>
        <?php if($errors): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Tiêu đề</label>
            <input name="title" class="form-control" value="<?=htmlspecialchars($_POST['title'] ?? '')?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="4"><?=htmlspecialchars($_POST['description'] ?? '')?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Ngày hết hạn</label>
            <input type="date" name="due_date" class="form-control" value="<?=htmlspecialchars($_POST['due_date'] ?? '')?>">
          </div>
          <div class="d-grid">
            <button class="btn btn-primary">Lưu</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
