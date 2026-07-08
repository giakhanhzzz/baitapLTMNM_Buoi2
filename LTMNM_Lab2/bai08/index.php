<?php
require 'autoload.php';

use App\Students\Student;

// sinh vien 1
$sv1 = new Student("Pham Gia Khanh", 20, "2001230XX");
$sv1->showInfo();

// sinh vien 2
$sv2 = new Student("Nguyen Van A", 21, "200123001");
$sv2->showInfo();

// sinh viên 3
$sv3 = new Student("Le Thi C", 19, "200123002");
$sv3->showInfo();
?>