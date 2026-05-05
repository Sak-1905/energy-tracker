<?php include 'db.php'; include 'auth.php'; ?>

<?php
$stmt = $db->prepare("SELECT 
SUM(energy) as total,
AVG(energy) as avg,
MAX(energy) as max
FROM energy_usage WHERE user_id=?");

$stmt->execute([$_SESSION['user_id']]);
$report = $stmt->fetch();
?>

<div class="container">
    <h2>Reports</h2>

    <div class="card">Total: <?php echo $report['total']; ?> kWh</div>
    <div class="card">Average: <?php echo $report['avg']; ?> kWh</div>
    <div class="card">Max: <?php echo $report['max']; ?> kWh</div>
</div>