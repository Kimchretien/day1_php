<?php
session_start();
include 'connexion.php';
if(isset($_POST['form'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    $query="UPDATE admins SET password='$password' WHERE username='$username'";
    $result=mysqli_query($cnx,$query);
}
?>
