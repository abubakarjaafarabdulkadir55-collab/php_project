<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Manifest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Welcome, Admin</h2>
  <a href="logout.php">Logout</a><br><br>

  <!-- Manifest Form -->
  <form method="POST">
    <select name="bus_id" required>
      
      <?php
        $bus_result = $conn->query("SELECT * FROM buses");
        while ($row = $bus_result->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['bus_name']}</option>";
        }
      ?>
    </select><br><br>

    <input type="text" name="driver_name" placeholder="Driver Name" required><br><br>
    <input type="text" name="passenger_name" placeholder="Passenger Name" required><br><br>
    <select name="gender" required>
      <option>Male</option>
      <option>Female</option>
    </select><br><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br><br>
    <input type="text" name="emergency_contact" placeholder="Emergency Contact" required><br><br>
    <input type="text" name="from_location" placeholder="From" required><br><br>
    <input type="text" name="to_location" placeholder="To" required><br><br>
    <input type="date" name="trip_date" required><br><br>

    <button type="submit" name="add_manifest">Add Manifest</button>
  </form>

  <!-- Handle form submit -->
  <?php
  if (isset($_POST['add_manifest'])) {
    $stmt = $conn->prepare("INSERT INTO manifests (bus_id, driver_name, passenger_name, gender, phone, emergency_contact, from_location, to_location, trip_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "issssssss",
        $_POST['bus_id'],
        $_POST['driver_name'],
        $_POST['passenger_name'],
        $_POST['gender'],
        $_POST['phone'],
        $_POST['emergency_contact'],
        $_POST['from_location'],
        $_POST['to_location'],
        $_POST['trip_date']
    );
    $stmt->execute();
    echo "<p>✅ Manifest added!</p>";
  }
  ?>

  <!-- Show All Manifests -->
  <h3>All Manifests</h3>
  <table border="1" cellpadding="6">
    <tr>
      <th>ID</th>
      <th>Bus</th>
      <th>Driver</th>
      <th>Passenger</th>
      <th>From</th>
      <th>To</th>
      <th>Date</th>
      <th>Delete</th>
    </tr>
    <?php
    $sql = "SELECT m.*, b.bus_name FROM manifests m JOIN buses b ON m.bus_id = b.id";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['bus_name']}</td>
              <td>{$row['driver_name']}</td>
              <td>{$row['passenger_name']}</td>
              <td>{$row['from_location']}</td>
              <td>{$row['to_location']}</td>
              <td>{$row['trip_date']}</td>
              <td><a href='delete.php?id={$row['id']}' onclick=\"return confirm('Delete this manifest?')\">Delete</a></td>
            </tr>";
    }
    ?>
  </table>
</body>
</html>
