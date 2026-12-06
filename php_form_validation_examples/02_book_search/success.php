<?php
// success.php - shows the result list. Data in the URL can be edited by anyone,
// so every value is checked again here.
require_once "config.php";

$keyword  = is_string($_GET["keyword"] ?? null) ? trim($_GET["keyword"]) : "";
$category = $_GET["category"] ?? "All";
$year_raw = is_string($_GET["year"] ?? null) ? trim($_GET["year"]) : "";

if (!preg_match("/^[a-zA-Z0-9 ]{2,30}$/", $keyword)) {
    header("Location: index.php");
    exit();
}
if (!is_string($category) || !in_array($category, $categories, true)) {
    $category = "All";
}
$year = filter_var($year_raw, FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1990, "max_range" => $this_year]]);

// page number: whole number, at least 1, default 1 (anyone can type page=-5)
$page = filter_var($_GET["page"] ?? 1, FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1, "default" => 1]]);

// search
$found = [];
foreach ($books as $b) {
    if (stripos($b["title"], $keyword) === false) continue;
    if ($category !== "All" && $b["category"] !== $category) continue;
    if ($year !== false && $b["year"] !== $year) continue;
    $found[] = $b;
}

$total_pages = max(1, (int) ceil(count($found) / $per_page));
if ($page > $total_pages) $page = $total_pages;
$shown = array_slice($found, ($page - 1) * $per_page, $per_page);
?>
<!DOCTYPE html>
<html>
<head>
<title>Search Result</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Search result</h2>
<p>Keyword: <strong><?php echo htmlspecialchars($keyword); ?></strong>,
   Category: <strong><?php echo htmlspecialchars($category); ?></strong>,
   Year: <strong><?php echo $year !== false ? $year : "any"; ?></strong>
   &mdash; <?php echo count($found); ?> book(s) found</p>

<?php if (count($shown) == 0) { ?>
    <p>No books found.</p>
<?php } else { ?>
<table>
    <tr><th>Title</th><th>Category</th><th>Year</th></tr>
    <?php foreach ($shown as $b) { ?>
    <tr>
        <td><?php echo htmlspecialchars($b["title"]); ?></td>
        <td><?php echo htmlspecialchars($b["category"]); ?></td>
        <td><?php echo $b["year"]; ?></td>
    </tr>
    <?php } ?>
</table>
<?php } ?>

<p>Pages:
<?php for ($p = 1; $p <= $total_pages; $p++) {
    $link = "success.php?" . http_build_query([
        "keyword" => $keyword, "category" => $category,
        "year" => $year !== false ? $year : "", "page" => $p
    ]);
    if ($p == $page) echo "<strong>$p</strong> ";
    else echo "<a href=\"" . htmlspecialchars($link) . "\">$p</a> ";
} ?>
</p>
<a href="index.php">New search</a>
</body>
</html>
