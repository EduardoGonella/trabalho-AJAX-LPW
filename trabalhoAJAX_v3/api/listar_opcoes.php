<?php
require_once(__DIR__ . "/../controller/DietaController.php");
require_once(__DIR__ . "/../controller/LocomocaoController.php");
require_once(__DIR__ . "/../controller/PeriodoController.php");

$tipo = "";
if(isset($_GET["tipo"])) {
    $tipo = $_GET["tipo"];
}

$lista = array();
if($tipo == "dieta") {
    $dietaCont = new DietaController();
    $lista = $dietaCont->listar();
} else if($tipo == "locomocao") {
    $locomocaoCont = new LocomocaoController();
    $lista = $locomocaoCont->listar();
} else if($tipo == "periodo") {
    $periodoCont = new PeriodoController();
    $lista = $periodoCont->listar();
}

echo json_encode($lista, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);