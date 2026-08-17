<?php
session_start();
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include 'layout/header.html'; ?>

    <h1>Selamat Datang di Dashboard</h1>
    <p>Selamat Datang Kembali, <?php echo $_SESSION["username"]; ?>!</p>
    <form action="dashboard.php" method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>

    <?php include 'layout/footer.html'; ?>
</body>
</html>