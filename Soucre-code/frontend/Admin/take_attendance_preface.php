<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="stylesheet" href="/frontend/Teacher/css/styles.css">
    <link rel="icon" href="/resources/images/favicon.svg">
    <title>Take Attendance</title>
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="js/filters.js"></script>
</head>
    <body>
        <?php include "include/topbar.php"?>
        <div class="wrapper">
    <div class="container">
      <h1>Take Attendance</h1>
        <div class="filters">
            <select id="faculty">
                <option selected disabled>faculty</option>
                <option>All</option>
                <?php
                $faculties = getFaculty();
                foreach ($faculties as $faculty) {
                    ?>
                    <option><?php echo $faculty;?></option>
                <?php } ?>
            </select>
            <select id="programme">
                <option selected disabled>programme</option>
                <option>All</option>
                <?php
                $programmes = getProgramme();
                foreach ($programmes as $programme) {
                    ?>
                    <option><?php echo $programme;?></option>
                <?php } ?>
            </select>
            <select id="semester">
                <option selected disabled>semester</option>
                <option>All</option>
                <?php
                $count = 0;
                while ($count < 8){
                    ++$count;
                    ?>
                    <option><?php echo $count;?></option>
                <?php } ?>
            </select>
            <select id="teacher">
                <option selected disabled>lecturer</option>
                <option>All</option>
                <?php
                $teachers = getTeacher();
                foreach ($teachers as $teacher) {
                    ?>
                    <option><?php echo $teacher;?></option>
                <?php } ?>
            </select>
        </div>
        <div class="subjects">
            <!-- get classes for teacher -->

                <?php
                    $classes = getClasses();

          foreach( $classes as $class ){
              $id = $class[3] . $class[4] . $class[5] . $class[6];
            ?>
            <a class="subject-box" id="<?php echo $id;?>" href="take_attendance.php?class=<?php
                      echo $class[0]; ?>">

                <h3 class="subject"><?php echo $class[1] ?></h3>
                <h4>Semester: <?php echo $class[5] ?><br>
                    Programme: <?php echo $class[4] ?><br>
                    Faculty: <?php echo $class[3] ?><br>
                    </h4>
            </a>
            <?php } ?>
            </div>
    </div>
</body>
</html>
