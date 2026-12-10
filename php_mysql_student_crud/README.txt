STUDENT CRUD (PDO, MVC)  -  Week 11 practice task
=================================================
SETUP
1. Start Apache + MySQL in XAMPP.
2. phpMyAdmin (http://localhost/phpmyadmin) -> Import -> choose database.sql -> Go.
3. Copy this folder into C:\xampp\htdocs\students
4. Open http://localhost/students/index.php

FILES
db.php               PDO connection (required by index.php)
database.sql         creates database "school" + table "students" + 2 sample rows
models/Student.php   all SQL: all(), find(), create(), update(), delete()
views/students.php   HTML: add/edit form + table with Edit and Delete
index.php            controller
