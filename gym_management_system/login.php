<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym_management";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$message = "";
if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $sql = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $user;
        header("Location: home.php");
        exit();
    } else { $message = "❌ Invalid username or password!"; }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gym Management System</title> <!-- This is the title in the browser tab -->
    <style>
        body { font-family: Arial; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; flex-direction: column; }
        form { background: #fff; padding: 20px; border-radius: 8px; width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        input[type="submit"] { background: #333; color: #fff; border: none; cursor: pointer; }
        .message { color: red; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Gym Management System</h1> <!-- Header inside the page -->
    <form action="" method="POST">
        <h2 style="text-align:center;">Admin Login</h2>
        <div class="message"><?php echo $message; ?></div>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>

