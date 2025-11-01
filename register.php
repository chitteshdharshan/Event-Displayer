<?php
// register.php
include 'connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data (sanitize as needed)
    $firstName = trim($_POST['firstName']);
    $lastName  = trim($_POST['lastName']);
    $email     = trim($_POST['email']);
    $role      = trim($_POST['role']);
    $password  = $_POST['password'];

    // Use password_hash() for new registrations (recommended)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and execute SQL statement inserting to EventData
    $sql = "INSERT INTO EventData (firstName, Lastname, email, role, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $firstName, $lastName, $email, $role, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location.href='index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error registering user: " . htmlspecialchars($stmt->error) . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Register</h2>
    <form action="" method="POST">
      <input type="text" name="firstName" placeholder="First Name" required><br>
      <input type="text" name="lastName" placeholder="Last Name" required><br>
      <input type="email" name="email" placeholder="Email" required><br>

      
      <input type="password" name="password" placeholder="Password" required><br>
      <label for="role" style="display:block; text-align:left; margin-left:6%;">Role</label>
      <select name="role" id="role" required style="width:88%; padding:10px; margin:8px 0;">
        <option value="">-- Select Role --</option>
        <option value="Volunteer">Volunteer</option>
        <option value="Ambassador">Ambassador</option>
        <option value="Contributor">Contributor</option>
      </select><br>

      
      <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="index.php">Login</a></p>
  </div>
</body>
</html>
