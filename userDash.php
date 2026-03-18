<?php
session_start();
if($_SESSION["role"] !== "user"){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f8;
}

.navbar {
    background: #1e293b;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
}

.container {
    padding: 30px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    width: 300px;
    box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Dashboard</h2>
    <a href="logout.php" style="color:white;">Logout</a>
</div>

<div class="container">
    <div class="card">
        <h3>Hello, <?php echo $_SESSION["username"]; ?> !</h3>
        <p>Welcome to your account.</p>
    </div>
</div>

</body>
</html>