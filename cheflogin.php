<?php
 
  $DB_Name = "id8271767_recipesdiry";
$DB_HOST = "localhost";
$DB_USER = "id8271767_zubairtipu";
$PASS = "zubair";

$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);

$username= $_POST["username"];
$password= $_POST["password"];


$sql = "SELECT * FROM chefregistion WHERE username = '$username' AND password ='$password'";

$result = mysqli_query($conn,$sql);
if (!$result) {
    printf("Error: %s\n", mysqli_error($conn));
    exit();
}
$check = mysqli_fetch_array($result);
if(isset($check)){
    echo "success";
}else{
    echo "Incorrect User Name or Password";
}
?>