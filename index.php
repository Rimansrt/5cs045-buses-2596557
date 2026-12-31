<?php
require __DIR__ .'/connect.php';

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