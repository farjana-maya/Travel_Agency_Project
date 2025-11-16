<?php

try 
{
	$conn = new PDO("mysql:host=localhost;dbname=travel_agency","root","");
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	$password = password_hash('admin123', PASSWORD_DEFAULT);

	$sql = "INSERT INTO users (user_name, user_email, user_pass, status, tokenCode, user_type, is_active) VALUES (:uname, :email, :pass, 'active','','admin',1)";

	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':uname' => 'admin',
		':email' => 'admin@gmail.com',
		':pass' => $password
	]);

	echo "Admin user created successfully";
} 
catch (PDOException $e) 
{
	echo "DB Error:".$e->getMessage();
}

?>