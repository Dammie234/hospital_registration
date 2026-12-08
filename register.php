<?php
include 'includes/db.php';
include 'includes/patient_number.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['full_name']);
    $raw = $_POST['dob'];
    $sex = $_POST['sex'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $by = $_POST['registered_by'];

    $d = DateTime::createFromFormat('d/m/Y', $raw);
    if ($d) {
        $dob = $d->format('Y-m-d');
    } else {
        $dob = $raw;
    }

    $dup = mysqli_query($conn, "SELECT hospital_no FROM patients WHERE full_name = '" . $name . "' AND date_of_birth = '" . $dob . "'");
    if ($dup && mysqli_num_rows($dup) > 0) {
        $existing = mysqli_fetch_assoc($dup);
        $message = 'This patient is already registered: ' . $existing['hospital_no'];
    } else {
        $hno = next_hospital_number($conn);

        $sql = "INSERT INTO patients (hospital_no, full_name, date_of_birth, sex, phone, address, registered_by, created_at) VALUES ('" . $hno . "', '" . $name . "', '" . $dob . "', '" . $sex . "', '" . $phone . "', '" . $address . "', '" . $by . "', NOW())";
        $result = mysqli_query($conn, $sql);

        if ($result === false) {
            $message = 'Registration failed, please try again.';
        } else {
            $message = 'Patient registered. Hospital number: ' . $hno;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Register Patient</title>
<style>
body { font-family: Verdana, Arial, sans-serif; font-size: 13px; background: #eef2f5; margin: 20px; }
h1 { color: #1a3d6d; font-size: 20px; }
td { padding: 4px 8px; }
.msg { background: #fff8c6; border: 1px solid #c9b800; padding: 6px 10px; margin: 10px 0; width: 420px; }
</style>
</head>
<body>
<h1>Register Patient</h1>
<p><a href="index.php">Home</a> | <a href="search.php">Search</a></p>

<?php if ($message != '') { ?>
<div class="msg"><?php echo htmlspecialchars($message); ?></div>
<?php } ?>

<form method="post" action="register.php">
<table>
<tr><td>Full name</td><td><input type="text" name="full_name" size="40"></td></tr>
<tr><td>Date of birth</td><td><input type="text" name="dob" placeholder="dd/mm/yyyy"></td></tr>
<tr><td>Sex</td><td>
  <select name="sex">
    <option value="M">M</option>
    <option value="F">F</option>
  </select>
</td></tr>
<tr><td>Phone</td><td><input type="text" name="phone"></td></tr>
<tr><td>Address</td><td><input type="text" name="address" size="50"></td></tr>
</table>
<input type="hidden" name="registered_by" value="desk1">
<input type="submit" value="Register">
</form>
</body>
</html>