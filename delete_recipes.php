<?php 

header("Content-Type: application/json; charset=UTF-8");

 $DB_Name = "id8271767_recipesdiry";
    $DB_HOST = "localhost";
    $DB_USER = "id8271767_zubairtipu";
    $PASS = "zubair";

    $conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);

$key = $_POST['key'];
$id      = $_POST['id'];
$image = $_POST['image'];

if ( $key == "delete" ){

    $query = "DELETE FROM chefrecipes WHERE id='$id' ";

        if ( mysqli_query($conn, $query) ){

            $iparr = split ("/", $image);
            $picture_split = $iparr[5];

            if ( unlink("recipeimg/".$picture_split) ){

                $result["value"] = "1";
                $result["message"] = "Success!";

                echo json_encode($result);
                mysqli_close($conn);

            } else {
            
                $response["value"] = "0";
                $response["message"] = "Error to delete a image! ".mysqli_error($conn);
                echo json_encode($response);
    
                mysqli_close($conn);
            }

        } 
        else {

            $response["value"] = "0";
            $response["message"] = "Error! ".mysqli_error($conn);
            echo json_encode($response);

            mysqli_close($conn);
        }

} else {
    $response["value"] = "0";
    $response["message"] = "Error! ".mysqli_error($conn);
    echo json_encode($response);

    mysqli_close($conn);
}

?>