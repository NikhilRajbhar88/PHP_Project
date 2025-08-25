<?php
include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO students (name, email, password) VALUES ('$name','$email','$password')";
    if($conn->query($sql)){
        $msg = " Admission Request Submitted!";
    } else {
        $msg = " Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admissions - SIWS College</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<h2 style="text-align:center; margin-top:20px;">Admission Form</h2>
<form method="POST">
  <input type="text" name="name" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit" name="submit">Apply</button>
</form>

<?php if(isset($msg)) echo "<p style='text-align:center;color:green;'>$msg</p>"; ?>
</body>
</html>
