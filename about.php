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
    <title>About Us | Philippine College GWA Calculator</title>
    <link rel="stylesheet" href="about.css" />
  </head>
  <body>

    <nav>
      <div class="logo">Philippine College</div>
      <ul>
        <?php if ($loggedIn): ?>
          <li><a href="home.php">Home</a></li>
          <li><a href="about.php" class="active">About Us</a></li>
          <li><a href="contact.php">Contact Us</a></li>
          <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
          <li><a href="index.php">Login</a></li>
          <li><a href="about.php" class="active">About Us</a></li>
          <li><a href="contact.php">Contact Us</a></li>
        <?php endif; ?>
      </ul>
    </nav>

    <div class="content">
      <h1>About Us</h1>
      <?php if ($loggedIn): ?>
        <p>Welcome, <strong><?php echo htmlspecialchars($fullName); ?></strong>!</p>
      <?php endif; ?>
      <p>
        The <strong>Philippine College GWA Calculator</strong> is a simple academic tool 
        designed to help students easily compute their General Weighted Average (GWA).
      </p>
      <p>
        Our goal is to provide a user-friendly and accurate platform that allows students 
        to calculate and monitor their academic performance in a few clicks. This helps 
        students make informed decisions about their studies and progress.
      </p>
    </div>

    <footer>
      © 2025 Philippine College | All Rights Reserved
    </footer>

  </body>
  </html>
