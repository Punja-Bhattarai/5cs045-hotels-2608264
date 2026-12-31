
<?php
require_once 'connect.php';





$sql = "SELECT * FROM exam_hotels "; 
  
$stmt = $pdo->query($sql);
$records = $stmt->fetchAll();
?>
<?php
require_once 'connect.php';


if (isset($_POST['add'])) {

  
    $name = trim($_POST['hotel_name']);
    $price = $_POST['price'];
   

    $sql = "INSERT INTO exam_hotels (hotel_name, price,)
            VALUES (?, ?,?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $price]);
    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hotel management</title>
</head>
<link rel="stylesheet" type="text/css" href="style.css">
<body>
<h1>Hotels</h1>

<h2>Want to add hotel record? </h2>


<form action="add.php" method="POST">

    <label>Add hotel </label>

    <input type="text" name="hotel_name" required>
    <p>
<div>
    <label>Price</label>

    <input type="number" name="price" required>

    <button type="submit" name="add">
        Add Record
    </button>

</form>


<table>

    <tr>
        <th>id</th>
        <th>hotel_name</th>
        <th>price</th>
        <th>city name</th>
    </tr>

    <?php foreach ($records as $record) { ?>

    <tr>
        <!-- id = MySQL column name -->
        <td><?php echo $record['hotel_id']; ?></td>
         <td><?php echo htmlspecialchars($record['hotel_name']); ?></td>
        <td><?php echo htmlspecialchars($record['price']); ?></td>
         <td><?php echo htmlspecialchars($record['city_name']); ?></td>
      
      <td> 
 	
     <?php } ?>


</body>
</html>