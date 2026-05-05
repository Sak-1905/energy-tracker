<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $db->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $password]);

    header("Location: login.php");
}
?>

<form method="POST">
    <h2>Register</h2>
    <input name="name" placeholder="Name" required>
    <input name="email" placeholder="Email" required>
    <input type="password" name="password" required>
    <button>Register</button>
</form>