<?php 

require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	try {

		// Accessing the value from the form
		$hotel_name = $_POST['hotel_name'];
		$price = $_POST['price'];
		$city_id = $_POST['city_id'];

		// Inserting the data into table
		$sql = "INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?, ?, ?)";
		$stmt = $pdo -> prepare($sql); // Avoid Sql injection
		$stmt -> execute([$hotel_name, $price, $city_id]);

	} catch (PDOException $err) {
		// echo $err -> getMessage();
		exit("Something is Wrong. Please try again later!");		// Safer error thrown
	}

	header("Location: index.php");
}

?>