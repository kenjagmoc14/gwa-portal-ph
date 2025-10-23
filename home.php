<?php
session_start();
include 'db_connect.php';

// Redirect to login if not logged in
if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}

// Fetch user full name
$email = $_SESSION['email'];
$query = "SELECT firstName, lastName FROM users WHERE email='$email'";
$result = $conn->query($query);

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $fullName = $row['firstName'] . ' ' . $row['lastName'];
} else {
    $fullName = "User";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home | Philippine College GWA Calculator</title>
  <link rel="stylesheet" href="home.css">
</head>
<body>

  <nav>
    <div class="logo">Philippine College</div>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="contact.php">Contact Us</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <div style="text-align:center; margin-top: 20px;">
    <p>Hello, <?php echo htmlspecialchars($fullName); ?>!</p>
  </div>

  <div class="container">
    <h2> Philippine College GWA Calculator</h2>
    <table id="subjects-table">
      <tr><th>Subject</th><th>Final Grade (%)</th><th>Units</th><th>Action</th></tr>
      <tr>
        <td><input type="text" placeholder="Subject Name"></td>
        <td><input type="number" placeholder="0-100"></td>
        <td><input type="number" value="3"></td>
        <td><button class="remove-btn" onclick="removeRow(this)">Remove</button></td>
      </tr>
    </table>

    <div class="buttons">
      <button class="add-btn" onclick="addRow()">+ Add Subject</button>
      <button class="calc-btn" onclick="calculateGWA()">Calculate GWA</button>
      <button class="reset-btn" onclick="resetCalculator()">Reset</button>
    </div>

    <div id="output" class="output"></div>
  </div>

  <footer>
    © 2025 Philippine College | All Rights Reserved
  </footer>

  <script>
    function gradeEquivalent(p) {
      if (p >= 97) return 1.0; if (p >= 94) return 1.25; if (p >= 91) return 1.5;
      if (p >= 88) return 1.75; if (p >= 85) return 2.0; if (p >= 82) return 2.25;
      if (p >= 79) return 2.5; if (p >= 76) return 2.75; if (p >= 75) return 3.0;
      return 5.0;
    }

    function addRow() {
      document.getElementById("subjects-table").insertRow().innerHTML =
        `<td><input type="text" placeholder="Subject Name"></td>
         <td><input type="number" placeholder="0-100"></td>
         <td><input type="number" value="3"></td>
         <td><button class="remove-btn" onclick="removeRow(this)">Remove</button></td>`;
    }

    function removeRow(btn) { btn.parentNode.parentNode.remove(); }

    function calculateGWA() {
      let rows = document.querySelectorAll("#subjects-table tr:not(:first-child)");
      let totalUnits = 0, weightedSum = 0;

      rows.forEach(r => {
        let score = parseFloat(r.cells[1].querySelector("input").value);
        let units = parseFloat(r.cells[2].querySelector("input").value);
        if (!isNaN(score) && !isNaN(units)) {
          weightedSum += gradeEquivalent(score) * units;
          totalUnits += units;
        }
      });

      document.getElementById("output").innerHTML = totalUnits
        ? `Your GWA is: <strong>${(weightedSum / totalUnits).toFixed(2)}</strong>`
        : "<span style='color:red;'> Please enter valid grades and units.</span>";
    }

    function resetCalculator() {
      let table = document.getElementById("subjects-table");
      while (table.rows.length > 1) table.deleteRow(1);
      addRow();
      document.getElementById("output").innerHTML = "";
    }
  </script>
</body>
</html>
