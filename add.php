<?php
require "connect.php";
try {
  $sql = "INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?, ?, ?)";
  // Prepare the SQL query template
  $stmt = $conn->prepare($sql);
  // Execute with values
  $stmt->execute(['$hotel_name', '$price', '$city_id']);
  echo "New records created successfully";
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$stmt = null;
$conn = null;


?>
<!doctype html>
<html>
<head>
  <title>exam-hotels</title>
  <link rel="stylesheet"  href="style.css">
</head>
<body>
  <h1> Add Hotel </h1>
  <form method = "POST">
    <label>Hotel Name:</label>
    <input type = "text" name = "hotel_name">
    <label>Price:</label>
    <input type = "number" name ="price">
    <label>City_Id:</label>
    <input type ="number" name ="city_id">
    <button type ="submit">Submit</button>
   </form>
   <a href ="index.php">Back</a>

</body>
</html>