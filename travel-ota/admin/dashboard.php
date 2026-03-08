<?php
require __DIR__ . '/../app/bootstrap.php';
if (empty($_SESSION['admin_id'])) { header('Location: /admin/login.php'); exit; }
$model = new App\Models\BookingModel();
$stats = $model->stats();
$recent = $model->recent();
?>
<h1>Admin Dashboard</h1>
<ul>
<li>Total bookings: <?= (int)$stats['bookings']; ?></li>
<li>Revenue: ₹<?= number_format((float)$stats['revenue'],2); ?></li>
<li>Packages: <?= (int)$stats['packages']; ?></li>
</ul>
<h2>Recent bookings</h2>
<table border="1"><tr><th>Ref</th><th>Package</th><th>Status</th></tr>
<?php foreach($recent as $r): ?><tr><td><?= e($r['booking_reference']); ?></td><td><?= e($r['title']); ?></td><td><?= e($r['status']); ?></td></tr><?php endforeach; ?>
</table>
