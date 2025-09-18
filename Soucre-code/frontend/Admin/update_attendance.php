<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php";

if (isset($_GET['class'])){
    $class = $_GET['class'];
}

$subject = getAttribute('Classes', 'subject', 'id', $class);
$ccode = getAttribute('Classes', 'course_code', 'id', $class);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <link rel="stylesheet" href="/frontend/Teacher/css/styles.css">
    <link rel="stylesheet" href="/frontend/Teacher/css/view_attendance.css">
    <link rel="stylesheet" href="/frontend/calendar/style.css">
    <link rel="icon" href="/resources/images/favicon.svg">
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="/frontend/calendar/update_attendance.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <title>Update Attendance</title>
</head>
    <body>
        <?php include "include/topbar.php"?>
    <div class="wrapper">
<div class="container">
        <h2>Update Attendance > <?php echo $subject; ?></h2>
        <hr>
        <div class="filters">
            <div class="date">
                <label for="Date">Date</label>
                <input type="date" id="date" name="day" required value="<?php echo date('Y-m-d'); ?>" disabled>
            </div>
        </div>


        <div style="display: flex; justify-content: space-between;">
            <span>Subject: <?php echo $subject; ?></span>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <span id="ccode">Course Code: <?php echo $ccode; ?></span>
        </div>
    <div class="calendar_details">

        <div class="calndr"><?php include '../calendar/index.html'; ?></div>
        <div class="class_details">
            <span><label for="S-date">Start Date:</label>
                <input id="s-date" type="date" required>
            </span>
            <span><label for="E-date">End Date:</label>
                <input id="e-date" type="date" required>
            </span>
           <div>
               <span><b>Total Estimated Classes :</b></span>
           </div>
            <div>
               <span><b>Total Taken Classes :</b></span>
            </div>
            <div>
               <span><b>Estimated Remaining Classes :</b></span>
           </div>
        </div>
    </div>
    <h3 class="attendance-table-header" id ="attendance-table-header"></h3>
    <table class="daily-attendance-table" id="daily-attendance-table">
            <thead>
                <tr>
                    <th>Class Roll Number</th>
                    <th>Name</th>
                    <th>Exam Roll Number</th>
                    <th>Attendance</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        <div class="action-buttons">
            <button id="updateBtn">Update</button>
        </div>
    </div>
</div>
    </body>
</html>