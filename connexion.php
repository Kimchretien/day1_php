<?php
$cnx=mysqli_connect("localhost","root","","gestion_evenements");
if(!$cnx){
    die("Erreur" .mysqli_connect_error());
}
echo "Connexion reussie a la base de donnee!!";
?>