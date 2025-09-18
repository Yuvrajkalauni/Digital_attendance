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
    <div class="container">
        <h1>Dashboard</h1>
        <div class="breadcrumb">&gt; Home / Dashboard</div>

        <div class="actions">
            <div class="action-box" onclick="window.location.href = 'take_attendance_preface.php';">
                <div class="action-icon"><img src="../../resources/images/take.svg" alt="ATTENDANCE"></div>
                <div class="action-label">Take Attendance</div>
            </div>
            <div class="action-box" onclick="window.location.href = 'http://localhost:8000/frontend/Teacher/view_attendance_preface.php';">
                <div class="action-icon"><img src="../../resources/images/view.svg" alt="VIEW"
                        height=60*60></div>
                <div class="action-label">View Attendance</div>
            </div>
            <div class="action-box" onclick="window.location.href = 'http://localhost:8000/frontend/Teacher/my_classes.php';">
                <div class="action-icon"><img src="../../resources/images/class.svg" alt="Class"
                        height=60*60></div>
                <div class="action-label">My Classes</div>
            </div>
            <!--<div class="action-box" onclick="window.location.href = 'http://localhost:8000/frontend/Teacher/add_class.php';">
                <div class="action-icon"><img src="../../resources/images/add.svg" alt=""></div>
                <div class="action-label">Add Class</div>
                </div>
                -->
            <div class="analytics">
                <div>
                <h3>Top Ranked Students</h3>
                    <div class="table-wrapper">
                <?php include 'include/student_rank.php'; ?>
                </div>
            </div>

                <div>
                    <h3>Top Ranked Classes</h3>
                <div class="table-wrapper">
                <?php include 'include/class_rank.php'; ?>
                </div>
                </div>
            </div>
        </div>
        </div>
        </div>
    </body>
</html>
