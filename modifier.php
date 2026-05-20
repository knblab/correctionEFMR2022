<?php
session_start();
include 'db.php';

$id = $_GET['id'] ?? '';
$query = $pdo->prepare("select * from exercice where id = ?");
$query->execute([$id]);
$exercice = $query->fetch();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'] ?? '';
    $auteur = $_POST['auteur'] ?? '';
    $date = $_POST['date'] ?? '';

    $query = $pdo->prepare("update exercice set titre = ?, auteur = ?, date_creation = ? where id = ?");
    $query->execute([$titre, $auteur, $date, $id]);
    if($query->rowCount() > 0){
        // OK
        $_SESSION['message'] = 'OK'; 
        //$message = 'OK';
    } else {
        // KO
        $_SESSION['message'] = 'KO';  
        //$message = 'KO';
    }
    //header('Location: ajouter.php?message='. $messge);
    header('Location: ajouter.php');
    exit;
}

?>

<form action="#" method="POST">
    <fieldset>
        <legend>Lorem, ipsum dolor.</legend>
        <div>
            <label for="">Titre</label>
            <input type="text" value="<?php echo $exercice['titre']; ?>" name="titre">
        </div>
        <div>
            <label for="">auteur</label>
            <input type="text" name="auteur"  value="<?php echo $exercice['auteur']; ?>">
        </div>
        <div>
            <label for="">Date</label>
            <input type="date" value="<?php echo $exercice['date_creation']; ?>" name="date">
        </div>
        <input type="submit">
    </fieldset>
</form>