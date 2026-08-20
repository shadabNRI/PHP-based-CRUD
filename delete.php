<?php
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    include("connect.php");
    $sql = "DELETE FROM books WHERE id =$id";
    if(mysqli_query($conn,$sql)){
        session_start();
        $_SESSION["Update"] = "book Delete succesfully";
        header("location:index.php");
    }
}
?>