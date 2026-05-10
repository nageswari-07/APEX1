<?php
include "db_connect.php";

$sql = "SELECT * FROM contacts ORDER BY id DESC";
$result = mysqli_query($connection, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saved Contacts</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <main class="section">
    <div class="section-heading">
      <p class="eyebrow">Database Records</p>
      <h1>Saved Contacts</h1>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Topic</th>
            <th>Method</th>
            <th>Message</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                  echo "<tr>";
                  echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                  echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                  echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                  echo "<td>" . htmlspecialchars($row["phone"]) . "</td>";
                  echo "<td>" . htmlspecialchars($row["topic"]) . "</td>";
                  echo "<td>" . htmlspecialchars($row["contact_method"]) . "</td>";
                  echo "<td>" . htmlspecialchars($row["message"]) . "</td>";
                  echo "<td>" . htmlspecialchars($row["created_at"]) . "</td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='8'>No contacts saved yet.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <p>
      <a class="button primary" href="../index.html#contact">Back to Contact Form</a>
    </p>
  </main>
</body>
</html>
<?php
mysqli_close($connection);
?>
