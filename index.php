<?php 

require __DIR__ . '/connect.php';

try {

	$sql = "SELECT exam_hotels.hotel_name, exam_hotels.price, exam_cities.city_name FROM exam_hotels 
	INNER JOIN exam_cities ON exam_hotels.city_id = exam_cities.city_id";
	$stmt = $pdo -> query($sql);	// direct execution of sql statment

	$hotels = $stmt -> fetchAll();	// Associative array


} catch (PDOException $err) {
	exit("Somethig went wrong. Please try again later!");	// Safer Message
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hotels and Cities</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

	<h1>Hotels</h1>

	<form action="add.php" method="POST">
		<label for="hotel_name">Hotel Name: </label>
		<input type="text" name="hotel_name" class="input" placeholder="Hotel Name">

		<label for="Price">Price: </label>
		<input type="number" name="price" class="input" placeholder="Price">

		<label for="city_id">City ID: </label>
		<input type="number" name="city_id" class="input" placeholder="City Id">

		<input type="submit" value="Add hotel" class="submit">
	</form>

	<div class="datas">
		<h2>Hotels with Price and Located cities</h2>
		<center>
			<table title="Hotels" class="table" cellpadding="8px">
				<tr>
					<th colspan="3">Hotels</th>
				</tr>
				<tr>
					<th>Hotel Name</th>
					<th>Price</th>
					<th>City Name</th>
				</tr>
				<?php foreach ($hotels as $hotel): ?>
					<tr>
						<td><?= htmlspecialchars($hotel['hotel_name']);?></td>
						<td><?= htmlspecialchars($hotel['city_name']);?></td>
						<td><?= htmlspecialchars($hotel['price']);?></td>
					</tr>
				<?php  endforeach; ?>
			</table>
		</center>
	</div>


</body>
</html>