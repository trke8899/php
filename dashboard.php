<?php
require 'config.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$user_id = $_SESSION['user']['id'];

// mapping trạng thái sang tiếng Việt và class badge
$statusLabels = [
    'pending' => 'Chờ',
    'in_progress' => 'Đang xử lý',
    'completed' => 'Hoàn thành'
];
$statusBadgeClass = [
    'pending' => 'bg-secondary text-white',
    'in_progress' => 'bg-warning text-dark',
    'completed' => 'bg-success text-white'
];

// lọc và sort
$status_filter = $_GET['status'] ?? '';
$order = $_GET['order'] ?? 'due_date';
$allowed_orders = ['due_date','created_at','status'];
if (!in_array($order, $allowed_orders)) $order = 'due_date';

$where = "WHERE user_id = :uid";
$params = [':uid' => $user_id];

if ($status_filter && in_array($status_filter, ['pending','in_progress','completed'])) {
    $where .= " AND status = :status";
    $params[':status'] = $status_filter;
}

$stmt = $pdo->prepare("SELECT * FROM tasks $where ORDER BY $order ASC");
$stmt->execute($params);
$tasks = $stmt->fetchAll();

include 'header.php';
?>
<!-- thêm bootstrap icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="mb-0">Công việc của <span class="text-primary"><?=htmlspecialchars($_SESSION['user']['username'])?></span></h3>
    <small class="text-muted">Quản lý công việc — sắp xếp & đánh dấu trạng thái dễ dàng</small>
  </div>
  <div>
    <a href="task_create.php" class="btn btn-primary btn-lg"><i class="bi bi-plus-lg"></i> Thêm công việc</a>
  </div>
</div>

<div class="card mb-4 shadow-sm">
  <div class="card-body">
    <form method="get" class="row g-2 align-items-center">
      <div class="col-sm-4">
        <label class="form-label small mb-1">Lọc trạng thái</label>
        <select name="status" class="form-select">
          <option value="">Tất cả trạng thái</option>
          <option value="pending" <?= $status_filter=='pending' ? 'selected' : '' ?>>Chờ</option>
          <option value="in_progress" <?= $status_filter=='in_progress' ? 'selected' : '' ?>>Đang xử lý</option>
          <option value="completed" <?= $status_filter=='completed' ? 'selected' : '' ?>>Hoàn thành</option>
        </select>
      </div>
      <div class="col-sm-4">
        <label class="form-label small mb-1">Sắp xếp</label>
        <select name="order" class="form-select">
          <option value="due_date" <?=$order=='due_date' ? 'selected' : ''?>>Ngày hết hạn</option>
          <option value="created_at" <?=$order=='created_at' ? 'selected' : ''?>>Ngày tạo</option>
          <option value="status" <?=$order=='status' ? 'selected' : ''?>>Trạng thái</option>
        </select>
      </div>
      <div class="col-auto align-self-end">
        <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Áp dụng</button>
      </div>
    </form>
  </div>
</div>

<?php if(empty($tasks)): ?>
  <div class="alert alert-info rounded-3 shadow-sm">
    <i class="bi bi-info-circle"></i> Chưa có công việc nào. Hãy tạo công việc mới.
  </div>
<?php else: ?>
  <div class="row g-3">
    <?php
      $today = date('Y-m-d');
      foreach($tasks as $t):
        $due = $t['due_date'];
        $isOverdue = ($due && $due < $today && $t['status'] !== 'completed');
        $label = $statusLabels[$t['status']] ?? $t['status'];
        $badgeClass = $statusBadgeClass[$t['status']] ?? 'bg-secondary';
    ?>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="card-title mb-0"><?=htmlspecialchars($t['title'])?></h5>
              <div class="text-end">
                <span class="badge <?=$badgeClass?>"><?= $label ?></span>
                <?php if($isOverdue): ?>
                  <span class="badge bg-danger ms-1">Quá hạn</span>
                <?php endif; ?>
              </div>
            </div>

            <p class="card-text text-muted small mb-2">
              <i class="bi bi-calendar-event"></i>
              Hạn: <?= $due ? date('d/m/Y', strtotime($due)) : '—' ?>
              <span class="ms-2">•</span>
              <small class="ms-2 text-muted">Tạo: <?= date('d/m/Y', strtotime($t['created_at'])) ?></small>
            </p>

            <p class="card-text mb-3" style="white-space:pre-wrap;"><?= nl2br(htmlspecialchars($t['description'])) ?: '<span class="text-muted small">Không có mô tả</span>' ?></p>

            <div class="mt-auto d-flex justify-content-between align-items-center">
              <div class="btn-group">
                <a href="task_edit.php?id=<?=$t['id']?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Sửa</a>
                <a href="task_delete.php?id=<?=$t['id']?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xác nhận xóa công việc này?')"><i class="bi bi-trash"></i> Xóa</a>
              </div>

              <div>
                <?php if($t['status'] !== 'completed'): ?>
                  <form method="post" action="task_edit.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?=$t['id']?>">
                    <input type="hidden" name="status" value="completed">
                    <button class="btn btn-sm btn-success"><i class="bi bi-check2-circle"></i> Hoàn thành</button>
                  </form>
                <?php else: ?>
                  <form method="post" action="task_edit.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?=$t['id']?>">
                    <input type="hidden" name="status" value="pending">
                    <button class="btn btn-sm btn-outline-secondary" title="Đánh dấu lại thành Chờ"><i class="bi bi-arrow-counterclockwise"></i> Đặt lại</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="card-footer bg-white border-0 small text-muted">
            <div class="d-flex justify-content-between">
              <div>
                <i class="bi bi-clock-history"></i> <?= date('H:i d/m/Y', strtotime($t['created_at'])) ?>
              </div>
              <div>
                ID: <?=$t['id']?>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
