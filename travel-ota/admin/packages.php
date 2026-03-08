<?php
require __DIR__ . '/../app/bootstrap.php';
if (empty($_SESSION['admin_id'])) { header('Location: /admin/login.php'); exit; }
$db = App\Core\Database::connection();
$config = require __DIR__ . '/../config/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf($_POST['_csrf'] ?? null)) {
    $stmt = $db->prepare('INSERT INTO packages (title,slug,destination_id,duration_days,duration_nights,adult_price,child_price,infant_price,description,highlights,theme,status) VALUES (:title,:slug,:destination_id,:duration_days,:duration_nights,:adult_price,:child_price,:infant_price,:description,:highlights,:theme,:status)');
    $stmt->execute([
        ':title'=>sanitize_input($_POST['title'] ?? ''),':slug'=>sanitize_input($_POST['slug'] ?? ''),':destination_id'=>(int)$_POST['destination_id'],':duration_days'=>(int)$_POST['duration_days'],':duration_nights'=>(int)$_POST['duration_nights'],':adult_price'=>(float)$_POST['adult_price'],':child_price'=>(float)$_POST['child_price'],':infant_price'=>(float)$_POST['infant_price'],':description'=>sanitize_input($_POST['description'] ?? ''),':highlights'=>sanitize_input($_POST['highlights'] ?? ''),':theme'=>sanitize_input($_POST['theme'] ?? 'family'),':status'=>sanitize_input($_POST['status'] ?? 'active')
    ]);

    $packageId = (int) $db->lastInsertId();
    if (!empty($_FILES['image']['tmp_name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
        $mime = mime_content_type($_FILES['image']['tmp_name']);
        if (in_array($mime, $config['allowed_image_types'], true) && $_FILES['image']['size'] <= $config['max_upload_size']) {
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'pkg_' . $packageId . '_' . time() . '.' . strtolower($extension);
            $target = $config['upload_path'] . '/' . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $imgStmt = $db->prepare('INSERT INTO package_images (package_id, image_path, alt_text, sort_order) VALUES (:package_id,:image_path,:alt_text,0)');
                $imgStmt->execute([':package_id' => $packageId, ':image_path' => '/uploads/package-images/' . $filename, ':alt_text' => sanitize_input($_POST['title'] ?? 'Package Image')]);
            }
        }
    }
}

$packages = $db->query('SELECT * FROM packages ORDER BY id DESC')->fetchAll();
?>
<h1>Manage Packages</h1>
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="_csrf" value="<?= csrf_token(); ?>">
<input name="title" placeholder="Title" required><input name="slug" placeholder="Slug" required><input name="destination_id" type="number" required>
<input name="duration_days" type="number" required><input name="duration_nights" type="number" required>
<input name="adult_price" type="number" step="0.01" required><input name="child_price" type="number" step="0.01" required><input name="infant_price" type="number" step="0.01" required>
<textarea name="description" placeholder="Description"></textarea><textarea name="highlights" placeholder="Highlights"></textarea><input name="theme" placeholder="Theme"><select name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select>
<input type="file" name="image" accept="image/jpeg,image/png,image/webp">
<button>Save</button></form>
<table border="1"><?php foreach($packages as $p): ?><tr><td><?= (int)$p['id']; ?></td><td><?= e($p['title']); ?></td><td><?= e($p['status']); ?></td></tr><?php endforeach; ?></table>
