<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add New Student</title>
  <link rel="stylesheet" href="css/addNew.css" />
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="js/export-utility.js" defer></script>
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 id="task">Add New Student</h1>
      <div class="wrapper">
    <form id="create-form" action="dashboard.php" method="post">
      <label for="fname" >First Name</label>
      <input type="text" id="fname" name="fname" placeholder="First Name"  />

      <label for="lname" >Last Name</label>
      <input type="text" id="lname" name="lname" placeholder="Last Name" />

      <label for="roll" >Roll Number</label>
      <input type="text" id="roll" name="roll" placeholder="Roll Number"  />

      <label for="email" >E-mail</label>
      <input type="email" id="email" name="email" placeholder="E-mail" >

      <label for="password" name="password">Password</label>
      <input type="password" name="password" >

      <label for="programme">Programme</label>
      <select id="programme" name="pname">
        <option disabled selected>Select Programme</option>
      <?php $programmes = getProgrammes();
              foreach ($programmes as $programme) { ?>
              <option value="<?php echo $programme[0];?>"><?php echo $programme[1];?></option>
                <?php } ?>
      </select>

      <label for="semester">Semester</label>
      <select id="semester" name="semester">
        <option disabled selected>Select Semester</option>
        <option >1</option>
        <option >2</option>
        <option >3</option>
        <option >4</option>
        <option >5</option>
        <option >6</option>
        <option >7</option>
        <option >8</option>
      </select>

      <div class="buttons">
        <button type="submit" name="cancel" class="cancel">Cancel</button>
        <button type="submit" name="create_student" class="create">Create</button>
      </div>
    </form>
          <form class="bulk-form" action="dashboard.php" method="post" enctype="multipart/form-data">
              <h2>Bulk Create</h2>
              <label for="fileToUpload">Upload a .xlsx file. Download <a id="download-format" href="#">the format</a></label>

              <input type="file" name="fileToUpload" id="fileToUpload">
              <input type="submit" value="Upload & Create" name="create_bulk_student">
          </form>
      </div>
  </div>
</div>
</body>
</html>
