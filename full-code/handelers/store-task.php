<?php 
session_start();
$errors = [];
$conn = mysqli_connect("localhost","root","","todoapp");
if(!$conn){
    echo "connect error " . mysqli_connect_error();
}

if($_SERVER['REQUEST_METHOD']  == "POST" && isset($_POST['title'])){

    $title = trim(htmlspecialchars(htmlentities($_POST['title'])));
    $is_completed = isset($_POST['is_completed']) ? 1 : 0;

    // echo $title;

    if(strlen($title) < 3){
        $_SESSION['errors'] = "title of task must be greater than 3 chars "; 
    }


    if(empty($_SESSION['errors'])){
        $sql = "INSERT INTO `tasks`(`title`, `is_completed`) VALUES('$title', $is_completed)";
        $result = mysqli_query($conn,$sql);
        // echo mysqli_affected_rows($conn);
        if(mysqli_affected_rows($conn) == 1){
            $_SESSION['success'] = "data inserted succefully";
        }
    }
    


    // redirection 
    header("location:../index.php");

}