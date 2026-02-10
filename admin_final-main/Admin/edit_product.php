<?php
session_start();
require 'db_connection.php';

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $res->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    
    if (!empty($_FILES['image']['name'])) {
        $imgName = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imgName);
        $conn->query("UPDATE products SET name='$name', price='$price', image='$imgName' WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET name='$name', price='$price' WHERE id=$id");
    }
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pastry | Crème Haven</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f9f3f3; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 400px; }
        h2 { color: #c84b2c; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 2px solid #f2d1c9; border-radius: 10px; box-sizing: border-box; }
        .current-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; vertical-align: middle; margin-bottom: 10px; }
        button { width: 100%; padding: 15px; background: #c84b2c; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Pastry</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
        
        <div style="margin: 10px 0;">
            <span style="font-size: 0.8rem; color: #666;">Current: </span>
            <img src="uploads/<?php echo $product['image']; ?>" class="current-img">
        </div>
        
        <label style="font-size: 0.8rem; color: #666;">Change Image (Optional):</label>
        <input type="file" name="image">
        <button type="submit" name="update">Save Changes</button>
    </form>
</div>

</body>
</html>