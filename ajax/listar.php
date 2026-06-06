<?php

require_once __DIR__ . "/../config/DataBase.php";
require_once __DIR__ . "/../controllers/AlumnoController.php";

$db = new DataBase();
$con = $db->conectar();

$controller = 
new AlumnoController($con);

$resultado = 
$controller->listar();

$datos = [];

while($fila = $resultado->fetch_assoc()){
    
    $datos[] = $fila;
}

header("Content-Type: application/json");

echo json_encode($datos);
