<?php
session_start();
require 'db_connection.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch Cakes and Cupcakes separately
// Note: This assumes you have a 'category' column in your products table
$cakes = $conn->query("SELECT * FROM products WHERE category = 'Cake' ORDER BY id DESC");
$cupcakes = $conn->query("SELECT * FROM products WHERE category = 'Cupcake' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Crème Haven</title>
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

        /* Main Content */
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); box-sizing: border-box; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: var(--terracotta); font-size: 2rem; }

        .category-title { 
            margin: 40px 0 15px 0; 
            color: var(--terracotta); 
            font-size: 1.4rem; 
            display: flex; 
            align-items: center; 
            gap: 10px;
        }

        .btn-add { background: var(--orange); color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-add:hover { background: var(--terracotta); }

        /* Table Card */
        .table-container { background: white; padding: 20px 30px; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.02); margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid var(--cream); color: #888; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        td { padding: 15px; border-bottom: 1px solid var(--cream); }
        
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 10px; }
        .price { font-weight: 600; color: var(--terracotta); }
        .btn-edit { color: var(--orange); text-decoration: none; font-weight: 600; margin-right: 15px; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-weight: 600; }
        .empty-msg { text-align: center; color: #aaa; padding: 20px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h1>Crème Haven</h1>
        <a href="dashboard.php">Overview</a>
        <a href="products.php" class="active">Manage Products</a>
        <a href="orders.php">View Orders</a>
        <a href="users.php">Customer List</a>
        <a href="admin_logout.php" style="margin-top: 50px; color: #e74c3c;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Inventory Management</h2>
            <a href="add_product.php" class="btn-add">+ Add New Product</a>
        </div>

        <h3 class="category-title">🎂 Cakes</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($cakes->num_rows > 0): ?>
                        <?php while($row = $cakes->fetch_assoc()): ?>
                        <tr>
                            <td><img src="uploads/<?php echo $row['image']; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/50'"></td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="price">₱<?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this cake?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="empty-msg">No cakes found in inventory.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h3 class="category-title">🧁 Cupcakes</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($cupcakes->num_rows > 0): ?>
                        <?php while($row = $cupcakes->fetch_assoc()): ?>
                        <tr>
                            <td><img src="uploads/<?php echo $row['image']; ?>" class="product-img" onerror="this.src='https://via.placeholder.com/50'"></td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="price">₱<?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this cupcake?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="empty-msg">No cupcakes found in inventory.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>