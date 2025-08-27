<?php

class Course
{
    public $cost = 1450;
    public $code;
    public $name;

    function __construct($code, $name)
    {
        $this->code = $code;
        $this->name = $name;
    }

    function getCode()
    {
        return $this->code;
    }

    function getName()
    {
        return $this->name;
    }
}

class Student
{
    public $id;
    public $name;
    public $courses = array();

    function __construct($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    function getId()
    {
        return $this->id;
    }

    function getName()
    {
        return $this->name;
    }

    function addCourse($course)
    {
        $this->courses[] = $course;
    }

    function removeCourse($code)
    {
        for ($i = 0; $i < count($this->courses); $i++) {
            if ($this->courses[$i]->getCode() == $code) {
                unset($this->courses[$i]);
                break;
            }
        }
        $this->courses = array_values($this->courses);
    }

    function getCourses()
    {
        return $this->courses;
    }

    function getTotalFee()
    {
        $total = 0;
        for ($i = 0; $i < count($this->courses); $i++) {
            $total = $total + $this->courses[$i]->cost;
        }
        return $total;
    }
}

$student = new Student('S-2025-0001', 'Joemike Grisola');

$course1 = new Course('CS300', 'Practicum');
$course2 = new Course('CS210', 'Database Systems');
$course3 = new Course('CS220', 'Web Application Development');
$course4 = new Course('CS230', 'Software Engineering');
$course5 = new Course('CS240', 'Mobile Application Development');

$student->addCourse($course1);
$student->addCourse($course2);
$student->addCourse($course3);
$student->addCourse($course4);
$student->addCourse($course5);


$student->removeCourse('CS210'); 

echo "Student: " . $student->getName() . " (ID: " . $student->getId() . ")\n";
echo "Enrolled Courses:\n";

$courses = $student->getCourses();
for ($i = 0; $i < count($courses); $i++) {
    echo " - " . $courses[$i]->getCode() . " " . $courses[$i]->getName() . "\n";
}

$total = $student->getTotalFee();
echo "\nTotal Enrollment Fee: PHP " . number_format($total, 2) . "\n";

?>

