<?php 
 $DB_Name = "id8271767_recipesdiry";
$DB_HOST = "localhost";
$DB_USER = "id8271767_zubairtipu";
$PASS = "zubair";

$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);


 if (mysqli_connect_errno()) {
 echo "Failed to connect to MySQL: " . mysqli_connect_error();
 die();
 }
 

 $stmt = $conn->prepare("SELECT id,chef_name,image FROM chefprofile;");
 
 //executing the query 
 $stmt->execute();
 
 //binding results to the query 
 $stmt->bind_result($id, $chef_name);
 
 $products = array(); 
 
 //traversing through all the result 
 while($stmt->fetch()){
 $temp = array();
 $temp['id'] = $id; 
 $temp['chef_name'] = $chef_name;
 $temp['chef_name'] = $chef_name; 
 array_push($products, $temp);
 }
 
 //displaying the result in json format 
 echo json_encode($products);
 ?>