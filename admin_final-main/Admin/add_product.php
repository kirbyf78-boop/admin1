<?php
session_start();
require 'db_connection.php';

// 1. Check Authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = ""; // Variable to store feedback for the user

// 2. Handle Form Submission
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    
    // File details
    $fileName = $_FILES['image']['name'];
    $fileTmpName = $_FILES['image']['tmp_name'];
    $imageName = time() . '_' . str_replace(' ', '_', $fileName); // Sanitize filename
    
    // Define the absolute path to the uploads folder
    $uploadDir = __DIR__ . '/uploads/';
    $targetFilePath = $uploadDir . $imageName;

    // 3. Create folder if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // 4. Validate and Move File
    if (!empty($fileName)) {
        if (move_uploaded_file($fileTmpName, $targetFilePath)) {
            // Success: Insert into Database
            $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
            $stmt->bind_param("sds", $name, $price, $imageName);
            
            if ($stmt->execute()) {
                header("Location: products.php?success=1");
                exit();
            } else {
                $message = "Database error: Could not save product.";
            }
        } else {
            $message = "Error: Failed to move file to " . $uploadDir . ". Check folder permissions.";
        }
    } else {
        $message = "Please select an image to upload.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Pastry | Crème Haven</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f9f3f3; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 400px; }
        h2 { color: #c84b2c; text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 2px solid #f2d1c9; border-radius: 10px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #f39c12; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; margin-top: 10px; transition: 0.3s; }
        button:hover { background: #e67e22; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 0.9rem; }
        .error-msg { color: #c84b2c; background: #ffdada; padding: 10px; border-radius: 8px; font-size: 0.8rem; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>

<div class="card">
    <h2>Add New Pastry</h2>

    <?php if ($message != ""): ?>
        <div class="error-msg"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Pastry Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price (₱)" required>
        
        <label style="font-size: 0.8rem; color: #666; margin-left: 5px;">Product Image:</label>
        <input type="file" name="image" accept="image/*" required>
        
        <button type="submit" name="add">Upload to Shop</button>
        <a href="products.php" class="back-link">← Back to Products</a>
    </form>
</div>

</body>
</html>