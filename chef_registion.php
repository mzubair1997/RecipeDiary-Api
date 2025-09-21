<?php 

$DB_Name = "id8271767_recipesdiry";
$DB_HOST = "localhost";
$DB_USER = "id8271767_zubairtipu";
$PASS = "zubair";




$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);


if (!$conn) {
		echo "Error in connection";
	      
}else{
		echo "Connected successfully";

}


$username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $phone= $_POST["phone"];
    $gender= $_POST["gender"];
    $city= $_POST["city"]; 

$sql = "INSERT INTO chefregistion(username, email, password,phone,gender,city) VALUES ('$username', '$email', '$password', '$phone','$gender','$city')";

if (mysqli_query($conn, $sql)) {
      echo "New record created successfully";
} else {
      echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
mysqli_close($conn);


 ?>