<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gym_management";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$message = "";

// Step 1: Process deletion
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $sql = "DELETE FROM members WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        $message = "✅ Member deleted successfully!";
    } else {
        $message = "❌ Error: ".mysqli_error($conn);
    }
}

// Step 2: Get all members for display
$all_members = mysqli_query($conn, "SELECT id, full_name, membership_plan FROM members ORDER BY full_name ASC");

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Member - Gym Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        table { border-collapse: collapse; width: 70%; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background: #333; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        a.delete-btn { color: #fff; background: #e74c3c; padding: 8px 12px; border-radius: 5px; text-decoration: none; }
        a.delete-btn:hover { background: #c0392b; }
        .message { text-align: center; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Delete Member</h1>
    <div class="message"><?php echo $message; ?></div>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Membership Plan</th>
            <th>Action</th>
        </tr>
        <?php
        if(mysqli_num_rows($all_members) > 0){
            while($row = mysqli_fetch_assoc($all_members)){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['full_name']}</td>
                        <td>{$row['membership_plan']}</td>
                        <td><a class='delete-btn' href='delete_member.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this member?');\">Delete</a></td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No members found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
