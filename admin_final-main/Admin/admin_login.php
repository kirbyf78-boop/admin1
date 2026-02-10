<?php
session_start();
require 'db_connection.php';

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admins 
              WHERE username = '$username' 
              AND password = '$password'";
              
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Incorrect username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Crème Haven</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family:'Poppins', sans-serif;
    background-color: #f9f3f3;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-container {
    background:#fff;
    padding:40px 30px;
    border-radius:15px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
    width:350px;
    text-align:center;
}

.login-container h2 {
    color:#c84b2c;
    margin-bottom:20px;
}

input {
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:16px;
}

button {
    width:100%;
    padding:12px;
    border:none;
    border-radius:50px;
    background-color:#f39c12;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
    font-size:16px;
}

button:hover {
    background-color:#e67e22;
}

.error {
    color:red;
    margin-bottom:15px;
    font-size:15px;
}

.logo {
    margin-bottom:25px;
}

.logo img {
    width:120px;
    height:auto;
}
</style>
</head>
<body>

<div class="login-container">
    <div class="logo">
        <img src="logo.png" alt="Crème Haven Logo">
    </div>
    <h2>Admin Login</h2>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>
