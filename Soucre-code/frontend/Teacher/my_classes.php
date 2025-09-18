<?php
require 'Teacher.php';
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" href="resources/images/favicon.svg">
    <title>Attendance System</title>
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="js/filters.js"></script>
</head>
    <body>
        <?php include "include/topbar.php"?>
        <div class="wrapper">
        <?php  include "include/sidebar.php" ?>
    <main>
    </main>
    <div class="container">
        <?php /*include "include/footer.php"*/ ?>
    <div class="header">
      <h1>My Classes</h1>
    </div>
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
        </div>
        <div class="subjects">
            <!-- get classes for teacher -->

                <?php
                    $classes = getClassesOf("$teacher->tID");

          foreach( $classes as $class )
          {
              $id = $class[3] . $class[4] . $class[5];
            ?>
            <a class="subject-box" id="<?php echo $id;?>" href="my_class.php?class=<?php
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
