<?php

require_once __DIR__ . "/../config/DataBase.php";
require_once __DIR__ . "/../controllers/AlumnoController.php";

$db = new DataBase();
$con = $db->conectar();

$controller = 
new AlumnoController($con);

$controller->guardar(
    $_POST["nombre"],
    $_POST["carrera"]
);

echo "ok";