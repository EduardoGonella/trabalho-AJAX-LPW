<?php
require_once(__DIR__ . "/../model/Dinossauro.php");
require_once(__DIR__ . "/../controller/DinossauroController.php");

$id = is_numeric($_POST["id"]) ? $_POST["id"] : 0;
$nome = trim($_POST["nome"]) ? trim($_POST["nome"]) : NULL;
$altura = is_numeric($_POST["altura"]) ? $_POST["altura"] : NULL;
$comprimento = is_numeric($_POST["comprimento"]) ? $_POST["comprimento"] : NULL;
$velocidade = is_numeric($_POST["velocidade"]) ? (int) $_POST["velocidade"] : NULL;
$idDieta = is_numeric($_POST["id_dieta"]) ? $_POST["id_dieta"] : NULL;
$idLocomocao = is_numeric($_POST["id_locomocao"]) ? $_POST["id_locomocao"] : NULL;
$idPeriodo = is_numeric($_POST["id_periodo"]) ? $_POST["id_periodo"] : NULL;
$foto = trim($_POST["foto"]) ? trim($_POST["foto"]) : NULL;

$dinossauro = new Dinossauro();
$dinossauro->setId($id);
$dinossauro->setNome($nome);
$dinossauro->setAltura($altura);
$dinossauro->setComprimento($comprimento);
$dinossauro->setVelocidade($velocidade);
$dinossauro->setFoto($foto);

$dieta = new Dieta();
$dieta->setId($idDieta);
$dinossauro->setIdDieta($dieta);

$locomocao = new Locomocao();
$locomocao->setId($idLocomocao);
$dinossauro->setIdLocomocao($locomocao);

$periodo = new Periodo();
$periodo->setId($idPeriodo);
$dinossauro->setIdPeriodo($periodo);

//3- Validar e salvar
$dinossauroCont = new DinossauroController();
if($dinossauro->getId() > 0)
    $erros = $dinossauroCont->alterar($dinossauro);
else
    $erros = $dinossauroCont->inserir($dinossauro);

//4- Saída - texto vazio significa sucesso
echo implode("<br>", $erros);