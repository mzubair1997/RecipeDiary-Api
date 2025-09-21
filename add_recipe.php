<?php


   $DB_Name = "id8271767_recipesdiry";
	$DB_HOST = "localhost";
	$DB_USER = "id8271767_zubairtipu";
	$PASS = "zubair";

	$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);
$key = $_POST['key'];

$recipe_name = $_POST['recipe_name'];
$preparation_time = $_POST['preparation_time'];
$cooking_time      = $_POST['cooking_time'];
$serves            = $_POST['serves'];
$ingredients      = $_POST['ingredients'];
$method          = $_POST['method'];
$image           = $_POST['image'];

if ( $key == "insert" ){

    $query = "INSERT INTO chefrecipes (recipe_name,preparation_time,cooking_time,serves,ingredients,method)
    VALUES ('$recipe_name', '$preparation_time', '$cooking_time', '$serves', '$ingredients','method') ";

        if ( mysqli_query($conn, $query) ){

            if ($image == null) {

                $finalPath = "recipeimg/$recipe_name.jpg"; 
                $result["value"] = "1";
                $result["message"] = "Success";
    
                echo json_encode($result);
                mysqli_close($conn);

            } else {

                $id = mysqli_insert_id($conn);
                $path = "recipeimg/$recipe_name.jpg";
                $finalPath = "/recipeimg/".$path;

                $insert_picture = "UPDATE chefrecipes SET image='$finalPath' WHERE id='$id' ";
            
                if (mysqli_query($conn, $insert_picture)) {
            
                    if ( file_put_contents( $path, base64_decode($image) ) ) {
                        
                        $result["value"] = "1";
                        $result["message"] = "Success!";
            
                        echo json_encode($result);
                        mysqli_close($conn);
            
                    } else {
                        
                        $response["value"] = "0";
                        $response["message"] = "Error! ".mysqli_error($conn);
                        echo json_encode($response);

                        mysqli_close($conn);
                    }

                }
            }

        } 
        else {
            $response["value"] = "0";
            $response["message"] = "Error! ".mysqli_error($conn);
            echo json_encode($response);

            mysqli_close($conn);
        }
}
?>