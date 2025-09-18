<?php
require_once 'Student.php';
require_once "../../backend/auth_check.php";
require "../../backend/functions.php";

if (isset($_SESSION['student'])) {
    $student = $_SESSION['student'];

    if (!($student instanceof Student)) { // Always check the type
        echo "Error: Retrieved data is not a Student object.";
    }
} else {
    echo "No student object found in session.";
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
    <link rel="stylesheet" href="/frontend/Teacher/css/styles.css">
    <link rel="stylesheet" href="/frontend/calendar/style.css">
    <link rel="icon" href="resources/images/favicon.svg">
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="/frontend/calendar/student.js" defer></script>
    <title>View Attendance</title>
</head>
    <body>
        <?php include "include/topbar.php"?>
    <div class="wrapper">
        <?php  include "include/sidebar.php" ?>
<div class="container">
        <h2>View Attendance - Current Semester > <?php echo $subject; ?></h2>
        <hr>
        <div class="filters">
            <div class="date">
                <label for="Date">Date</label>
                <input type="date" id="date" name="day" required value="<?php echo date('Y-m-d'); ?>" >
            </div>
        </div>


        <div style="display: flex; justify-content: space-between;">
            <span>Subject: <?php echo $subject; ?></span>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <span>Course Code: <?php echo $ccode; ?></span>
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

        <table>
            <thead>
                <tr>
                    <th rowspan="2">Class Roll Number</th>
                    <th rowspan="2">Name</th>
                    <th rowspan="2">Exam Roll Number</th>
                    <th rowspan="2">Total Classes</th>
                    <th rowspan="2">Total Attendance</th>
                    <th rowspan="2">Total Absent Days</th>
                    <th rowspan="2">Total Leave Days</th>
                    <th rowspan="2">Attendance %</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        <div class="action-buttons">
            <button>Edit</button>
            <button>Export</button>
            <button>Print</button>
        </div>
    </div>
</div>
    <main>
    </main>
        <?php /*include "include/footer.php"*/ ?>
    </body>
</html>
    
