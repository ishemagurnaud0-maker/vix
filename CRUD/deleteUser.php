<?php
session_start();

if($_SESSION["role"] !== "admin"){
    header("Location: ../login.php");
    exit();
}

require_once(__DIR__ . '/../includes/dbh.inc.php');

$id = $_GET["id"];

if($id == $_SESSION["user_id"]){
    die("You cannot delete yourself!");
}

$query = "DELETE FROM meta_users WHERE Id = :id";
$stmt = $pdo->prepare($query);
$stmt->bindParam(":id", $id);
$stmt->execute();

header("Location: ../adminDash.php");
exit();