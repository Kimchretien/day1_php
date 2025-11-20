<?php
session_start();
include 'connexion.php';
if(isset($_POST['form'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    $query="INSERT INTO admins (username,password) VALUES ('$username', '$password')";
    $result=mysqli_query($cnx,$query);
}
?>