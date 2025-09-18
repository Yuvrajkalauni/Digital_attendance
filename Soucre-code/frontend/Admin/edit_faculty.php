<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Faculty</title>
  <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <link href="css/addNew.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 class="edit-header">Edit Faculty</h1>
  <div class="searchBar">
    <input type="text" placeholder="search by Name" name="searchText">
    </div>
    <form class="edit-form" action="dashboard.php" method="post">
  <table>
    <thead>
      <tr>
        <th>SN</th>
        <th>Faculty</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
          $count = 0;
          $faculties = getFaculty();
          foreach ($faculties as $faculty){
            ++$count;?>
            <tr id="<?php echo $count ; ?>">
                <td><?php echo $count ; ?></td>
                <td><input type="text" id ="<?php echo $count * 10 ; ?>" name="fname[]" value="<?php echo $faculty ; ?>" ></td>
                <td><a class="btn" onclick="deleteFaculty('<?php echo $count ; ?>');" ><i class="fa-solid fa-trash"></i> Delete</a></td>
            </tr>
          <?php } ?>
     </tbody>
  </table>

  <div class="button-container">
    <button type="submit" name="cancel">Cancel</button>
    <button type="submit" name="edit_faculty">Save</button>
  </div>
  </form>
</div>
<script>
        function deleteFaculty(id) {
          const facultyRow = document.getElementById(id);
          facultyRow.style.display = 'none';
          ID = id + '0';
          const faculty = document.getElementById(ID);
          faculty.value = "delete";
          //faculty.name = 'delete[]';/*------this doesn't changes the name of 'fname' */
        }
</script>
</div>
</body>
</html>
