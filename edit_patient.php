<?php
include('includes/db.php');

$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : '';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_REQUEST['full_name']);
    $raw = $_REQUEST['dob'];
    $sex = $_REQUEST['sex'];
    $phone = $_REQUEST['phone'];
    $address = $_REQUEST['address'];

    $d = DateTime::createFromFormat('d/m/Y', $raw);
    if ($d) {
        $dob = $d->format('Y-m-d');
    } else {
        $dob = $raw;
    }

    $sql = "UPDATE patients SET full_name = '" . $name . "', date_of_birth = '" . $dob . "', sex = '" . $sex . "', phone = '" . $phone . "', address = '" . $address . "', updated_at = NOW() WHERE id = " . $id;
    $ok = mysqli_query($conn, $sql);
    if ($ok === false) {
        $message = "Could not save changes.";
    } else {
        $message = "Changes saved.";
    }
}

$patient = null;
$res = mysqli_query($conn, "SELECT * FROM patients WHERE id = " . $_GET['id']);
if ($res) {
    $patient = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Patient</title>
<style type="text/css">
body { font-family: Verdana, Arial, sans-serif; font-size: 13px; background: #eef2f5; margin: 20px; }
h1 { color: #1a3d6d; font-size: 20px; }
td { padding: 4px 8px; }
.msg { background: #fff8c6; border: 1px solid #c9b800; padding: 6px 10px; margin: 10px 0; width: 420px; }
</style>
</head>
<body>
<h1>Edit Patient</h1>
<p><a href="index.php">Home</a> | <a href="search.php">Search</a></p>

<?php if ($message) { ?>
<div class="msg"><?php echo htmlspecialchars($message); ?></div>
<?php } ?>

<?php if (!$patient) { ?>
<p>Patient not found.</p>
<?php } else { ?>
<p>Hospital number: <b><?php echo htmlspecialchars($patient['hospital_no']); ?></b></p>
<form method="post" action="edit_patient.php?id=<?php echo htmlspecialchars($patient['id']); ?>">
<input type="hidden" name="id" value="<?php echo htmlspecialchars($patient['id']); ?>">
<table>
<tr><td>Full name</td><td><input type="text" name="full_name" size="40" value="<?php echo htmlspecialchars($patient['full_name']); ?>"></td></tr>
<tr><td>Date of birth</td><td><input type="text" name="dob" placeholder="dd/mm/yyyy" value="<?php echo htmlspecialchars(date('d/m/Y', strtotime($patient['date_of_birth']))); ?>"></td></tr>
<tr><td>Sex</td><td>
  <select name="sex">
    <option value="M"<?php if ($patient['sex'] == 'M') echo ' selected'; ?>>M</option>
    <option value="F"<?php if ($patient['sex'] == 'F') echo ' selected'; ?>>F</option>
  </select>
</td></tr>
<tr><td>Phone</td><td><input type="text" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>"></td></tr>
<tr><td>Address</td><td><input type="text" name="address" size="50" value="<?php echo htmlspecialchars($patient['address']); ?>"></td></tr>
</table>
<input type="submit" value="Save">
</form>
<?php } ?>
</body>
</html>