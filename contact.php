<?php
session_start();
include 'db_connect.php';

$fullName = '';
$loggedIn = false;

if (isset($_SESSION['email'])) {
    $loggedIn = true;
    $email = $_SESSION['email'];
    $result = $conn->query("SELECT firstName, lastName FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fullName = $row['firstName'] . ' ' . $row['lastName'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us | Philippine College GWA Calculator</title>
  <link rel="stylesheet" href="contact.css" />
</head>
<body>

  <nav>
    <div class="logo">Philippine College</div>
    <ul>
      <?php if ($loggedIn): ?>
        <li><a href="home.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php" class="active">Contact Us</a></li>
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="index.php">Login</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php" class="active">Contact Us</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="content">
    <h1>Contact Us</h1>
    <?php if ($loggedIn): ?>
      <p>Welcome, <strong><?php echo htmlspecialchars($fullName); ?></strong>!</p>
    <?php endif; ?>
    <p>
      Have questions or feedback? We’d love to hear from you!
    </p>

    <div class="contact-info">
      <p>Email: <strong>support@philippinecollege.edu</strong></p>
      <p>Phone: <strong>(+63) 912-345-6789</strong></p>
      <p>Address: <strong>123 Academic Avenue, Quezon City, Philippines</strong></p>
    </div>
  </div>

  <footer>
    © 2025 Philippine College | All Rights Reserved
  </footer>

</body>
</html>
