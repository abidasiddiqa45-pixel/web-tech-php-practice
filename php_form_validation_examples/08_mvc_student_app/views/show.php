<h2><?php echo e($title); ?></h2>
<table>
    <tr><th>ID</th><td><?php echo e($student->id); ?></td></tr>
    <tr><th>Name</th><td><?php echo e($student->name); ?></td></tr>
    <tr><th>Student ID</th><td><?php echo e($student->studentId); ?></td></tr>
    <tr><th>E-mail</th><td><?php echo e($student->email); ?></td></tr>
    <tr><th>Department</th><td><?php echo e($student->department); ?></td></tr>
    <tr><th>CGPA</th><td><?php echo e(number_format($student->cgpa, 2)); ?></td></tr>
</table>
<p>
    <a href="<?php echo e(url("edit", ["id" => $student->id])); ?>">Edit</a> |
    <a href="<?php echo e(url("index")); ?>">Back to list</a>
</p>
