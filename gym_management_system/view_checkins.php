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

$sql = "SELECT c.id, m.full_name, c.check_in_date 
        FROM check_in c 
        JOIN members m ON c.member_id = m.id
        ORDER BY c.check_in_date DESC";
$result = mysqli_query($conn, $sql);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Check-Ins - Gym Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        table { border-collapse: collapse; width: 70%; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background: #333; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>
    <h1>All Member Check-Ins</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Member Name</th>
            <th>Check-In Date & Time</th>
        </tr>
        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['full_name']}</td>
                        <td>{$row['check_in_date']}</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No check-ins found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
