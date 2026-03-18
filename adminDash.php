<?php
session_start();

if(!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin"){
    header("Location: login.php");
    exit();
}

require_once "includes/dbh.inc.php";

$query = "SELECT Id, Username, Email, role FROM meta_users";
$stmt = $pdo->query($query);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body {
    margin: 0;
    font-family: system-ui, -apple-system, Segoe UI, Roboto;
    background: #f8fafc;
    color: #1e293b;
}

/* Sidebar */
.sidebar {
    width: 220px;
    height: 100vh;
    background: #0f172a;
    color: #e2e8f0;
    position: fixed;
    padding: 25px 20px;
}

.sidebar h2 {
    font-size: 18px;
    margin-bottom: 40px;
}

.sidebar a {
    display: block;
    color: #94a3b8;
    text-decoration: none;
    margin: 12px 0;
    font-size: 14px;
}

.sidebar a:hover {
    color: #ffffff;
}

/* Main */
.main {
    margin-left: 240px;
    padding: 40px;
}

.header {
    margin-bottom: 25px;
}

.header h1 {
    font-size: 22px;
    margin-bottom: 5px;
}

.header p {
    color: #64748b;
    font-size: 14px;
}

/* Card */
.card {
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    font-size: 14px;
}

th {
    text-align: left;
    color: #64748b;
    font-weight: 500;
    border-bottom: 1px solid #e2e8f0;
    padding: 10px 5px;
}

td {
    padding: 12px 5px;
    border-bottom: 1px solid #f1f5f9;
}

tr:hover {
    background: #f9fafb;
}

/* Role badge */
.role {
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 12px;
}

.admin {
    background: #fee2e2;
    color: #991b1b;
}

.user {
    background: #e0f2fe;
    color: #075985;
}

/* Delete */
.delete-btn {
    color: #dc2626;
    text-decoration: none;
    font-size: 13px;
}

.delete-btn:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="#">Dashboard</a>
    <a href="#">Users</a>
    <a href="logout.php">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <div class="header">
        <h1>Welcome, <?php echo $_SESSION["username"]; ?> 👑</h1>
        <p>Manage users and system access</p>
    </div>

    <div class="card">
        <h3 style="margin:0; font-size:16px;">Users</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>

            <?php foreach($users as $user): ?>
            <tr>
                <td><?php echo $user["Id"]; ?></td>
                <td><?php echo htmlspecialchars($user["Username"]); ?></td>
                <td><?php echo htmlspecialchars($user["Email"]); ?></td>
                <td>
                    <span class="role <?php echo $user["role"]; ?>">
                        <?php echo $user["role"]; ?>
                    </span>
                </td>
                <td>
                    <?php if($user["Id"] != $_SESSION["user_id"]): ?>
                        <a class="delete-btn" href="CRUD/deleteUser.php?id=<?php echo $user["Id"]; ?>">Delete</a>
                    <?php else: ?>
                        <span style="color:#94a3b8;">You</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>
    </div>

</div>

</body>
</html>