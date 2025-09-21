<?php 

$DB_Name = "id8271767_recipesdiry";
$DB_HOST = "localhost";
$DB_USER = "id8271767_zubairtipu";
$PASS = "zubair";

$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);

if ($conn) {
  $image = $_POST["image"];
  $chef_name =$_POST["name"];
  $email =$_POST["email"];
  $date_of_birth)=$_POST["date_of_birth"];
  $skill =$_POST["skill"];
  $experince =$_POST["experince"];
  $eduction =$_POST["eduction"];
  
  $upload_path="uploads/$name.jpg";

  $sql = "insert into chefprofile (name,email,date_of_birth,skill,experince,eduction,image) values('$name','$email','$date_of_birth','$skill',
  '$experince','$eduction','$upload_path')";
 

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