<?php
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym_management";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){ die("Connection failed: ".mysqli_connect_error()); }

$sql = "SELECT * FROM membership_plans ORDER BY plan_name ASC";
$result = mysqli_query($conn, $sql);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Membership Plans</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        table { border-collapse: collapse; width: 60%; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background: #333; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>
    <h1>Membership Plans</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Plan Name</th>
            <th>Duration</th>
            <th>Price</th>
        </tr>
        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['plan_name']}</td>
                        <td>{$row['duration']}</td>
                        <td>{$row['price']}</td>
                    </tr>";
            }
        } else { echo "<tr><td colspan='4'>No plans found.</td></tr>"; }
        ?>
    </table>
</body>
</html>
