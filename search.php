<?php
require 'includes/db.php';

$term = isset($_GET['q']) ? $_GET['q'] : '';
$searched = ($term !== '');
$rows = array();
$failed = false;

if ($searched) {
    $sql = "SELECT id, hospital_no, full_name, date_of_birth, phone FROM patients WHERE full_name LIKE '%" . $term . "%' OR hospital_no LIKE '%" . $term . "%' ORDER BY full_name LIMIT 50";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        $failed = true;
    } else {
        while ($row = mysqli_fetch_assoc($res)) {
            $rows[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Search Patients</title>
  <style>
    body { font-family: Verdana, Arial, sans-serif; font-size: 13px; background: #eef2f5; margin: 20px; }
    h1 { color: #1a3d6d; font-size: 20px; }
    table { border-collapse: collapse; background: #fff; margin-top: 10px; }
    th, td { border: 1px solid #999; padding: 4px 10px; text-align: left; }
    th { background: #d5dde6; }
  </style>
</head>
<body>
  <h1>Search Patients</h1>
  <p><a href="index.php">Home</a> | <a href="register.php">Register</a></p>

  <form method="get" action="search.php">
    <input type="text" name="q" size="40" value="<?php echo htmlspecialchars($term); ?>">
    <input type="submit" value="Search">
  </form>

  <?php if ($searched) { ?>
    <?php if ($failed || count($rows) == 0) { ?>
      <p>No patients found.</p>
    <?php } else { ?>
      <table>
        <tr><th>Hospital No</th><th>Name</th><th>Date of birth</th><th>Phone</th><th></th></tr>
        <?php foreach ($rows as $row) { ?>
        <tr>
          <td><?php echo htmlspecialchars($row['hospital_no']); ?></td>
          <td><?php echo htmlspecialchars($row['full_name']); ?></td>
          <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($row['date_of_birth']))); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><a href="edit_patient.php?id=<?php echo htmlspecialchars($row['id']); ?>">Edit</a></td>
        </tr>
        <?php } ?>
      </table>
    <?php } ?>
  <?php } ?>
</body>
</html>