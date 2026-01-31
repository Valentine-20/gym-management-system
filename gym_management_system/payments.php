<?php
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym_management";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){ die("Connection failed: ".mysqli_connect_error()); }

$message = "";

// Fetch members and plans
$members = mysqli_query($conn, "SELECT id, full_name FROM members ORDER BY full_name ASC");
$plans = mysqli_query($conn, "SELECT id, plan_name, price FROM membership_plans ORDER BY plan_name ASC");

// Process payment
if(isset($_POST['submit'])){
    $member_id = intval($_POST['member_id']);
    $plan_id = intval($_POST['plan_id']);
    $amount = floatval($_POST['amount']);
    $date = date("Y-m-d H:i:s");

    $sql = "INSERT INTO payments (member_id, plan_id, amount, payment_date) VALUES ($member_id, $plan_id, $amount, '$date')";
    if(mysqli_query($conn, $sql)){
        $message = "✅ Payment recorded successfully!";
    } else { $message = "❌ Error: ".mysqli_error($conn); }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Record Payment - Gym Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        select, input[type="number"], input[type="submit"] { width: 100%; padding: 10px; margin: 10px 0; }
        input[type="submit"] { background: #333; color: #fff; border: none; cursor: pointer; border-radius: 5px; }
        input[type="submit"]:hover { background: #555; }
        .message { text-align: center; font-weight: bold; margin-bottom: 20px; }
        a.view-payments { display: block; text-align: center; margin-top: 10px; text-decoration: none; background: #333; color: #fff; padding: 10px; border-radius: 5px; }
        a.view-payments:hover { background: #555; }
    </style>
</head>
<body>
    <h1>Record Payment</h1>
    <div class="message"><?php echo $message; ?></div>
    <form method="POST" action="">
        <select name="member_id" required>
            <option value="">--Select Member--</option>
            <?php while($row = mysqli_fetch_assoc($members)){
                echo "<option value='{$row['id']}'>{$row['full_name']}</option>";
            } ?>
        </select>
        <select name="plan_id" required>
            <option value="">--Select Plan--</option>
            <?php while($row = mysqli_fetch_assoc($plans)){
                echo "<option value='{$row['id']}'>{$row['plan_name']} - {$row['price']}</option>";
            } ?>
        </select>
        <input type="number" step="0.01" name="amount" placeholder="Amount Paid" required>
        <input type="submit" name="submit" value="Record Payment">
    </form>
    <a href="view_payments.php" class="view-payments">View All Payments</a>
</body>
</html>
