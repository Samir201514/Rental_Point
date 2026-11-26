<?php
    $serverName = "localhost";
    $userName = "root";
    $password = "";
    $dbName = "rental_point";

    $conn = mysqli_connect($serverName, $userName, $password, $dbName);

    if(!$conn){
        die("Connection failed : " . mysqli_connect_error());
    }
    else{
        // echo "Connected successfully";
    }
?>