<?php
require __DIR__ . '/../app/bootstrap.php';

use App\Models\AdminModel;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['_csrf'] ?? null)) {
        $error = 'Invalid request';
    } else {
        $model = new AdminModel();
        $admin = $model->findByEmail(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
        if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            header('Location: /admin/dashboard.php');
            exit;
        }
        $error = 'Invalid credentials';
    }
}
?>
<form method="post">
    <input type="hidden" name="_csrf" value="<?= csrf_token(); ?>">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Login</button>
    <?php if (!empty($error)): ?><p><?= e($error); ?></p><?php endif; ?>
</form>
