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

// Step 1: Check if a member ID is passed for editing
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM members WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    $member = mysqli_fetch_assoc($result);
}

// Step 2: Process form submission
if(isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $plan = mysqli_real_escape_string($conn, $_POST['membership_plan']);

    $sql = "UPDATE members SET full_name='$name', phone='$phone', email='$email', membership_plan='$plan' WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        $message = "✅ Member updated successfully!";
        $member = $_POST; // refresh form values
    } else {
        $message = "❌ Error: ".mysqli_error($conn);
    }
}

// Step 3: Get all members for dropdown
$all_members = mysqli_query($conn, "SELECT id, full_name FROM members ORDER BY full_name ASC");

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Member - Gym Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { text-align: center; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; }
        input[type="submit"] { background: #333; color: #fff; border: none; cursor: pointer; padding: 12px; border-radius: 5px; width: 100%; }
        input[type="submit"]:hover { background: #555; }
        .message { text-align: center; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Update Member</h1>
    <div class="message"><?php echo $message; ?></div>

    <!-- Select member to update -->
    <form method="GET" action="">
        <select name="id" onchange="this.form.submit()">
            <option value="">--Select Member--</option>
            <?php
            while($row = mysqli_fetch_assoc($all_members)){
                $selected = (isset($member['id']) && $member['id'] == $row['id']) ? "selected" : "";
                echo "<option value='{$row['id']}' $selected>{$row['full_name']}</option>";
            }
            ?>
        </select>
    </form>

    <?php if(isset($member) && !empty($member)) { ?>
    <!-- Edit form -->
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
        <input type="text" name="full_name" value="<?php echo $member['full_name']; ?>" required>
        <input type="text" name="phone" value="<?php echo $member['phone']; ?>" required>
        <input type="email" name="email" value="<?php echo $member['email']; ?>" required>
        <select name="membership_plan" required>
            <option value="">--Select Plan--</option>
            <option value="Monthly" <?php if($member['membership_plan']=="Monthly") echo "selected"; ?>>Monthly</option>
            <option value="Quarterly" <?php if($member['membership_plan']=="Quarterly") echo "selected"; ?>>Quarterly</option>
            <option value="Yearly" <?php if($member['membership_plan']=="Yearly") echo "selected"; ?>>Yearly</option>
            <option value="Premium" <?php if($member['membership_plan']=="Premium") echo "selected"; ?>>Premium</option>
        </select>
        <input type="submit" name="update" value="Update Member">
    </form>
    <?php } ?>
</body>
</html>
