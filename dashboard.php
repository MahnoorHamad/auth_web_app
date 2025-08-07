<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dash">
        <h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>
        <p>Your email: <?php echo $_SESSION['email']; ?></p>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>
