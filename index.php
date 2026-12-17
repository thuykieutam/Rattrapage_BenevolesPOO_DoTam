<?php

include_once 'View/View.php';
include_once 'utils/utils.php';
include_once 'env.php';
include_once 'View/ViewHome.php';
include_once 'Controller/Controller.php';
include_once 'Controller/ControllerHome.php';
include_once 'Model/Model.php';
include_once 'Model/ModelBenevole.php';
$modelBenevole = new ModelBenevole();
$viewHome = new ViewHome();
$controllerHome = new ControllerHome($modelBenevole, $viewHome);

$controllerHome->registerBenevole();
$controllerHome->displayBenevole();
$controllerHome->render();
