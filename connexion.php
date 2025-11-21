<?php

require_once 'connexion.php';

try
{
$bdd = new PDO('mysql:host=localhost;dbname=mini_chat;charset=utf8', 'root', 'root'); 
}

catch(Exception $e)
{
die('Erreur : '.$e->getMessage());
}
?>