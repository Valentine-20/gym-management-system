<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gym Management Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        /* Scrollable Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 220px;
            height: 100%;
            background: #333;
            padding-top: 20px;
            overflow-y: auto; /* Scrollable if content exceeds height */
        }

        .sidebar a {
            display: block;
            color: #fff;
            padding: 15px 20px;
            text-decoration: none;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #555;
        }

        /* Main content */
        .main {
            margin-left: 240px;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        /* 3 cards in the center */
        .cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .card {
            background: #fff;
            padding: 50px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            width: 220px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <!-- Sidebar listing -->
    <div class="sidebar">
        <a href="add_member.php">Add Member</a>
        <a href="view_members.php">View Members</a>
        <a href="update_member.php">Update Member</a>
        <a href="delete_member.php">Delete Member</a>
        <a href="membership_plans.php">Add Membership Plan</a>
        <a href="view_membership_plans.php">View Membership Plans</a>
        <a href="check_in.php">Check-In</a>
        <a href="view_checkins.php">View Check-Ins</a>
        <a href="payments.php">Record Payment</a>
        <a href="view_payments.php">View Payments</a>
        <a href="logout.php">Logout</a> <!-- Logout button stays here -->
    </div>

    <!-- Main content area (3 cards in center) -->
    <div class="main">
        <h1>Gym Management Dashboard</h1>
        <div class="cards">
            <div class="card" onclick="window.location='add_member.php';">Add Member</div>
            <div class="card" onclick="window.location='view_members.php';">View Members</div>
            <div class="card" onclick="window.location='payments.php';">Payments</div>
        </div>
    </div>

</body>
</html>


