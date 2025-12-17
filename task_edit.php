<?php
require 'config.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$user_id = $_SESSION['user']['id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // cập nhật (có thể là đổi status từ dashboard)
    $id = intval($_POST['id']);
    $status = $_POST['status'] ?? null;

    if ($status && in_array($status, ['pending','in_progress','completed'])) {
        $up = $pdo->prepare("UPDATE tasks SET status = :s WHERE id = :id AND user_id = :uid");
        $up->execute([':s'=>$status, ':id'=>$id, ':uid'=>$user_id]);
        header('Location: dashboard.php');
        exit;
    } else {
        // form save từ trang edit
        $title = trim($_POST['title'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $due = $_POST['due_date'] ?: null;
        $id = intval($_POST['id']);

        if ($title === '') $errors[] = 'Tiêu đề không được rỗng.';
        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE tasks SET title = :t, description = :d, due_date = :dd WHERE id = :id AND user_id = :uid");
            $stmt->execute([':t'=>$title, ':d'=>$desc ?: null, ':dd'=>$due, ':id'=>$id, ':uid'=>$user_id]);
            header('Location: dashboard.php');
            exit;
        }
    }
}

// GET hiển thị form
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :uid");
$stmt->execute([':id'=>$id, ':uid'=>$user_id]);
$task = $stmt->fetch();
if (!$task) {
    header('Location: dashboard.php');
    exit;
}

include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4>Sửa công việc</h4>
        <?php if($errors): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div><?php endif; ?>
        <form method="post">
          <input type="hidden" name="id" value="<?=$task['id']?>">
          <div class="mb-3">
            <label class="form-label">Tiêu đề</label>
            <input name="title" class="form-control" value="<?=htmlspecialchars($task['title'])?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="4"><?=htmlspecialchars($task['description'])?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Ngày hết hạn</label>
            <input type="date" name="due_date" class="form-control" value="<?=htmlspecialchars($task['due_date'])?>">
          </div>
          <div class="mb-3">
    <label class="form-label">Trạng thái</label>
    <select name="status" class="form-select">
        <option value="pending" <?= $task['status']=='pending' ? 'selected' : '' ?>>Chờ</option>
        <option value="in_progress" <?= $task['status']=='in_progress' ? 'selected' : '' ?>>Đang xử lý</option>
        <option value="completed" <?= $task['status']=='completed' ? 'selected' : '' ?>>Hoàn thành</option>
    </select>
</div>

          <div class="d-flex gap-2">
            <button class="btn btn-primary">Lưu thay đổi</button>
            <a href="dashboard.php" class="btn btn-outline-secondary">Hủy</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
