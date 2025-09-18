<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add New Programme</title>
  <link rel="stylesheet" href="css/addNew.css" />
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="js/export-utility.js" defer></script>
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 id="task">Add New Programme</h1>
      <div class="wrapper">
    <form id="create-form" action="dashboard.php" method="post">
      <label for="faculty">Faculty</label>
      <select id="faculty" name="fname">
        <option disabled selected>Select Faculty</option>
        <!-- accessing Faculties from Database -->
        <?php $faculties = getFaculty();
              foreach ($faculties as $faculty) { ?>
              <option><?php echo $faculty ?></option>
                <?php } ?>
      </select>
      <label for="Programme">Programme</label>
      <input type="text" name="pname" id="Program" placeholder="Programme Name"  />
      <div class="buttons">
        <button type="submit" name="cancel" class="cancel">Cancel</button>
        <button type="submit" name="create_programme" class="create">Create</button>
      </div>
    </form>
          <form class="bulk-form" action="dashboard.php" method="post" enctype="multipart/form-data">
              <h2>Bulk Create</h2>
              <label for="fileToUpload">Upload a .xlsx file. Download <a id="download-format" href="#">the format</a></label>

              <input type="file" name="fileToUpload" id="fileToUpload">
              <input type="submit" value="Upload & Create" name="create_bulk_programme">
          </form>
      </div>
  </div>
</div>
</body>
</html>
