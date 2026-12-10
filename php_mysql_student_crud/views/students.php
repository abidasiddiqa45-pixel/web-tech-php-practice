<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
</head>
<body>
    <h1>Student Records</h1>
    <p style="color:green;">
    <b>&#10004; Database connected</b><br>
    Server: <?php echo htmlspecialchars($pdo->getAttribute(PDO::ATTR_SERVER_VERSION)); ?><br>
    Database: <?php echo htmlspecialchars($pdo->query('SELECT DATABASE()')->fetchColumn()); ?><br>
    Total students: <?php echo count($students); ?>
</p>

    <?php if ($editing): ?>
        <!-- EDIT FORM: filled with the student's current values -->
        <h2>Edit student #<?php echo $editing['id']; ?></h2>
        <form method="POST" action="index.php">
            <input type="hidden" name="update_id" value="<?php echo $editing['id']; ?>">
            Name:
            <input type="text" name="name"
                   value="<?php echo htmlspecialchars($editing['name']); ?>">
            Course:
            <input type="text" name="course"
                   value="<?php echo htmlspecialchars($editing['course']); ?>">
            <button type="submit">Save</button>
            <a href="index.php">Cancel</a>
        </form>
    <?php else: ?>
        <!-- ADD FORM -->
        <h2>Add student</h2>
        <form method="POST" action="index.php">
            Name:   <input type="text" name="name">
            Course: <input type="text" name="course">
            <button type="submit">Add</button>
        </form>
    <?php endif; ?>

    <br>
    <table border="1" cellpadding="6">
        <tr><th>ID</th><th>Name</th><th>Course</th><th>Actions</th></tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?php echo $s['id']; ?></td>
            <td><?php echo htmlspecialchars($s['name']); ?></td>
            <td><?php echo htmlspecialchars($s['course']); ?></td>
            <td>
                <a href="index.php?edit=<?php echo $s['id']; ?>">Edit</a>
                <form method="POST" action="index.php" style="display:inline"
                      onsubmit="return confirm('Delete this student?');">
                    <input type="hidden" name="delete_id" value="<?php echo $s['id']; ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
