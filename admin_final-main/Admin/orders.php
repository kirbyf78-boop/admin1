<?php
session_start();
require 'db_connection.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch orders with customer details
$sql = "SELECT orders.id, orders.items, orders.total, orders.status, users.username AS customer
        FROM orders
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.id DESC";
$orders = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders | Crème Haven</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #f9f3f3;
            --peach: #f2d1c9;
            --orange: #f39c12;
            --terracotta: #c84b2c;
            --text: #5f4b4b;
        }

        body { font-family: 'Poppins', sans-serif; background-color: var(--cream); color: var(--text); margin: 0; display: flex; }

        /* Sidebar Navigation */
        .sidebar { width: 260px; background-color: var(--peach); height: 100vh; position: fixed; padding: 30px 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.05); box-sizing: border-box; }
        .sidebar h1 { font-size: 1.5rem; color: var(--terracotta); margin-bottom: 40px; }
        .sidebar a { display: block; padding: 15px; color: var(--text); text-decoration: none; font-weight: 600; border-radius: 12px; transition: 0.3s; margin-bottom: 10px; }
        .sidebar a:hover, .sidebar a.active { background-color: white; color: var(--orange); }

        /* Main Content Area */
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); box-sizing: border-box; }
        .header { margin-bottom: 40px; }
        .header h2 { margin: 0; color: var(--terracotta); font-size: 2rem; }

        /* Table Card */
        .table-container { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.02); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid var(--cream); color: #888; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        td { padding: 15px; border-bottom: 1px solid var(--cream); font-size: 0.9rem; }

        /* Status Badges */
        .status-pill { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .Pending { background: #fff5e6; color: #f39c12; }
        .Delivered { background: #e9f7ef; color: #27ae60; }
        .Cancelled { background: #fdedec; color: #e74c3c; }

        select { padding: 8px; border-radius: 8px; border: 1px solid var(--peach); outline: none; background: white; }
        .btn-update { background: var(--terracotta); color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .btn-update:hover { background: #a63d24; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h1>Crème Haven</h1>
        <a href="dashboard.php">Overview</a>
        <a href="products.php">Manage Products</a>
        <a href="orders.php" class="active">View Orders</a>
        <a href="users.php">Customer List</a>
        <a href="admin_logout.php" style="margin-top: 50px; color: #e74c3c;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Customer Orders</h2>
            <p>Monitor and update delivery statuses.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer & Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders && $orders->num_rows > 0): ?>
                        <?php while($row = $orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['customer'] ?? 'Unknown'); ?></strong><br>
                                <small style="color:#999"><?php echo htmlspecialchars($row['items'] ?? 'No items listed'); ?></small>
                            </td>
                            <td ...>₱<?php echo number_format($row['total'] ?? 0, 2); ?></td>
                            <td>
                                <span class="status-pill <?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?>">
                                    <?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="update_status.php" style="display:flex; gap:5px;">
                                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                    <select name="new_status">
                                        <option value="Pending" <?php if(($row['status'] ?? '') == 'Pending') echo 'selected'; ?>>Pending</option>
                                        <option value="Delivered" <?php if(($row['status'] ?? '') == 'Delivered') echo 'selected'; ?>>Delivered</option>
                                        <option value="Cancelled" <?php if(($row['status'] ?? '') == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn-update">Save</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 30px;">No orders found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>