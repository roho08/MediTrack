

<?php
	$name = $_POST['name'];
	$number = $_POST['number'];
	$email = $_POST['email'];
	$health = $_POST['health'];
	$doctor = $_POST['doctor'];
	$date = $_POST['date'];

	// Database connection
	$con= new mysqli('localhost','root','','connect');
	if($con->connect_error){
		echo "$con->connect_error";
		die("Connection Failed : " .$con->connect_error);
	} else {
		$stmt = $con->prepare("insert into hospital(name, number, email, health, doctor, date) values (?, ?, ?, ?, ?, ?)");
		$stmt->bind_param("sissss", $name, $number, $email, $health, $doctor, $date);
		$execval = $stmt->execute();
		echo $execval;
		echo "Registration successfully...";
		$stmt->close();
		$con->close();
	}
?>