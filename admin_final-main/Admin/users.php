<?php
session_start();
require 'db_connection.php';

// Protect the page
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List | Crème Haven Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #f9f3f3;
            --peach: #f2d1c9;
            --orange: #f39c12;
            --terracotta: #c84b2c;
            --text: #5f4b4b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--cream);
            color: var(--text);
            margin: 0;
            display: flex;
        }

        /* --- Sidebar Navigation (Unified) --- */
        .sidebar {
            width: 260px;
            background-color: var(--peach);
            height: 100vh;
            position: fixed;
            padding: 30px 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            box-sizing: border-box;
        }

        .sidebar h1 {
            font-size: 1.5rem;
            color: var(--terracotta);
            margin-bottom: 40px;
            font-weight: 600;
        }

        .sidebar a {
            display: block;
            padding: 15px;
            color: var(--text);
            text-decoration: none;
            font-weight: 600;
            border-radius: 12px;
            transition: 0.3s;
            margin-bottom: 10px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: white;
            color: var(--orange);
        }

        /* --- Main Content Area --- */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: calc(100% - 260px);
            box-sizing: border-box;
        }

        .header {
            margin-bottom: 40px;
        }

        .header h2 {
            margin: 0;
            color: var(--terracotta);
            font-size: 2rem;
            font-weight: 600;
        }

        /* --- Table Card --- */
        .table-container {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.02);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 18px 15px;
            border-bottom: 2px solid var(--cream);
            color: #888;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid var(--cream);
            font-size: 0.95rem;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .user-id {
            color: var(--terracotta);
            font-weight: 600;
        }

        .email-link {
            color: var(--text);
            text-decoration: none;
            opacity: 0.8;
        }

        .email-link:hover {
            color: var(--orange);
            opacity: 1;
        }

        .date-text {
            color: #999;
            font-size: 0.85rem;
        }

        /* --- Logout Button in Sidebar --- */
        .logout-link {
            margin-top: 50px;
            color: #e74c3c !important;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h1>Crème Haven</h1>
        <a href="dashboard.php">Overview</a>
        <a href="products.php">Manage Products</a>
        <a href="orders.php">View Orders</a>
        <a href="users.php" class="active">Customer List</a>
        <a href="admin_logout.php" style="margin-top: 50px; color: #e74c3c;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Registered Users</h2>
            <p>A list of all customers who have joined Crème Haven.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email Address</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td class="user-id">#<?= $row['id'] ?></td>
                        <td style="font-weight: 600;"><?= htmlspecialchars($row['username']) ?></td>
                        <td><a href="mailto:<?= $row['email'] ?>" class="email-link"><?= htmlspecialchars($row['email'] ) ?></a></td>
                        <td class="date-text"><?= date("M d, Y", strtotime($row['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>