<?php
require_once 'Teacher.php';
require_once "../../backend/auth_check.php";
require_once "../../backend/functions.php";

if (isset($_SESSION['teacher'])) {
    $teacher = $_SESSION['teacher'];

    if (!($teacher instanceof Teacher)) { // Always check the type
        echo "Error: Retrieved data is not a Teacher object.";
    }
} else {
    echo "No teacher object found in session.";
    exit();
}
if(isset($_GET['class'])){
    $class = (int)$_GET['class'];
    $teacher->setCClass($class);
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
    <link rel="icon" href="/resources/images/favicon.svg">
    <title>Take Attendance</title>
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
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
      <h1>Take Attendance </h1>
    </div>

        <form onsubmit="return confirm('Do you want to verify the attendance?\n\nThis cannot ' +
         'be undone.');" action="" method="post">
            <div class="filters">
            <div class="date">
                <label for="Date">Date</label>
                <input type="date" id="date" name="day" required value="<?php echo date('Y-m-d'); ?>" disabled>
            </div>
            </div>


        <div>
            <h2>Subject: <?php
                                echo getAttribute('Classes', 'subject', 'id', $class);?>
            </h2>
        </div>

        <div>
            <h3>Course Code: <?php
                                echo getAttribute('Classes', 'course_code', 'id', $class);?>
            </h3>
        </div>
            <br>
            <div style="display: flex; justify-content: space-between;">
            <span>Faculty: <?php
                echo getAttribute('Classes', 'programme', 'id', $class);?>
            </span>
            </div>
            <div style="display: flex; justify-content: space-between;">
            <span>Programme: <?php
                echo getAttribute('Classes', 'programme', 'id', $class);?>
            </span>
            </div>
            <div style="display: flex; justify-content: space-between;">
            <span>Semester: <?php
                echo getAttribute('Classes', 'semester', 'id', $class);?>
            </span>
            </div>
            <input type="hidden" name="subjectID" value="<?php echo $teacher->currentClass; ?>" >
        <table>
            <thead>
            <tr>
                <!--<th>Class Roll Number</th>-->
                <th>Student Name</th>
                <th>Roll Number</th>
                <th>Attendance</th>
                <th>Action</th>
            <tr>
            </thead>
            <tbody>
            <?php
                $students = getContentsOf($teacher->currentClass);
                foreach ( $students as $student){
            ?>
            <tr>
                <td><?php
                        $name = $student[1] . ' ' . $student[2];
                        echo $name;
                        ?>
                </td>
                <td><?php echo $student[0]; ?></td>
                <input type="hidden" name="roll[]" value="<?php echo $student[0]; ?>" >
                <td id="<?php echo $student[0] . '0'; ?>">Present</td>
                <input type="hidden" id="<?php echo $student[0] . '00'; ?>" name="attendance[]" value="1" >
                <td ><a style="font-weight: bold; color: darkred;"  id="<?php echo $student[0]; ?>" onclick="action(<?php echo $student[0]; ?>)">Reject</a></td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
            <div class="action-buttons">
            <!--<button id='save' type='button'>Save</button>
            <button id='edit' class='action' type='button'>Edit</button>-->
                <?php
                if(attendance_taken($class)){?>
                    <button id='verify' name="take_attendance" class="action" disabled>Verify</button>
                <h6>Attendance Taken for Today</h6>
                <?php }
                else {?>
                <button id='verify' name="take_attendance" class="action">Verify</button>
                <?php } ?>
        </div>
        </form>
</body>
<script>
/*
    const verifyBtn = document.getElementById('verify');
    const editBtn = document.getElementById('edit');
    const saveBtn = document.getElementById('save');


    saveBtn.addEventListener('click', ()=> {
        
    })
 */
    function action(id){
        const action = document.getElementById(id);
        const attendance = document.getElementById(id + '0');
        const Attendance = document.getElementById(id + '00');

        if (action.textContent.trim() === 'Reject'){
            action.textContent = 'Approve';
            attendance.textContent = 'Absent';
            Attendance.value = '0';
        }
        else{
            action.textContent = 'Reject';
            attendance.textContent = 'Present';
            Attendance.value = '1';
        }

    }

</script>
</html>
