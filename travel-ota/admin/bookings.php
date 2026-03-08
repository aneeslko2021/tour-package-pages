<?php
require __DIR__ . '/../app/bootstrap.php';
if (empty($_SESSION['admin_id'])) { header('Location: /admin/login.php'); exit; }
$db = App\Core\Database::connection();

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="bookings.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Reference','Package ID','Date','Status','Total']);
    foreach ($db->query('SELECT booking_reference, package_id, travel_date, status, total_price FROM bookings ORDER BY id DESC') as $row) {
        fputcsv($out, $row);
    }
    fclose($out);exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validate_csrf($_POST['_csrf'] ?? null)) {
    $stmt = $db->prepare('UPDATE bookings SET status=:status WHERE id=:id');
    $stmt->execute([':status'=>sanitize_input($_POST['status'] ?? 'pending'),':id'=>(int)$_POST['id']]);
}
$bookings = $db->query('SELECT * FROM bookings ORDER BY id DESC')->fetchAll();
?>
<h1>Manage Bookings</h1><a href="?export=csv">Export CSV</a>
<table border="1"><tr><th>Ref</th><th>Status</th><th>Action</th></tr>
<?php foreach($bookings as $b): ?><tr><td><?= e($b['booking_reference']); ?></td><td><?= e($b['status']); ?></td><td><form method="post"><input type="hidden" name="_csrf" value="<?= csrf_token(); ?>"><input type="hidden" name="id" value="<?= (int)$b['id']; ?>"><select name="status"><option>pending</option><option>confirmed</option><option>cancelled</option><option>completed</option></select><button>Update</button></form></td></tr><?php endforeach; ?>
</table>
