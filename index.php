<?php
session_start();
include_once("config.php");
include_once("controllers/Controller.php");

$controller = new Controller($pdo);
$controller->invoke();
?>