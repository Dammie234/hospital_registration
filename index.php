<?php
require_once 'includes/db.php';

$total = 0;
$r = mysqli_query($conn, "SELECT COUNT(*) FROM patients");
if ($r) {
    $c = mysqli_fetch_row($r);
    $total = $c[0];
}

$recent = mysqli_query($conn, "SELECT hospital_no, full_name, created_at FROM patients ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Harbourview General Hospital</title>
<style>
body { font-family: Verdana, Arial, sans-serif; font-size: 13px; background: #eef2f5; margin: 20px; }
h1 { color: #1a3d6d; font-size: 20px; border-bottom: 2px solid #1a3d6d; padding-bottom: 6px; }
a { color: #1a3d6d; }
table { border-collapse: collapse; background: #fff; }
th, td { border: 1px solid #999; padding: 4px 10px; text-align: left; }
th { background: #d5dde6; }
.menu { margin: 12px 0; }
</style>
</head>
<body>
<h1>Harbourview General Hospital - Patient Registration</h1>

<div class="menu">
  <a href="register.php">Register</a> |
  <a href="search.php">Search</a>
</div>

<p>Total patients on file: <b><?php echo htmlspecialchars($total); ?></b></p>

<h3>Latest registrations</h3>
<table>
<tr><th>Hospital No</th><th>Name</th><th>Date registered</th></tr>
<?php
if ($recent) {
    while ($row = mysqli_fetch_assoc($recent)) {
        //var_dump($row);
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['hospital_no']) . '</td>';
        echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
        echo '<td>' . htmlspecialchars(date('d/m/Y', strtotime($row['created_at']))) . '</td>';
        echo '</tr>';
    }
}
?>
</table>
</body>
</html>