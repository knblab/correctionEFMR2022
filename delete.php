<?php
//include
//include_once

//require
//require_once
require_once 'db.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = $pdo->prepare('delete from exercice where id = ?');
    $query->execute([$id]);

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