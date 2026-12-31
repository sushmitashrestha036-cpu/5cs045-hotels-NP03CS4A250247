<?php
require "connect.php";

try {
  $sql = "SELECT hotel_name,price,city_name
          FROM exam_hotels
          LEFT JOIN exam_cities
          ON exam_hotels.city_id = exam_cities.city_id;";
  // Execute the SQL query
  $result = $conn->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>hotel_name</th><th>price</th><th>city_name</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['hotel_name'] . "</td>";
      echo "<td>" . $row['price'] . "</td>";
      echo "<td>" . $row['city_name'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$conn = null;
?>
<!doctype html>
<html>
<head>
  <title>exam-hotels</title>
  <link rel="stylesheet"  href="style.css">
</head>
<body>
  <h1> Hotels</h1>
    <a href ="add.php">Add new hotel</a>
</body>
</html>