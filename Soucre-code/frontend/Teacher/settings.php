<?php
require_once 'Teacher.php';
require_once "../../backend/auth_check.php";
require "../../backend/functions.php";
require_once "../../backend/setUser.php";

if (isset($_SESSION['id'])){
    $id = $_SESSION['id'];
}
else{
    echo "Error: No valid Session found";
    exit();
}
$teacher = setTeacher($id);
$_SESSION['teacher'] = $teacher;
$_SESSION['attendance_taken'] = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="stylesheet" href="../../frontend/Teacher/css/dashboard_styles.css">
    <link rel="icon" href="/resources/images/favicon.svg">
    <title>Attendance System</title>
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
</head>
    <body>
        <?php include "include/topbar.php"?>

        <div class="wrapper">
        <?php  include "include/sidebar.php" ?>
            <div>
            <a href="/frontend/account/confirm.php">Change Password</a>
            </div>
        </div>
       </body>
</html>
