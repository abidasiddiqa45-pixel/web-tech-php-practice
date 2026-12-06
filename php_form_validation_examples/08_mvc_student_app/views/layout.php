<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo e($title ?? "Student Manager"); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <h1>Student Manager (MVC)</h1>
    <nav>
        <a href="<?php echo e(url("index")); ?>">All Students</a> |
        <a href="<?php echo e(url("create")); ?>">Add Student</a> |
        <a href="../">Main menu</a>
    </nav>
</header>
<main>
    <?php require $viewFile; ?>
</main>
<footer><small>CSC 3215 - Web Technologies - Week 09</small></footer>
</body>
</html>
