<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Query EventData table
    $stmt = $conn->prepare("SELECT * FROM EventData WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $dbHash = $user['password'];

        // Accept either password_hash-verifiable or legacy md5
        $ok = false;
        if (password_verify($password, $dbHash)) {
            $ok = true;
        } elseif (md5($password) === $dbHash) {
            // legacy case: if db stored md5, accept it
            $ok = true;
            // (Optionally re-hash to password_hash and update DB)
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $conn->prepare("UPDATE EventData SET password = ? WHERE ID = ?");
            $upd->bind_param("si", $newHash, $user['ID']);
            $upd->execute();
            $upd->close();
        }

        if ($ok) {
            // Save session data
            $_SESSION['email'] = $user['email'];
            $_SESSION['firstName'] = $user['firstName'];
            $_SESSION['lastName'] = $user['Lastname'];
            $_SESSION['role'] = $user['role'];

            // Admin redirect
            if ($user['email'] === 'chitteshdharshan14@gmail.com') {
                header("Location: homepage.php");
            } else {
                header("Location: ai.html");
            }
            exit();
        } else {
            $error = "Invalid email or password!";
        }
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
  <div class="container">
    <h2 class="form-title">Login</h2>
    <form method="POST">
      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder=" " required>
        <label>Email</label>
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder=" " required>
        <label>Password</label>
      </div>

      <button type="submit" class="btn">Login</button>

      <p class="or">or</p>
      <div class="links">
        <p>Don’t have an account?</p>
        <a href="register.php">Register</a>
      </div>

      <?php if (isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
    </form>
  </div>
</body>
</html>
