<?php
  
    $DB_Name = "id8271767_recipesdiry";
	$DB_HOST = "localhost";
	$DB_USER = "id8271767_zubairtipu";
	$PASS = "zubair";

	$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);
	if (mysqli_connect_errno()) {
		die('Unablen to connect to database'.mysqli_connect_error());
	}
	$stmt =$conn->prepare("SELECT recipe_id,recipe_name,preparation_time,cooking_time,serves,ingredients,method,image FROM chefrecipes;");

	$stmt->execute();

	$stmt->$stmt->bind_result($recipe_id,$recipe_name,$preparation_time,$cooking_time,$serves,$ingredients,$method,$image);
	$product = array();

	 while($stmt->fetch()){
 	$temp = array();
	 $temp['recipe_id'] = $id; 
 	$temp['recipe_name'] = $recipe_name;
 		$temp['preparaption_time'] = $preparation_time;
 	$temp['cooking_time'] = $cooking_time;
 	$temp['serves'] = $serves;
 	$temp['ingredients'] = $ingredients;
 	$temp['method'] = $method;
 	$temp['image'] = $image; 
 	array_push($product, $temp);
 } 
 echo json_encode($product);

?>