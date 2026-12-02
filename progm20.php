

#welcome
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome Page</title>
</head>
<body>

<h2>WELCOME PAGE</h2>

<h3>
    Welcome <?php echo htmlspecialchars($_SESSION['username']); ?>
</h3>

<p>Login Successful!</p>

<a href="logout.php">Logout</a>

</body>
</html>


loginout


<?php
session_start();

session_destroy();

header("Location: login.php");
exit();
?>


login

<?php
session_start();

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {

        $_SESSION['username'] = $username;

        header("Location: welcome.php");
        exit();

    } else {
        echo "Please enter username and password";
    }
}
?>



 # login
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>
<body>

<h2>LOGIN PAGE</h2>

<form method="POST">

    Username:
    <input type="text" name="username" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" name="login" value="Login">

</form>

</body>
</html>


# database


CREATE DATABASE login_db;

USE login_db;
CREATE TABLE users (
    username VARCHAR(50),
    password VARCHAR(50)
);
INSERT INTO users (username, password)
VALUES ('admin', '1234');
