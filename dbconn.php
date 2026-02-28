<?php
     function dbConn(){
     	$serverName = 'localhost';
     	$username = 'root';
     	$password = '';
     	$database = 'collegeproject';
     	$port = 3307;

     	$conn = new mysqli($serverName, $username, $password, $database, $port);

     	if($conn->connect_error){
     		echo "Oops database not connected" . $conn->connect_error;
     	}

     	return $conn;
     }


?>