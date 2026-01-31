<?php
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym_management";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){ die("Connection failed: ".mysqli_connect_error()); }

$sql = "SELECT p.id, m.full_name, mp.plan_name, p.amount, p.payment_date
        FROM payments p
        JOIN members m ON p.member_id = m.id
        JOIN membership_plans mp ON p.plan_id = mp.id
        ORDER BY p.payment_date DESC";
$result = mysqli_query($conn, $sql);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Payments - Gym Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        table { border-collapse: collapse; width: 80%; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background: #333; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>
    <h1>All Payments</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Member</th>
            <th>Plan</th>
            <th>Amount</th>
            <th>Payment Date</th>
        </tr>
        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['full_name']}</td>
                        <td>{$row['plan_name']}</td>
                        <td>{$row['amount']}</td>
                        <td>{$row['payment_date']}</td>
                    </tr>";
            }
        } else { echo "<tr><td colspan='5'>No payments found.</td></tr>"; }
        ?>
    </table>
</body>
</html>
