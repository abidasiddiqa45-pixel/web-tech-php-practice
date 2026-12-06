<h2><?php echo e($title); ?></h2>

<?php if ($message !== "") { ?>
    <p class="ok"><?php echo e($message); ?></p>
<?php } ?>

<!-- search form uses GET: the result link can be bookmarked -->
<form action="index.php" method="GET">
    <input type="hidden" name="action" value="index">
    <input type="text" name="q" placeholder="Search name, ID or e-mail" value="<?php echo e($q); ?>">
    <input type="submit" value="Search">
</form>
<br>

<?php if (count($students) == 0) { ?>
    <p>No students found.</p>
<?php } else { ?>
<table>
    <tr><th>#</th><th>Name</th><th>Student ID</th><th>Department</th><th>CGPA</th><th>Actions</th></tr>
    <?php foreach ($students as $s) { ?>
    <tr>
        <td><?php echo e($s->id); ?></td>
        <td><?php echo e($s->name); ?></td>
        <td><?php echo e($s->studentId); ?></td>
        <td><?php echo e($s->department); ?></td>
        <td><?php echo e(number_format($s->cgpa, 2)); ?></td>
        <td>
            <a href="<?php echo e(url("show", ["id" => $s->id])); ?>">View</a> |
            <a href="<?php echo e(url("edit", ["id" => $s->id])); ?>">Edit</a> |
            <!-- delete must be POST: a link cannot delete -->
            <form action="<?php echo e(url("delete")); ?>" method="POST" style="display:inline"
                  onsubmit="return confirm('Delete this student?');">
                <input type="hidden" name="id" value="<?php echo e($s->id); ?>">
                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<?php } ?>
