<?php
require_once 'Teacher.php';
require_once "../../backend/auth_check.php";
require "../../backend/functions.php";

if (isset($_SESSION['teacher'])) {
    $teacher = $_SESSION['teacher'];

    if (!($teacher instanceof Teacher)) { // Always check the type
        echo "Error: Retrieved data is not a Teacher object.";
    }
} else {
    echo "No teacher object found in session.";
    exit();
}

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
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/view_attendance.css">
    <link rel="stylesheet" href="/frontend/calendar/style.css">
    <link rel="icon" href="/resources/images/favicon.svg">
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="/frontend/calendar/class.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="js/export-utility.js" defer></script>
    <title>View Attendance</title>
</head>
    <body>
        <?php include "include/topbar.php"?>
    <div class="wrapper">
        <?php  include "include/sidebar.php" ?>
<div class="container">
        <h2>View Attendance > <?php echo $subject; ?></h2>
        <hr>
        <div class="filters">
            <div class="date">
                <label for="Date">Date</label>
                <input type="date" id="date" name="day" required value="<?php echo date('Y-m-d'); ?>" disabled>
            </div>
        </div>


        <div>
            <h2>Subject: <?php echo $subject; ?></h2>
        </div>

        <div>
            <h3 id="ccode">Course Code: <?php echo $ccode; ?></h3>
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
    <h3 class="attendance-choice" id ="attendance-choice">Total Net Attendance</h3>
    <select class="attendance-options" id="attendance-options">
        <option>Total</option>
        <option>Monthly</option>
        <option>Daily</option>
    </select>

    <?php include 'include/total_attendance.php';?>
    <?php include 'include/daily_attendance.php';?>
        <div class="action-buttons">
            <button id="exportBtn">Export</button>
        </div>
    </div>
</div>
    <main>
    </main>
        <?php /*include "include/footer.php"*/ ?>
    </body>
</html>
    
