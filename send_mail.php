<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
include 'connect.php';
session_start();

// ✅ Allow only admin to send mails
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'chitteshdharshan14@gmail.com') {
    die("Unauthorized access!");
}

$eventName = $_POST['event_name'] ?? '';
$eventDetails = $_POST['event_details'] ?? '';

if (empty($eventName) || empty($eventDetails)) {
    die("Please enter event name and details!");
}

// ✅ Fetch all users with names and roles
$query = "SELECT firstName, Lastname, email, role FROM EventData";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    try {
        while ($row = $result->fetch_assoc()) {
            $userEmail = $row['email'];
            $fullName = $row['firstName'] . " " . $row['Lastname'];
            $userRole = $row['role'];

            // Initialize PHPMailer each time for separate mail
            $mail = new PHPMailer(true);

            // ✅ SMTP server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'chitteshdharshan14@gmail.com'; // your Gmail
            $mail->Password   = 'trwn delz qywp izzy'; // your Gmail App password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('chitteshdharshan14@gmail.com', 'Admin - Event Updates');
            $mail->addAddress($userEmail, $fullName);

            // ✅ HTML email content
            $mail->isHTML(true);
            $mail->Subject = "New Event: " . $eventName;
            $mail->Body    = "
                <p>Hello <b>{$fullName}</b>,</p>
                <p>Your role in our system is: <b>{$userRole}</b>.</p>
                <hr>
                <h3>{$eventName}</h3>
                <p>{$eventDetails}</p>
                <br>
                <p><b>From Admin</b></p>
            ";

            $mail->send();
        }

        echo "<script>alert('Personalized event mail sent successfully to all users!'); window.location='homepage.php';</script>";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "No users found in the database!";
}
?>
