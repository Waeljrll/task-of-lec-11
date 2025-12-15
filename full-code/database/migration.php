<?php 




$conn =  mysqli_connect("localhost","root","");

if(!$conn){
    echo "connect error " . mysqli_connect_error();
}

// ensure the database exists and select it
$sql_create_db = "CREATE DATABASE IF NOT EXISTS `todoapp`";
mysqli_query($conn, $sql_create_db);
mysqli_select_db($conn, 'todoapp');





$sql = "CREATE TABLE `users` ( 
    id INT PRIMARY KEY AUTO_INCREMENT , 
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE
    
) ";

mysqli_query($conn,$sql);

$sql = "CREATE TABLE IF NOT EXISTS tasks(
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL,
    `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    

) ";

// to make a query 
mysqli_query($conn,$sql);



mysqli_close($conn);

