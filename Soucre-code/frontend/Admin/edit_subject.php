<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Subjects</title>
<script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <link href="css/addNew.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 class="edit-header">Edit subjects</h1>
  <div class="searchBar">
    <input type="text" placeholder="search by Name" name="searchText">
    </div>
    <form class="edit-form" action="dashboard.php" method="post">
  <table>
    <thead>
      <tr>
        <th>SN</th>
        <th>Faculty</th>
        <th>Programme</th>
        <th>Semester</th>
        <th>Subject</th>
        <th>Course Code</th>
        <th>Course Credit</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
          $count = 0;
          $subjects = getContentsOf("Subject");
          $i = count($subjects);// count for iteration

          for ($j = 0; $j < $i; ++$j){
            ++$count;?>
            <tr id="<?php echo $count ; ?>">
                <td><?php echo $count ; ?></td>
                <td><?php echo $subjects[$j][3] ; ?></td>
                <td><?php echo $subjects[$j][2] ; ?></td>
                <td><?php echo $subjects[$j][4] ; ?></td>
                <td><input type="text" id ="<?php echo $count * 10 ; ?>" name="sname[]" value="<?php echo $subjects[$j][1] ; ?>" ></td>
                <td><input type="text" name="ccode[]" value="<?php echo $subjects[$j][5] ; ?>" ></td>
                <td><input type="text" name="ccredit[]" value="<?php echo $subjects[$j][6] ; ?>" ></td>
                <td><a class="btn" onclick="deleteSubject('<?php echo $count ; ?>');" ><i class="fa-solid fa-trash"></i> Delete</a></td>
            </tr>
          <?php } ?>
     </tbody>
  </table>

  <div class="button-container">
    <button type="submit" name="cancel">Cancel</button>
    <button type="submit" name="edit_subject">Save</button>
  </div>
  </form>
</div>
<script>
        function deleteSubject(id) {
          const subjectRow = document.getElementById(id);
          subjectRow.style.display = 'none';
          ID = id + '0';
          const subject = document.getElementById(ID);
          subject.value = "delete";
        }
</script>
</div>
</body>
</html>
