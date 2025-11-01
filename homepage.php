<?php
session_start();
include 'connect.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Get session info
$firstName = $_SESSION['firstName'];
$lastName  = $_SESSION['lastName'];
$email     = $_SESSION['email'];

// Check if admin
$isAdmin = ($email === 'chitteshdharshan14@gmail.com');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Homepage</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .container {
      width: 400px;
      margin: 100px auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      padding: 30px;
      text-align: center;
    }
    input, textarea {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    button {
      background: linear-gradient(90deg, #667eea, #764ba2);
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Welcome</h2>
   

    <?php if ($isAdmin): ?>
      <h3 style="color:green;">Admin Dashboard</h3>
      <form action="send_mail.php" method="POST">
        <input type="text" name="event_name" placeholder="Enter Event Name" required>
        <textarea name="event_details" placeholder="Enter Event Details" rows="4" required></textarea>
        <button type="submit">Send Event Mail</button>
      </form>
    <?php else: ?>
      <h3>User Dashboard</h3>
      <p>Wait for the next event notification by Admin.</p>
    <?php endif; ?>

    <br>
    <a href="logout.php" style="color:red;">Logout</a>
  </div>
</body>
</html>
