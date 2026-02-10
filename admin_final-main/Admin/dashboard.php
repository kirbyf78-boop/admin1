<?php

session_start();

require 'db_connection.php';



// Protect the page

if (!isset($_SESSION['admin_id'])) {

    header("Location: admin_login.php");

    exit();

}



// Fetch some quick stats

$product_count = $conn->query("SELECT id FROM products")->num_rows;

$order_count = $conn->query("SELECT id FROM orders")->num_rows;

$user_count = $conn->query("SELECT id FROM users")->num_rows;

?>



<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Crème Haven Admin</title>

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



        /* Sidebar Navigation */

        .sidebar {

            width: 260px;

            background-color: var(--peach);

            height: 100vh;

            position: fixed;

            padding: 30px 20px;

            box-shadow: 2px 0 10px rgba(0,0,0,0.05);

        }



        .sidebar h1 {

            font-size: 1.5rem;

            color: var(--terracotta);

            margin-bottom: 40px;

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



        /* Main Content Area */

        .main-content {

            margin-left: 300px;

            padding: 40px;

            width: 100%;

        }



        .header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 40px;

        }



        .welcome-text h2 {

            margin: 0;

            color: var(--terracotta);

            font-size: 2rem;

        }



        /* Stats Grid */

        .stats-grid {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

            gap: 25px;

        }



        .stat-card {

            background: white;

            padding: 30px;

            border-radius: 20px;

            box-shadow: 0 10px 20px rgba(0,0,0,0.02);

            transition: transform 0.3s;

        }



        .stat-card:hover {

            transform: translateY(-5px);

        }



        .stat-card h3 {

            margin: 0;

            font-size: 0.9rem;

            text-transform: uppercase;

            letter-spacing: 1px;

            color: #888;

        }



        .stat-card .number {

            font-size: 2.5rem;

            font-weight: 600;

            color: var(--terracotta);

            margin: 10px 0;

        }



        .btn-logout {

            background: var(--terracotta);

            color: white;

            padding: 10px 20px;

            border-radius: 10px;

            text-decoration: none;

            font-weight: 600;

        }

    </style>

</head>

<body>



    <div class="sidebar">

        <h1>Crème Haven</h1>

        <a href="dashboard.php" class="active">Overview</a>

        <a href="products.php">Manage Products</a>

        <a href="orders.php">View Orders</a>

        <a href="users.php">Customer List</a>

<a href="admin_logout.php" style="margin-top: 50px; color: #e74c3c;">Logout</a>
    </div>



    <div class="main-content">

        <div class="header">

            <div class="welcome-text">

                <h2>Welcome back, Admin!</h2>

                <p>Here is what's happening with your pastry shop today.</p>

            </div>

            <a href="logout.php" class="btn-logout">Logout</a>

        </div>



        <div class="stats-grid">

            <div class="stat-card">

                <h3>Total Pastries</h3>

                <div class="number"><?php echo $product_count; ?></div>

                <p>Items in your catalog</p>

            </div>



            <div class="stat-card">

                <h3>Total Orders</h3>

                <div class="number"><?php echo $order_count; ?></div>

                <p>Orders received to date</p>

            </div>



            <div class="stat-card">

                <h3>Customers</h3>

                <div class="number"><?php echo $user_count; ?></div>

                <p>Registered sweet lovers</p>

            </div>

        </div>

       

        </div>



</body>

</html>