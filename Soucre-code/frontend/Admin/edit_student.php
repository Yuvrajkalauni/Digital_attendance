<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>
  <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <link href="css/addNew.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 class="edit-header">Edit Student</h1>
        <div class="searchBar">
    <input type="text" placeholder="search by Name" name="searchText">
    </div>
    <form class="edit-form" action="dashboard.php" method="post">
  <table>
    <thead>
      <tr>
        <th>SN</th>
        <th>Roll Number</th>
        <th>First name</th>
        <th>Last name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Semester</th>
        <th>Programme</th>
        <th>Faculty</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
       <?php
          $count = 0;
          $students = getContentsOf("Student");
          $i = count($students);// count for iteration

          for ($j = 0; $j < $i; ++$j){
            ++$count;?>
            <tr id="<?php echo $count ; ?>">
                <td><?php echo $count ; ?></td>
                <td><input type="text" id ="<?php echo $count * 10 ; ?>" name="roll[]" value="<?php echo $students[$j][0] ; ?>" ></td>
                <td><input type="text" name="fname[]" value="<?php echo $students[$j][1] ; ?>" ></td>
                <td><input type="text" name="lname[]" value="<?php echo $students[$j][2] ; ?>" ></td>
                <td><input type="text" name="email[]" value="<?php echo $students[$j][3] ; ?>" ></td>
                <td><input type="text" name="password[]" value="<?php echo $students[$j][4] ; ?>" ></td>
                <td><?php echo $students[$j][5] ; ?></td>
                <td><?php echo $students[$j][6] ; ?></td>
                <td><?php echo $students[$j][7] ; ?></td>
                <td><a class="btn" onclick="deleteStudent('<?php echo $count ; ?>');" ><i class="fa-solid fa-trash"></i> Delete</a></td>
            </tr>
          <?php } ?>
     </tbody>
  </table>
  <div class="button-container">
    <button type="submit" name="cancel">Cancel</button>
    <button type="submit" name="edit_student">Save</button>
  </div>
  </form>
</div>
  <script>
    function deleteStudent(id) {
          const studentRow = document.getElementById(id);
          studentRow.style.display = 'none';
          ID = id + '0';
          const student = document.getElementById(ID);
          student.value = "delete";
        }
  </script>
</div>
</body>
</html>