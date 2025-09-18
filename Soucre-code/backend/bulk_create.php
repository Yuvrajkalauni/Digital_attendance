<?php
//require_once "../vendor/autoload.php";
require_once "/home/slackup/Documents/Eigth Semester/Project/Attendance_System/CollegeAttendanceSystem/vendor/autoload.php";
require_once "functions.php"; // Assuming this file contains your database connection logic

use OpenSpout\Reader\XLSX\Reader;

if (isset($_POST["create_bulk_teacher"])) {

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file type is valid xlsx
    if ($fileType != "xlsx") {
        echo "Sorry, only XLSX files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Create the uploads directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file " . trim(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded.<br>";

            try {
                $reader = new Reader();
                $reader->open($target_file);

                $successCount = 0;
                $errorCount = 0;

                foreach ($reader->getSheetIterator() as $sheet) {
                    foreach ($sheet->getRowIterator() as $index => $row) {
                        // Skip the header row (index 1)
                        if ($index === 1) {
                            continue;
                        }

                        $rowData = $row->toArray();

                        // First Name, Last Name, e-mail, password
                        $firstName = $rowData[0] ?? null;
                        $lastName = $rowData[1] ?? null;
                        $email = $rowData[2] ?? null;
                        $password = $rowData[3] ?? null;

                        // Basic validation
                        if (empty($email) || empty($firstName) || empty($lastName) || empty($password)) {
                            $errorCount++;
                            echo "Skipping row $index due to missing data.<br>";
                            continue;
                        }

                        /* Sanitize data before inserting into the database
                        $firstName = trim($firstName);
                        $lastName = trim($lastName);
                        $email = trim($email);
                        $password = trim($password);
                        */

                        // create teacher
                        createTeacher($firstName, $lastName, $email, $password);
                        ++$successCount;
                    }
                }

                $reader->close();
                unlink($target_file); // Delete the temporary file

                echo "<br><b>Import Summary:</b><br>";
                echo "Successfully imported $successCount teachers.<br>";
                echo "Failed to import $errorCount rows.<br>";

            } catch (Exception $e) {
                echo "Error processing file: " . $e->getMessage();
            }

        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

if (isset($_POST["create_bulk_subject"])) {

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file type is valid xlsx
    if ($fileType != "xlsx") {
        echo "Sorry, only XLSX files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Create the uploads directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file " . trim(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded.<br>";

            try {
                $reader = new Reader();
                $reader->open($target_file);

                $successCount = 0;
                $errorCount = 0;

                foreach ($reader->getSheetIterator() as $sheet) {
                    foreach ($sheet->getRowIterator() as $index => $row) {
                        // Skip the header row (index 1)
                        if ($index === 1) {
                            continue;
                        }

                        $rowData = $row->toArray();

                        // Faculty, programme, Semester, New Subject, Course Code, Course Credit
                        $programme = $rowData[0] ?? null;
                        $semester = $rowData[1] ?? null;
                        $new_subject = $rowData[2] ?? null;
                        $course_code = $rowData[3] ?? null;
                        $course_credit = $rowData[4] ?? null;

                        // Basic validation
                        if (empty($programme) || empty($semester)
                            || empty($new_subject) || empty($course_code) || empty($course_credit)) {
                            $errorCount++;
                            echo "Skipping row $index due to missing data.<br>";
                            continue;
                        }

                        $programme = trim($programme);
                        $semester = trim($semester);
                        $new_subject = trim($new_subject);
                        $course_code = trim($course_code);
                        $course_credit = trim($course_credit);

                        // create teacher
                        createSubject($programme, $semester, $new_subject, $course_code, $course_credit);
                        ++$successCount;
                    }
                }

                $reader->close();
                unlink($target_file); // Delete the temporary file

                echo "<br><b>Import Summary:</b><br>";
                echo "Successfully imported $successCount subjects.<br>";
                echo "Failed to import $errorCount rows.<br>";

            } catch (Exception $e) {
                echo "Error processing file: " . $e->getMessage();
            }

        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

if (isset($_POST["create_bulk_student"])) {

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file type is valid xlsx
    if ($fileType != "xlsx") {
        echo "Sorry, only XLSX files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Create the uploads directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file " . trim(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded.<br>";

            try {
                $reader = new Reader();
                $reader->open($target_file);

                $successCount = 0;
                $errorCount = 0;

                foreach ($reader->getSheetIterator() as $sheet) {
                    foreach ($sheet->getRowIterator() as $index => $row) {
                        // Skip the header row (index 1)
                        if ($index === 1) {
                            continue;
                        }

                        $rowData = $row->toArray();

                        // FirstName, LastName, RollNumber, Email, Password, Faculty, programme, Semester
                        $firstName = $rowData[0] ?? null;
                        $lastName = $rowData[1] ?? null;
                        $rollNumber = $rowData[2] ?? null;
                        $email = $rowData[3] ?? null;
                        $password = $rowData[4] ?? null;
                        $programme = $rowData[5] ?? null;
                        $semester = $rowData[6] ?? null;

                        // Basic validation
                        if (empty($programme) || empty($semester)
                            || empty($firstName) || empty($lastName) || empty($rollNumber)
                            || empty($email) || empty($password)) {
                            $errorCount++;
                            echo "Skipping row $index due to missing data.<br>";
                            continue;
                        }

                        $programme = trim($programme);
                        $semester = trim($semester);
                        $firstName = trim($firstName);
                        $lastName = trim($lastName);
                        $rollNumber = trim($rollNumber);
                        $password = trim($password);
                        $email = trim($email);

                        // create teacher
                        createStudent($firstName, $lastName, $rollNumber, $email, $password, $programme, $semester);
                        ++$successCount;
                    }
                }

                $reader->close();
                unlink($target_file); // Delete the temporary file

                echo "<br><b>Import Summary:</b><br>";
                echo "Successfully imported $successCount students.<br>";
                echo "Failed to import $errorCount rows.<br>";

            } catch (Exception $e) {
                echo "Error processing file: " . $e->getMessage();
            }

        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

if (isset($_POST["create_bulk_class"])) {

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file type is valid xlsx
    if ($fileType != "xlsx") {
        echo "Sorry, only XLSX files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Create the uploads directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file " . trim(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded.<br>";

            try {
                $reader = new Reader();
                $reader->open($target_file);

                $successCount = 0;
                $errorCount = 0;

                foreach ($reader->getSheetIterator() as $sheet) {
                    foreach ($sheet->getRowIterator() as $index => $row) {
                        // Skip the header row (index 1)
                        if ($index === 1) {
                            continue;
                        }

                        $rowData = $row->toArray();

                        // Faculty, programme, Semester, SubjectName, TeacherName
                        $faculty = $rowData[0] ?? null;
                        $programme = $rowData[1] ?? null;
                        $semester = $rowData[2] ?? null;
                        $subjectName = $rowData[3] ?? null;
                        $teacherName = $rowData[4] ?? null;

                        // Basic validation
                        if (empty($faculty) || empty($programme) || empty($semester)
                            || empty($subjectName) || empty($teacherName)) {
                            $errorCount++;
                            echo "Skipping row $index due to missing data.<br>";
                            continue;
                        }

                        /* Sanitize data before inserting into the database
                        $programme = trim($programme);
                        $programme = trim($programme);
                        $semester = trim($semester);
                        $firstName = trim($firstName);
                        $lastName = trim($lastName);
                        $rollNumber = trim($rollNumber);
                        $password = trim($password);
                        $email = trim($email);
                        */

                        // create teacher
                        createClass($faculty, $programme, $semester, $subjectName, $teacherName);
                        ++$successCount;
                    }
                }

                $reader->close();
                unlink($target_file); // Delete the temporary file

                echo "<br><b>Import Summary:</b><br>";
                echo "Successfully imported $successCount classes.<br>";
                echo "Failed to import $errorCount rows.<br>";

            } catch (Exception $e) {
                echo "Error processing file: " . $e->getMessage();
            }

        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

if (isset($_POST["create_bulk_faculty"])) {

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file type is valid xlsx
    if ($fileType != "xlsx") {
        echo "Sorry, only XLSX files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Create the uploads directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file " . trim(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded.<br>";

            try {
                $reader = new Reader();
                $reader->open($target_file);

                $successCount = 0;
                $errorCount = 0;

                foreach ($reader->getSheetIterator() as $sheet) {
                    foreach ($sheet->getRowIterator() as $index => $row) {
                        // Skip the header row (index 1)
                        if ($index === 1) {
                            continue;
                        }

                        $rowData = $row->toArray();

                        // Faculty
                        $faculty = $rowData[0] ?? null;

                        // Basic validation
                        if (empty($faculty)){
                            $errorCount++;
                            echo "Skipping row $index due to missing data.<br>";
                            continue;
                        }

                        /* Sanitize data before inserting into the database
                        $programme = trim($programme);
                        $programme = trim($programme);
                        $semester = trim($semester);
                        $firstName = trim($firstName);
                        $lastName = trim($lastName);
                        $rollNumber = trim($rollNumber);
                        $password = trim($password);
                        $email = trim($email);
                        */

                        // create teacher
                        createFaculty($faculty);
                        ++$successCount;
                    }
                }

                $reader->close();
                unlink($target_file); // Delete the temporary file

                echo "<br><b>Import Summary:</b><br>";
                echo "Successfully imported $successCount faculties.<br>";
                echo "Failed to import $errorCount rows.<br>";

            } catch (Exception $e) {
                echo "Error processing file: " . $e->getMessage();
            }

        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

if (isset($_POST["create_bulk_programme"])) {

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file type is valid xlsx
    if ($fileType != "xlsx") {
        echo "Sorry, only XLSX files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Create the uploads directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file " . trim(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded.<br>";

            try {
                $reader = new Reader();
                $reader->open($target_file);

                $successCount = 0;
                $errorCount = 0;

                foreach ($reader->getSheetIterator() as $sheet) {
                    foreach ($sheet->getRowIterator() as $index => $row) {
                        // Skip the header row (index 1)
                        if ($index === 1) {
                            continue;
                        }

                        $rowData = $row->toArray();

                        // Faculty, programme
                        $faculty = $rowData[0] ?? null;
                        $programme = $rowData[1] ?? null;

                        // Basic validation
                        if (empty($faculty) || empty($programme)){
                            $errorCount++;
                            echo "Skipping row $index due to missing data.<br>";
                            continue;
                        }

                        /* Sanitize data before inserting into the database
                        $programme = trim($programme);
                        $programme = trim($programme);
                        $semester = trim($semester);
                        $firstName = trim($firstName);
                        $lastName = trim($lastName);
                        $rollNumber = trim($rollNumber);
                        $password = trim($password);
                        $email = trim($email);
                        */

                        // create teacher
                        createProgramme($faculty, $programme);
                        ++$successCount;
                    }
                }

                $reader->close();
                unlink($target_file); // Delete the temporary file

                echo "<br><b>Import Summary:</b><br>";
                echo "Successfully imported $successCount programmes.<br>";
                echo "Failed to import $errorCount rows.<br>";

            } catch (Exception $e) {
                echo "Error processing file: " . $e->getMessage();
            }

        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}