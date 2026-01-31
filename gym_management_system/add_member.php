<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym_management";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$message = "";

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $plan = mysqli_real_escape_string($conn, $_POST['membership_plan']);
    $join_date = date("Y-m-d");

    $sql = "INSERT INTO members (full_name, phone, email, membership_plan, join_date)
            VALUES ('$name', '$phone', '$email', '$plan', '$join_date')";

    if (mysqli_query($conn, $sql)) {
        $message = "✅ Member added successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Member - Gym Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; }
        input[type="submit"], .view-members-btn {
            background: #333; color: #fff; border: none; cursor: pointer; padding: 12px; border-radius: 5px; width: 100%; margin-top: 10px;
            text-align: center; text-decoration: none; display: inline-block;
        }
        input[type="submit"]:hover, .view-members-btn:hover { background: #555; }
        .message { text-align: center; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Add New Member</h1>
    <div class="message"><?php echo $message; ?></div>
    <form method="POST" action="">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="email" name="email" placeholder="Email" required>
        <select name="membership_plan" required>
            <option value="">--Select Plan--</option>
            <option value="Monthly">Monthly</option>
            <option value="Quarterly">Quarterly</option>
            <option value="Yearly">Yearly</option>
            <option value="Premium">Premium</option>
        </select>
        <input type="submit" name="submit" value="Add Member">
    </form>

    <!-- View Members Button -->
    <a href="view_members.php" class="view-members-btn">View Members</a>
</body>
</html>
