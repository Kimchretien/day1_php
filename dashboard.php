<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location :login_admin");
    exit();
}
include_once ('connexion.php');
$query="SELECT * FROM evenements ORDER BY date_event DESC";
$result=mysqli_query($cnx,$query);
?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau</title>
</head>
<body>
    <h2>Bienvenue </h2>
    <h3>Liste des événements :</h3>
 <table>
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Date</th>
        <th>Description</th>
    </tr>
    <?php while($rows=mysqli_fetch_assoc($result)){;?>
    <tr>
        <td><?php echo $rows['id']; ?></td>
        <td><?php echo $rows['titre']; ?></td>
        <td><?php echo $rows['date_event']; ?></td>
        <td><?php echo $rows['description']; ?></td>


    </tr>
     <?php } ?>
 </table>   
</body>
</html>