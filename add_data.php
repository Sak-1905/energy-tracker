<?php include 'db.php'; include 'auth.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $db->prepare("INSERT INTO energy_usage 
    (user_id,date,appliance,energy,duration,notes)
    VALUES (?,?,?,?,?,?)");

    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['date'],
        $_POST['appliance'],
        $_POST['energy'],
        $_POST['duration'],
        $_POST['notes']
    ]);
}
?>

<form method="POST">
    <h2>Add Energy Usage</h2>

    <input type="date" name="date" required>
    <input name="appliance" placeholder="Appliance">
    <input name="energy" placeholder="Energy (kWh)" required>
    <input name="duration" placeholder="Duration">
    <textarea name="notes"></textarea>

    <button>Submit</button>
</form>