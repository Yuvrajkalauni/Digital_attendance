<?php
    require_once "functions.php";

    function setStudent($id) : Student
    {
        $student = new Student($id);
        $fname = getAttribute('Student', 'fname', 'roll_number', $id);
        $lname = getAttribute('Student', 'lname', 'roll_number',$id);
        $email = getAttribute('aUsers', 'email', 'id',$id);
        $faculty = getAttribute('Student', 'programme', 'roll_number',$id);
        $programme = getAttribute('Student', 'programme', 'roll_number',$id);
        $semester = getAttribute('Student', 'semester', 'roll_number',$id);
        $classes[] = getKlassesOf($id, 0);

        $student->setFname($fname);
        $student->setLname($lname);
        $student->setEmail($email);
        $student->setFaculty($faculty);
        $student->setSemster($semester);
        $student->setProgramme($programme);

        foreach ($classes as $class){
            $student->setClass($class);
        }

        return $student;
    }

function setTeacher($id) : Teacher
{
    $teacher = new Teacher($id);
    $fname = getAttribute('Teacher', 'fname', 'id', $id);
    $lname = getAttribute('Teacher', 'lname', 'id',$id);
    if(getKlassesOf($fname . ' ' . $lname, 1) != null){
        $classes[] = getKlassesOf($fname . ' ' . $lname, 1) ;

        foreach ($classes as $class){
            $teacher->setClass($class);
        }
    }

    $teacher->setFname($fname);
    $teacher->setLname($lname);
    //$teacher->setEmail($email);



    return $teacher;
}