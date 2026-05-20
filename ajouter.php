<?php 
session_start();
include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $titre = $_POST['titre'] ?? '';
    $auteur = $_POST['auteur'] ?? '';
    $date = $_POST['date'] ?? '';

    $query = $pdo->prepare("insert into exercice(titre, auteur, date_creation) values(?, ?, ?)");
    $query->execute([$titre, $auteur, $date]);
    

}

$query2 = $pdo->prepare("select * from exercice");
$query2->execute();
$exercices = $query2->fetchAll();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        label { display:inline-block; width: 50px;}
    </style>
</head>
<body>
    <?php 
        if(isset($_SESSION['message'])) { 
            echo "<p>" . $_SESSION['message'] . "</p>"; 
            unset($_SESSION['message']); 
        } 
    ?>

    <?php
        // if(isset($_GET['message'])) {
        //     echo "<p>". $_GET['message'] . "</p>";
        // }
    ?>
    </p>
    <form action="#" method="POST">
        <fieldset>
            <legend>Lorem, ipsum dolor.</legend>
            <div>
                <label for="">Titre</label>
                <input type="text" name="titre">
            </div>
            <div>
                <label for="">auteur</label>
                <input type="text" name="auteur">
            </div>
            <div>
                <label for="">Date</label>
                <input type="date" name="date">
            </div>
            <input type="submit">
        </fieldset>
    </form>

    <table border="1">
        <tr>
            <th>id</th>
            <th>titre</th>
            <th>auteur</th>
            <th>date</th>
            <th colspan="2">actions</th>
        </tr>
        <?php foreach($exercices as $exercice) { ?>
        <tr>
            <td><?php echo $exercice['id']; ?> </td>
            <td><?php echo $exercice['titre']; ?></td>
            <td><?php echo $exercice['auteur']; ?></td>
            <td><?php echo $exercice['date_creation']; ?></td>
            <td><a href="modifier.php?id=<?= $exercice['id']; ?>">Modifier</a></td>
            <td>
                <a href="delete.php?id=<?= $exercice['id']; ?>" onclick="return confirm('Ok');">Supprimer</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>