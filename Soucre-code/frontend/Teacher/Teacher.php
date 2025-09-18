<?php

class Teacher
{
    // property declaration
    public $tID;
    public $currentClass;
    public string $fname;
    public string $lname;
    // array for storing classes id
    public array $classes = [];
    public function __construct($id)
    {
        $this->tID = $id;
        $this->currentClass = null;
    }

    public function setCClass($class_id){
        $this->currentClass = $class_id;
    }
    public function setFname($fname) : void{
        $this->fname = $fname;
    }
    public function setLname($lname) : void{
        $this->lname = $lname;
    }
    public function setClass($class_id) : void{
        $this->classes = $class_id;
    }

}