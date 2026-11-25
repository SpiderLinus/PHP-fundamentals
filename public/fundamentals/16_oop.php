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

        public function __construct($name, $address, $birthDate, Course $course) {
            parent::__construct($name, $address, $birthDate);
            $this->course = $course;
        }

        public function get_course() {
            return $this->course;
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

        function __construct($name, $address, $birthDate, $comapny, $salary)
        {
            parent::__construct($name, $address, $birthDate);
            $this->company = $comapny;
            $this->salary = $salary;
        }
        function get_company() {
            return $this->company;
        }
        function get_salary() {
            return $this->salary;
        }
    }

    /* Nu skapar vi objekt, och använder dem */

    $course = new Course('Webbserverprogrammering', 100);
    $student = new Student('Jane Doe', 'Home 12', 'Yesterday', $course);

    $student->set_name('Beatrice Annadotter');
    echo $student->get_name() . ' ' . $student->get_address() . ' ' . $student->get_birthDate() . ' ' . $student->get_course()->get_name();

    $employee = new Employee('Indiana Jones', 'Street 3', 'Tomorrov', 'Big Company', 999999);

    echo '<br><br>' . $employee->get_name() . ' ' . $employee->get_company() . ' ' . $employee->get_salary();
?>