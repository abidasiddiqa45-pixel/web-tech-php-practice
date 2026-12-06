<?php
$items = [
  "00_lecture_basics"      => "Lecture basics (small demos)",
  "01_feedback_form"       => "Scenario 1: Feedback form",
  "02_book_search"         => "Scenario 2: Library book search (GET)",
  "03_job_application"     => "Scenario 3: Job application (file upload)",
  "04_course_registration" => "Scenario 4: Course registration (object)",
  "05_product_order"       => "Scenario 5: Product order (numbers, dates)",
  "06_staff_account"       => "Scenario 6: Staff account (password, IP)",
  "07_guestbook"           => "Scenario 7: Guestbook (escaping, honeypot)",
  "08_mvc_student_app"     => "MVC: Student Manager project",
];
?>
<!DOCTYPE html>
<html><head><title>PHP Form Validation Examples</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<h2>PHP Form Submission and Validation - CSC 3215 Week 09</h2>
<ul>
<?php foreach ($items as $dir => $label) { ?>
  <li><a href="<?php echo htmlspecialchars($dir); ?>/"><?php echo htmlspecialchars($label); ?></a></li>
<?php } ?>
</ul>
</body></html>
