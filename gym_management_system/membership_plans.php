<?php
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym_management";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn) { die("Connection failed: ".mysqli_connect_error()); }

$message = "";

if(isset($_POST['submit'])){
    $plan_name = mysqli_real_escape_string($conn, $_POST['plan_name']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    $sql = "INSERT INTO membership_plans (plan_name, duration, price) VALUES ('$plan_name','$duration','$price')";
    if(mysqli_query($conn, $sql)){
        $message = "✅ Plan added successfully!";
    } else { $message = "❌ Error: ".mysqli_error($conn); }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Membership Plan</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        input[type="submit"] { background: #333; color: #fff; border: none; cursor: pointer; border-radius: 5px; }
        input[type="submit"]:hover { background: #555; }
        .message { text-align: center; font-weight: bold; margin-bottom: 20px; }
        a.view-plans { display: block; text-align: center; margin-top: 10px; text-decoration: none; background: #333; color: #fff; padding: 10px; border-radius: 5px; }
        a.view-plans:hover { background: #555; }
    </style>
</head>
<body>
    <h1>Add Membership Plan</h1>
    <div class="message"><?php echo $message; ?></div>
    <form method="POST" action="">
        <input type="text" name="plan_name" placeholder="Plan Name" required>
        <input type="text" name="duration" placeholder="Duration (e.g., 1 month)" required>
        <input type="number" name="price" placeholder="Price" step="0.01" required>
        <input type="submit" name="submit" value="Add Plan">
    </form>
    <a href="view_membership_plans.php" class="view-plans">View Membership Plans</a>
</body>
</html>
