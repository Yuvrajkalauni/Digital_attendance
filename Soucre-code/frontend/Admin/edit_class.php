<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Classes</title>
  <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <link href="css/addNew.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 class="edit-header">Edit Classes</h1>
      <div class="searchBar">
    <input type="text" placeholder="search by Name" name="searchText">
    </div>
    <form class="edit-form" action="dashboard.php" method="post">
  <table>
    <thead>
      <tr>
        <th>SN</th>
        <th>Subject</th>
        <th>Course Code</th>
        <th>Faculty</th>
        <th>Programme</th>
        <th>Semester</th>
        <th>Teacher</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
          $count = 0;
          $classes = getContentsOf("Classes");
          $i = count($classes);// count for iteration

          for ($j = 0; $j < $i; ++$j){
            ++$count;?>
            <input type="hidden" id="<?php echo $count * 10; ?>" name="delete[]" >
            <tr id="<?php echo $count ; ?>">
                <td><?php echo $count ; ?></td>
                <td><?php echo $classes[$j][1] ; ?></td>
                <td><?php echo $classes[$j][2] ; ?></td>
                <td><?php echo $classes[$j][3] ; ?></td>
                <td><?php echo $classes[$j][4] ; ?></td>
                <td><?php echo $classes[$j][5] ; ?></td>
                <td>
                <select  name="tname[]">
        <option disabled selected><?php echo $classes[$j][6] ; ?></option>
      <?php $teachers = getTeacher();
              foreach ($teachers as $teacher) { ?>
              <option><?php echo $teacher ; ?></option>
                <?php } ?>
           </select>
                </td>
                <td><a class="btn" onclick="deleteClasses('<?php echo $count ; ?>');" ><i class="fa-solid fa-trash"></i> Delete</a></td>
            </tr>
          <?php } ?>
     </tbody>
  </table>
  <div class="button-container">
    <button type="submit" name="cancel">Cancel</button>
    <button type="submit" name="edit_class">Save</button>
  </div>
  </form>
</div>
  <script>
    function deleteClasses(id) {
          const klassRow = document.getElementById(id);
          klassRow.style.display = 'none';
          ID = id + '0';
          const dlete = document.getElementById(ID);// class is a keyword !
          dlete.value = "true";
        }
  </script>
</div>
</body>
</html>
