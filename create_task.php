require_once 'init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? null);
    $due_date = $_POST['due_date'] ?? null;

    if ($title === '') {
        // xử lý lỗi
    } else {
        $stmt = $pdo->prepare('INSERT INTO tasks (user_id, title, description, due_date) VALUES (:uid, :t, :d, :due)');
        $stmt->execute([
            'uid' => $_SESSION['user_id'],
            't' => $title,
            'd' => $description,
            'due' => $due_date ?: null
        ]);
        header('Location: dashboard.php');
        exit;
    }
}
