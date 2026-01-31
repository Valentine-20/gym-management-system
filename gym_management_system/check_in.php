<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym_management";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){ die("Connection failed: ".mysqli_connect_error()); }

$message = "";

// Process check-in
if(isset($_POST['check_in'])){
    $member_id = intval($_POST['member_id']);
    $date = date("Y-m-d H:i:s");
    $sql = "INSERT INTO check_in (member_id, check_in_date) VALUES ($member_id, '$date')";
    if(mysqli_query($conn, $sql)){
        $message = "✅ Check-in recorded successfully!";
    } else {
        $message = "❌ Error: ".mysqli_error($conn);
    }
}

// Get all members for selection
$members = mysqli_query($conn, "SELECT id, full_name FROM members ORDER BY full_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check In - Gym Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        select, input[type="submit"] { width: 100%; padding: 10px; margin: 10px 0; }
        input[type="submit"] { background: #333; color: #fff; border: none; cursor: pointer; border-radius: 5px; }
        input[type="submit"]:hover { background: #555; }
        .message { text-align: center; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Member Check-In</h1>
    <div class="message"><?php echo $message; ?></div>
    <form method="POST" action="">
        <select name="member_id" required>
            <option value="">--Select Member--</option>
            <?php while($row = mysqli_fetch_assoc($members)){
                echo "<option value='{$row['id']}'>{$row['full_name']}</option>";
            } ?>
        </select>
        <input type="submit" name="check_in" value="Check In">
    </form>
</body>
</html>
