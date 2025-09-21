<?php
		
				$DB_Name = "id8271767_recipesdiry";
				$DB_HOST = "localhost";
				$DB_USER = "id8271767_zubairtipu";
				$PASS = "zubair";

				$conn = new mysqli($DB_HOST,$DB_USER,$PASS,$DB_Name);
		
				$SQL_SELECT_ALL="select * form chefprofile"


		       if ($conn){
							$result = $conn->query($SQL_SELECT_ALL);
							if ($result->num_rows >0) {
							$spirtual_name=array();
							while ($row=$result->fetch_array()) {
								array_push($spirtual_name,array("chef_profile_id"=>$row['chef_profile_id'],"chef_name"=>['chef_name']
								,"image_url"=>['image_ur']));
						    }
						    print(json_encode(array_reverse($spirtual_name)));
					      }else{

					}
					$conn->close();
				}else{
					print(json_encode(array("php Expection:Can't connect to MYSQL. NULL Connection. ")));
				}


?>