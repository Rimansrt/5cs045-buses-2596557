
<?php 
require __DIR__ .'/connect.php';

try {
	if (isset($_POST['submit'])) {
		$Name = $_POST['name'];
		$Seats = $_POST['seats'];
		$city = $_POST['city'];
		  $sql = "INSERT INTO exam_buses (bus_name, seats, city_id)
		  VALUES (?,?,?)";
		  $stmt = $pdo->prepare($sql);
		  $stmt -> execute([$Name,$Seats,$city]);
		  // echo "New record created successfully";
		  header('Location: index.php');
		  exit();
	}

} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$pdo = null;
 ?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Adding bus data</title>
</head>
<body>
	<h1>Buses</h1>
	<form method="post">
		<table>
			<tr>
				<td>bus_name</td>
				<td><input type="text" name="name"></td>
			</tr>
			<tr>
				<td>seats</td>
				<td><input type="number" name="seats"></td>
			</tr>
			<tr>
				<td>city_id</td>
				<td><input type="number" name="city"></td>
			</tr>
		</table>
		<button type="submit" name="submit">ADD</button>
	</form>
</body>
</html>