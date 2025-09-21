<?php

class Constant{
		$DB_Name = "id8271767_recipesdiry";
		$DB_HOST = "localhost";
		$DB_USER = "id8271767_zubairtipu";
		$PASS = "zubair";

		static $SQL_SELECT_ALL="select * form chefprofiles ";

}

class Spirituality
		{
			public function connect()
			{
				$con=new mysqli(Constant::$DB_Name,Constant::$DB_USER,Constant::$DB_HOST,Constant::$PASS);
				if ($con->connect_error) {
					
					return null;
				}else{
					return $con;
				}
			}
			public function insert()
			{
				$con=$this->connect();
				if ($con !=null) {
					//get image name
					$image_name =$_FILES['image']['name'];
					//get text
					 $recipe_name = mysqli_real_escape_string($con,$_POST["recipe_name"]) ;
  					$chef_name =mysqli_real_escape_string($con,$_POST["chef_name"]);
 				    $email =mysqli_real_escape_string($con,$_POST["email"]);
                    $date_of_birth=mysqli_real_escape_string($con,$_POST["date_of_birth"]);
                    $skill =mysqli_real_escape_string($con,$_POST["skill"]);
                    $experince =mysqli_real_escape_string($con,$_POST["experince"]);
                    $education =mysqli_real_escape_string($con,$_POST["education"]);
                    //image file directory
  					$target ="image/".basename($image_name);
  					
  					$sql = "insert into chefprofiles (chef_image_url,name,email,date_of_birth,skills,experince,education,image) values('$image_name','$name','$email','$date_of_birth','$skills',
 					 '$experince','$education')";
 					 try{	
 					 	 $result=$con->query($sql);

 					 		if ($result) {
 					 			if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
 					 				print(json_encode(array("message"=>"Success")));
 					 			}else
 					 			{
 					 				print(json_encode(array("message"=>"save but unable to move Image to Appropriate folder")));
 					 			}
 					 			
 					 		}else{
 					 			print(json_encode(array("message"=>"upload image is failed")));
 					 		}
 					 		echo->close();

 					 }catch(Expection $e){
 					 	print(json_encode(array("message"=>"Error php expection :can not save to mysql.".$e->message())));
 					 	echo->close();
 					 }

				}else{
					print(json_encode(array("message"=>"Error php expection :can not save to mysql.")));
				}
			}

		public function select(){
				$con=$this->connect();
				if ($con !=null) {
					$result = $con->query(Constant::$SQL_SELECT_ALL);
					if ($result->num_rows >0) {
						$spirtual_name=array();
						while ($row=$result->fetch_array()) {
							array_push($spirtual_name,array("chef_profile_id"=>$row['chef_profile_id'],"chef_name"=>['chef_name'],"email"=>['email'],
								"date_of_birth"=>['date_of_birth'],"skills"=>['skills'],"experince"=>['experince'],"education"=>['education'],"image_url"=>['image_url']));
						}
						print(json_encode(array_reverse($spirtual_name)));
					}else{

					}
					$con->close();
				}else{
					print(json_encode(array("php Expection:Can't connect to MYSQL. NULL Connection. ")));
				}

		}		
		public function handleRequest(){
			if (isset($_POST['chef_name'])) {
				$this->insert();
			}else{
				$this->select();

			}

		}
}
		$spirituality = new Spirituality();
		$spirituality->handleRequest();






  ?>