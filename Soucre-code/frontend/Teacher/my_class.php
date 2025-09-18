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
if(isset($_GET['class'])){
    $class = (int)$_GET['class'];
    $teacher->setCClass($class);
}
$semester = getAttribute('Classes', 'semester', 'id', $class);
$programme = getAttribute('Classes', 'programme', 'id', $class);
$faculty = getAttribute('Classes', 'programme', 'id', $class);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/my_class_modal.css">
    <link rel="icon" href="resources/images/favicon.svg">
    <title>Attendance System</title>
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="js/my_class_modal.js" ></script>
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
      <h1><?php
                                echo getAttribute('Classes', 'subject', 'id', $class);?></h1>
    </div>
    <div class="filters">
        <h3><a href="take_attendance.php?class=<?php echo $class;?>">Take Attendance</a></h3>
        <h3><a href="view_attendance.php?class=<?php echo $class;?>">View Attendance</a></h3>
            <div class="date">
                <label for="Date">Date</label>
                <input type="date" id="date" required value="<?php echo date('Y-m-d'); ?>" disabled>
            </div>

        </div>


        <div style="display: flex; justify-content: space-between;">
            <span>Course Code: <?php
                                echo getAttribute('Classes', 'course_code', 'id', $class);?>
            </span>
        </div>
            <br>
            <div style="display: flex; justify-content: space-between;">
            <span>Faculty: <?php echo $faculty;?>
            </span>
            </div>
            <div style="display: flex; justify-content: space-between;">
            <span>Programme: <?php echo $programme;?>
            </span>
            </div>
            <div style="display: flex; justify-content: space-between;">
            <span>Semester: <?php echo $semester;?>
            </span>
            </div>
            <div class="actions">
                <button id="addBtn" type="button" >Add Student</button>
                <button id="removeBtn" type="button" >Remove Student</button>
                <button class="Btn" id="saveBtn" type="submit" name="edit_myClass">Save</button>
            </div>
            <input type="hidden" name="class" value="<?php echo $teacher->currentClass; ?>" >
        <?php include 'include/my_class_modal.php';?>
        <table>
            <thead>
            <tr >
                <!--<th>Class Roll Number</th>-->
                <th>Class Roll Number</th>
                <th>Student Name</th>
                <th>Exam Roll Number</th>
                <th class="action_column">Action</th>
            <tr>
            </thead>
            <tbody>
            <?php
                $students = getContentsOf($teacher->currentClass);
                $count = 0;
                foreach ( $students as $student){
                    ++$count;
            ?>
            <tr id="<?php echo $count; ?>">
                <td><?php echo $count;?></td>
                <td><?php
                        $name = $student[1] . ' ' . $student[2];
                        echo $name;
                        ?>
                </td>
                <input type="hidden" name="roll[]" value="<?php echo $student[0]; ?>" >
                <input id = "<?php echo $count * 10 ; ?>" type="hidden" name="delete[]" value="false" >
                <td><?php echo $student[0]; ?></td>
                <td class="action_column"><a class="btn" onclick="deleteStudent('<?php echo $count ; ?>');" ><i class="fa-solid fa-trash"></i> Delete</a></td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
        </div>
</body>
<script>
    function editClass(){
        const myItems = document.querySelectorAll('.action_column');
        myItems.forEach(item => {
            item.style.display = 'block';
        });
        const myButtons = document.querySelectorAll('.Btn');
        myButtons.forEach(item => {
            item.style.display = 'block';
        });
        const editBtn = document.getElementById('editBtn');
        editBtn.style.display = 'none';
    }

    function deleteStudent(id) {
        const klassRow = document.getElementById(id);
        klassRow.style.display = 'none';
        ID = id + '0';
        const dlete = document.getElementById(ID);// class is a keyword !
        dlete.value = "true";
    }
</script>
</html>
