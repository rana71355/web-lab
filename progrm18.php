<!DOCTYPE html>
<html>
<head>
<title>student details</title>
</head>
<body>
<h2>student details form</h2>
<form method="post" action="">
name: <input type="text" name="name" required><br><br>
email id: <input type="email" name="email" required><br><br>
address: <textarea name="address" required></textarea><br><br>
gender: <input type="radio" name="gender" value="Male" required>Male
<input type="radio" name="gender" value="female">female<br><br>
DOB: <input type="date" name="dob" required><br><br>
<input type="submit" name="submit" value="submit">
</form>

<?php
if(isset($_REQUEST['submit'])){
    echo "<h2>student details</h2>";
    echo "name: " . htmlspecialchars($_REQUEST['name']) . "<br>";
    echo "Email: " . htmlspecialchars($_REQUEST['email']) . "<br>";
    echo "address: " . htmlspecialchars($_REQUEST['address']) . "<br>";
    echo "gender: " . htmlspecialchars($_REQUEST['gender'] ?? 'Not specified') . "<br>";
    echo "DOB: " . htmlspecialchars($_REQUEST['dob']) . "<br>";
}
?>
</body>
</html>

