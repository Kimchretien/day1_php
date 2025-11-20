<?php
session_start();
include 'connexion.php';

if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    $query="SELECT * FROM admins WHERE username='$username' and password='$password'";
    $result=mysqli_query($cnx,$query);


    if(mysqli_num_rows($result)==1){
        $_SESSION['username']=$username;
        header("Location: dashboard.php");
        exit();

    }else{
        $error="Nom d'utilisateur ou password incorrect!!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <p>Connexion</p>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        Nom d'utilisateur:<input type="text" name="username">
        Mot de passe:         <input type="text" name="password">
        <input type="submit" name="login" value="se connecter">

    </form>
</body>
</html>
