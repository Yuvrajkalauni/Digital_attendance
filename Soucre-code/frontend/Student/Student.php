<?php

class Student
{
    // property declaration
    public int $roll_number;
    //public int $currentClass;
    public string $fname;
    public string $lname;
    public string $email;
    public int $semester;
    public string $programme;
    public string $faculty;

    // array for storing classes id
    public array $classes = [];

    public function __construct($id)
    {
        $this->roll_number = $id;
    }

    public function setClass($class_id) : void{
        $this->classes = $class_id;
    }
    public function setFname($fname) : void{
        $this->fname = $fname;
    }
    public function setLname($lname) : void{
        $this->lname = $lname;
    }
    public function setEmail($email) : void{
        $this->email = $email;
    }
    public function setSemster($semester) : void{
        $this->semester = $semester;
    }
    public function setFaculty($faculty) : void{
        $this->faculty = $faculty;
    }
    public function setProgramme($programme) : void{
        $this->faculty = $programme;
    }
}