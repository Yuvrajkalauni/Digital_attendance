<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <link href="css/addNew.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
  <meta charset="UTF-8">
  <title>Edit Programmes</title>
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 class="edit-header">Edit Programmes</h1>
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
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
          $count = 0;
          $programmes = getContentsOf("programme");
          $i = count($programmes);// count for iteration

          for ($j = 0; $j < $i; ++$j){
            ++$count;?>
            <tr id="<?php echo $count ; ?>">
                <td><?php echo $count ; ?></td>
                <td><?php echo $programmes[$j][2] ; ?></td>
                <td><input type="text" id ="<?php echo $count * 10 ; ?>" name="pname[]" value="<?php echo $programmes[$j][1] ; ?>" ></td>
                <td><a class="btn" onclick="deleteProgramme('<?php echo $count ; ?>');" ><i class="fa-solid fa-trash"></i> Delete</a></td>
            </tr>
          <?php } ?>
     </tbody>
  </table>
  <div class="button-container">
    <button type="submit" name="cancel">Cancel</button>
    <button type="submit" name="edit_programme">Save</button>
  </div>
  </form>
</div>
<script>
        function deleteProgramme(id) {
          const programmeRow = document.getElementById(id);
          programmeRow.style.display = 'none';
          ID = id + '0';
          const programme = document.getElementById(ID);
          programme.value = "delete";
        }
</script>
</div>
</body>
</html>
