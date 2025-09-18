<?php
require_once "../../backend/auth_check.php";
require "../../backend/functions.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add New Class</title>
  <link rel="stylesheet" href="css/addNew.css" />
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
    <script src="js/export-utility.js" defer></script>
    <script src="js/add_class.js" defer></script>
</head>
<body>
<?php include "include/topbar.php";?>
<div class="kontainer">
  <div class="container">
    <h1 id="task">Add New Class</h1>
      <div class="wrapper">
    <form id="create-form" action="dashboard.php" method="post">

      <label for="programme">Programme</label>
<select id="programme">
        <option disabled selected>Select Programme</option>
                <?php $programmes = getProgrammes();
                foreach ($programmes as $programme) {
                  ?>
              <option value="<?php echo $programme[0];?>"><?php echo $programme[1]; ?></option>
                <?php } ?>
           </select>

      <label for="semester">Semester</label>
      <select id="semester" disabled>
          <option disabled selected>Select Semester</option>
      </select>

      <label for="subject">Subject Name</label>
      <select id="subject" name="sname" disabled>
          <option disabled selected>Select Subject</option>
          </select>


      <label for="teacher">Teacher Name</label>
      <select id="teacher" name="tname">
        <option disabled selected>Select Teacher</option>
      <?php $teachers = getTeachers();
              foreach ($teachers as $teacher) { ?>
              <option value="<?php echo $teacher[0];?>"><?php echo $teacher[1] . ' ' . $teacher[2];?></option>
                <?php } ?>
           </select>
      <div class="buttons">
        <button type="submit" name="cancel" class="cancel">Cancel</button>
        <button type="submit" name="create_class" class="create">Create</button>
      </div>
    </form>
          <form class="bulk-form" action="dashboard.php" method="post" enctype="multipart/form-data">
              <h2>Bulk Create</h2>
              <label for="fileToUpload">Upload a .xlsx file. Download <a id="download-format" href="#">the format</a></label>

              <input type="file" name="fileToUpload" id="fileToUpload">
              <input type="submit" value="Upload & Create" name="create_bulk_class">
          </form>
      </div>
  </div>
</div>
</body>
</html>
