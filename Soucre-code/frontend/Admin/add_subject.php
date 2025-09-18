<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add New Subject</title>
  <link rel="stylesheet" href="css/addNew.css" />
  <link rel="stylesheet" href="css/styles.css">
  <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
  <script src="js/export-utility.js" defer></script>
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 id="task">Add New Subject</h1>
      <div class="wrapper">
    <form id="create-form" action="dashboard.php" method="post">

      <label for="programme">Programme</label>
      <select id="programme" name="pname">
        <option disabled selected>Select Programme</option>
      <?php $programmes = getProgramme();
              foreach ($programmes as $programme) { ?>
              <option ><?php echo $programme ; ?></option>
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

      <label for="subject name">Subject Name</label>
      <input type="text" id="subject" name="sname" placeholder="Subject Name"  />

      <label for="Course">Course Code</label>
      <input type="Course" id="Course" name="ccode" placeholder="Course Code" />

      <label for="Course">Course Credit</label>
      <input type="text" id="Course" name="ccredit" placeholder="Course Credit"  />


      <div class="buttons">
        <button type="submit" name="cancel" class="cancel">Cancel</button>
        <button type="submit" name="create_subject" class="create">Create</button>
      </div>
    </form>
      <form class="bulk-form" action="dashboard.php" method="post" enctype="multipart/form-data">
          <h2>Bulk Create</h2>
          <label for="fileToUpload">Upload a .xlsx file. Download <a id="download-format" href="#">the format</a></label>

          <input type="file" name="fileToUpload" id="fileToUpload">
          <input type="submit" value="Upload & Create" name="create_bulk_subject">
      </form>
      </div>
  </div>
</div>
</body>
</html>
