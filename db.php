<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=Gestion_exercices", "root", "");
}catch(PDOException $e) {
    die("Erreur : ". $e->getMessage());
}

?>