<?php
include 'db.php';
session_start();
include 'db.php';
if(!isset($_SESSION['student_email'])){
    header("Location: login_student.php");
    exit;
}

$email = $_SESSION['student_email'];
$sql = "SELECT * FROM students WHERE email='$email'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>
<h2 style="text-align:center;">Welcome, <?php echo $row['name']; ?></h2>
<p style="text-align:center;">Your Admission Status: <b><?php echo $row['admission_status']; ?></b></p>
<p style="text-align:center;"><a href="logout.php">Logout</a></p>
</body>
</html>
