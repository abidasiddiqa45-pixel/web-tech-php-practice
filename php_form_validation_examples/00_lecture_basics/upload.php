<?php
$file = $_FILES["photo"] ?? null;
if ($file && $file["error"] === UPLOAD_ERR_OK && $file["size"] <= 2 * 1024 * 1024) {
    $target = "uploads/" . basename($file["name"]);
    move_uploaded_file($file["tmp_name"], $target);
    echo "Saved as " . htmlspecialchars($target);
} else {
    echo "Upload failed";
}
