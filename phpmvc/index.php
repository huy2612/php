<?php
session_start();
require("./Controllers/BaseController.php");
require("./Core/Database.php");
require("./Models/BaseModel.php");
$controllerName=ucfirst(strtolower($_GET['controller'] ?? 'User')).'Controller';
$action=$_GET["action"] ?? 'index';
//echo $controllerName;
if(!isset($_SESSION['role']) && $controllerName!='UserController')
{
    echo '<script>history.back();</script>';
}
require("./Controllers/${controllerName}.php");

$controllerObject= new $controllerName;

$controllerObject->$action();