<?php
 
   $DB_Name = "id8271767_recipesdiry";
    $DB_HOST = "localhost";
    $DB_USER = "id8271767_zubairtipu";
    $PASS = "zubair";




$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);

    if ($_SERVER['REQUEST_METHOD']=='POST') {
        
    
    
    $username = $_POST["username"];
    $password = $_POST["password"];
    
    $sql= "SELECT * FROM user WHERE username='$username';

    $response = mysqli_query($conn,$sql);

    $result =array();
    $result['login']=array();

      if (mysqli_num_rows(response)===1) {
        
        $row =mysqli_fetch_assoc($response);

        if (password_verfiy($password,$row['password'])) {
            
            $index['username']=row['username'];
            $index['email'] = row['email'];

            array_push($result['login'], $index);
            $result['success'] ="1";
            $result['message'] = "success";
            echo json_encode($result);
            mysqli_close($conn);
        }else{
             $result['success'] ="0";
              $result['message'] = "error";
            echo json_encode($result);

            mysqli_close($conn);

        }
      }

    }
?>