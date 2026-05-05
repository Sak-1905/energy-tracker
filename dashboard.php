<?php include 'db.php'; include 'auth.php'; ?>

<?php
$stmt = $db->prepare("SELECT date, SUM(energy) as total 
FROM energy_usage WHERE user_id=? GROUP BY date");

$stmt->execute([$_SESSION['user_id']]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$dates = [];
$values = [];

foreach ($data as $row) {
    $dates[] = $row['date'];
    $values[] = $row['total'];
}
?>

<link rel="stylesheet" href="assets/style.css">

<div class="navbar">
    Dashboard | <a href="logout.php">Logout</a>
</div>

<div class="container">
    <div class="card">
        <canvas id="chart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [{
            label: 'Energy Usage',
            data: <?php echo json_encode($values); ?>
        }]
    }
});
</script>