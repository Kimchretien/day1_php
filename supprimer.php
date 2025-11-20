<?php
session_start();
include 'connexion.php';
if(isset($_POST['form'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    $query="DELETE FROM admins WHERE username='$username' AND password='$password'";
    $result=mysqli_query($cnx,$query);
}
?>
