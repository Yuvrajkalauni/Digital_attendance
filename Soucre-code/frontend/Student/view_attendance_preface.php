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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" href="../../resources/images/favicon.svg">
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <title>View Attendance</title>
</head>
    <body>
        <?php include "include/topbar.php"?>
    <div class="wrapper">
        <?php  include "include/sidebar.php" ?>
<div class="container">
        <h2>View Attendance > Current Semester</h2>
        <div class="subjects">
            <!-- get classes for student -->

                <?php
                    foreach ($student->classes as $classes){
                        $class = getRow('Classes', 'id', $classes );
            ?>
            <a class="subject-box" href="view_attendance.php?class=<?php
                      echo $class[0]; ?>">

                <h3 class="subject"><?php echo $class[1] ?></h3>
                <h4>Teacher: <?php echo $class[6] ?><br>
                    Total Classes:<br>
                    Attendance%: <br>
                    </h4>
            </a>
            <?php } ?>
            </div>
    </div>
</div>
    <main>
    </main>
        <?php /*include "include/footer.php"*/ ?>
    </body>
</html>
    
