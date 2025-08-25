<?php
include 'db.php';
session_start();
include 'db.php';
if(!isset($_SESSION['admin_user'])){
    header("Location: login_admin.php");
    exit;
}

$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>
<h2 style="text-align:center;">Admin Dashboard</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Admission Status</th>
  </tr>
  <?php while($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['admission_status']; ?></td>
  </tr>
  <?php } ?>
</table>
<p style="text-align:center;"><a href="logout.php">Logout</a></p>
</body>
</html>

