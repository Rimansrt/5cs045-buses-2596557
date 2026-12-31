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

try {
  $sql = "SELECT exam_buses.*,exam_cities.city_name FROM exam_buses INNER JOIN exam_cities ON exam_buses.city_ID = exam_cities.city_ID";
  $result = $pdo->query($sql);
  $row = $result->fetchAll();

} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$pdo = null;

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Index</title>
	<link rel="stylesheet" type="text/css" href="style.css">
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
	<table border="1" cellpadding="10px">
		<tr>
			<th>bus_name</th>
			<th>seats</th>
			<th>city_name</th>
		</tr>
		<?php foreach ($row as $rows):?>
		<tr>
			<td><?= htmlspecialchars($rows['bus_name']); ?></td>
			<td><?= htmlspecialchars($rows['seats']); ?></td>
			<td><?= htmlspecialchars($rows['city_name']); ?></td>
		</tr>

<?php endforeach; ?>
	</table>
</body>
</html>