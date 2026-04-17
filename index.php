<?php
include 'config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Equipment List - StageKit</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
 <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">

  <!-- NAVBAR -->
  <div class="topbar">
    <div class="left-links">
        <img class="navb-img" src="logoo.png">
        <a href="about.php" class="brand">StageKit</a>
        <a href="index.php" class="active">Equipment</a>
        <a href="add.php">Add Equipment</a>
      

    </div>
    <div class="right-links">
        <a href="about.php">About</a>
    </div>
</div>


  <!-- HERO -->
<div class="hero enhanced-hero">
    <div class="hero-icon"><img src="logoo.png" alt=""></div>
    <h1>Manage Your Inventory</h1>
    <p class="lead">All your inventory gadgets</p>
</div>


  <!-- TABLE -->
<?php
  // fetch all equipment
  $sql = "SELECT * FROM equipment ORDER BY id DESC";
  $result = mysqli_query($conn, $sql);

  if (!$result) {
      echo "<div class='message error'>Database error: " . htmlspecialchars(mysqli_error($conn)) . "</div>";
  } else {
   
    if (mysqli_num_rows($result) === 0) {

    echo "<div class='empty-state'>";
    echo "  <div class='empty-title'>No equipment yet</div>";
    echo "  <div class='empty-text'>Your equipment list is empty. Add items to start managing inventory.</div>";
    echo "</div>";

// }

      } else {
          echo "<table class='equip-table'>";
          echo "<thead>";
          echo "<tr>";
          echo "<th>ID</th>";
          echo "<th>Name</th>";
          echo "<th>Category</th>";
          echo "<th>Subcategory</th>";
          echo "<th>Details</th>";
          echo "<th>Qty</th>";
          echo "<th>Unit</th>";
          echo "<th>Condition</th>";
          echo "<th>Remarks</th>";
          echo "<th>Actions</th>";
          echo "</tr>";
          echo "</thead>";

          echo "<tbody>";
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>" . (int)$row['id'] . "</td>";
              echo "<td>" . htmlspecialchars($row['name']) . "</td>";
              echo "<td>" . htmlspecialchars($row['category']) . "</td>";
              echo "<td>" . htmlspecialchars($row['subcategory']) . "</td>";
              echo "<td>" . nl2br(htmlspecialchars($row['details'])) . "</td>";
              echo "<td>" . (int)$row['quantity'] . "</td>";
              echo "<td>" . htmlspecialchars($row['unit']) . "</td>";
              echo "<td>" . htmlspecialchars($row['item_condition']) . "</td>";
              echo "<td>" . nl2br(htmlspecialchars($row['remarks'])) . "</td>";

              echo "<td class='action-buttons'>";
              echo "<a class='button edit-btn' href='edit.php?id=" . (int)$row['id'] . "'>Edit</a>";
              echo "<form method='post' action='delete.php' class='inline-form' onsubmit=\"return confirm('Delete this item?');\">";
              echo "<input type='hidden' name='id' value='" . (int)$row['id'] . "'>";
              echo "<button type='submit' class='button delete-btn'>Delete</button>";
              echo "</form>";
              echo "</td>";

              echo "</tr>";
          }
          echo "</tbody>";
          echo "</table>";
      }
  }
  mysqli_close($conn);
?>


</div>




</body>
</html>
