<?php 

$DB_Name = "id8271767_recipesdiry";
$DB_HOST = "localhost";
$DB_USER = "id8271767_zubairtipu";
$PASS = "zubair";

$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);

if ($conn) {
  $image = $_POST["image"];
  $recipe_name =$_POST["recipe_name"];
  $preparation_time =$_POST["preparation_time"];
  $cooking_time=$_POST["cooking_time"];
  $serves =$_POST["serves"];
  $ingredients =$_POST["ingredients"];
  $method =$_POST["method"];

  $sql = "insert into chefrecipes(recipe_name,pretaration_time,cooking_time,serves,ingredients,method) values('$recipe_name','$preparation_time',
  '$cooking_time','$serves',
  '$ingredients','$method')";
  $upload_path="uploads/$recipe_name.jpg";

  if (mysqli_query($conn,$sql)) {
    file_put_contents($upload_path, base64_decode($image));
    echo json_encode(array('response'=>'image uploaded successfull'));
  }else{
    echo json_encode(array('response'=>'Image upload failed'));
  }
}else{
  echo json_encode(array('response'=>'Image upload failed'));
}
  mysql_close($conn);

 ?>