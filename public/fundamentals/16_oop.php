<?php
    /* Först klasserna User, Student (ärver User), Course (helt självständig) och Employee (ärver User) */
    class User {
        protected $name;
        protected $address;
        protected $birthDate;

        function __construct($name, $address, $birthDate) {
            $this->name = $name;
            $this->address = $address;
            $this->birthDate = $birthDate;
        }
        
        function set_name($name){
            $this->name = $name;
        }

        function get_name() {
            return $this->name;
        }

        function set_address($address){
            $this->address = $address;
        }

        function get_address() {
            return $this->address;
        }
        function set_birthDate($birthDate){
            $this->birthDate = $birthDate;
        }

        function get_birthDate() {
            return $this->birthDate;
        }
    }

    class Student extends User {
        private Course $course; // här får Students en egenskap till klassen Course
        private Studyplan $studyplan;

        public function __construct($name, $address, $birthDate, Course $course) {
            parent::__construct($name, $address, $birthDate);
            $this->course = $course;
            $this->studyplan = new Studyplan($course, $name="Studieplan för examen");
        }

        public function get_course() {
            return $this->course;
        }

        public function get_studyPlan() {
            return $this->studyplan;
        }

        public function the_Course(Course $course) {
            $this->course = $course;
        }
    }

    class Course {
        private $name;
        private $points;

        public function __construct($name, $points) {
            $this->name = $name;
            $this->points = $points;
        }

        public function get_name() {
            return $this->name;
        }

        public function get_points() {
            return $this->points;
        }
    }

    class Employee extends User {
        protected $company;
        protected $salary;

        function __construct($name, $address, $birthDate, $company, $salary)
        {
            parent::__construct($name, $address, $birthDate);
            $this->company = $company;
            $this->salary = $salary;
        }
        function get_company() {
            return $this->company;
        }
        function get_salary() {
            return $this->salary;
        }
    }

    class Studyplan {
        private Course $course; // här är det bättre med en array, med plats för flera kurser
        private $name;

        public function __construct(Course $course, $name) {
            $this->course = $course;
            $this->name = $name;
        }

        function get_nameOfStudyPlan() {
            return $this->name;
        }
    }

    /* Nu skapar vi, använder och visar objekt */

    $course = new Course('Webbserverprogrammering', 100);
    $student = new Student('Jane Doe', 'Homeway 12', 'Yesterday', $course);
    $employee = new Employee('Indiana Jones', 'Gonestreet 3', 'Tomorrov', 'Big Company', 450000);

    $student->set_name('Beatrice Annadotter');
    echo "<table style='width:500px'><tr><th>" . 
        $student->get_name() .                              "</th><th>" . $employee->get_name() . "</th></tr><tr><td>" . 
        $student->get_address() .                           "</td><td>" . $employee->get_address() . "</td></tr><tr><td>" .
        $student->get_birthDate() .                         "</td><td>" . $employee->get_birthDate() . "</td></tr><tr><td>" .
        $student->get_course()->get_name() .                "</td><td>" . $employee->get_company() . "</td></tr><tr><td>" .   
        $student->get_studyPlan()->get_nameOfStudyPlan() .  "</td><td>" . $employee->get_salary() . "</td></tr>";
?>