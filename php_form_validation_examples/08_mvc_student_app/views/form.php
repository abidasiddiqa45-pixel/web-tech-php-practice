<h2><?php echo e($title); ?></h2>
<p><span class="error">* required field</span></p>

<form action="<?php echo e($formAction); ?>" method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo e($values["name"]); ?>">
    <span class="error">* <?php echo e($errors["name"] ?? ""); ?></span>
    <br><br>

    <label>Student ID (22-12345-1):</label>
    <input type="text" name="student_id" value="<?php echo e($values["student_id"]); ?>">
    <span class="error">* <?php echo e($errors["student_id"] ?? ""); ?></span>
    <br><br>

    <label>E-mail:</label>
    <input type="text" name="email" value="<?php echo e($values["email"]); ?>">
    <span class="error">* <?php echo e($errors["email"] ?? ""); ?></span>
    <br><br>

    <label>Department:</label>
    <select name="department">
        <option value="">Select Department</option>
        <?php foreach (StudentModel::DEPARTMENTS as $d) { ?>
        <option value="<?php echo e($d); ?>" <?php echo ($values["department"] === $d) ? "selected" : ""; ?>>
            <?php echo e($d); ?>
        </option>
        <?php } ?>
    </select>
    <span class="error">* <?php echo e($errors["department"] ?? ""); ?></span>
    <br><br>

    <label>CGPA (0.00 - 4.00):</label>
    <input type="text" name="cgpa" size="6" value="<?php echo e($values["cgpa"]); ?>">
    <span class="error">* <?php echo e($errors["cgpa"] ?? ""); ?></span>
    <br><br>

    <input type="submit" value="Save">
    <a href="<?php echo e(url("index")); ?>">Cancel</a>
</form>
