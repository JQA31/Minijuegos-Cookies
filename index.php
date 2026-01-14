<?php
    //Comprobaciones
    if(!isset($_GET['controller'])){
        $controlador = "Inicio" ;
    }else{
        $controlador = $_GET['controller'];
    }

    if(!isset($_GET['action'])){ 
        $action = "iniciarSesion";
    }else{
        $action=$_GET['action']; 
    }

    $rutaControlador = "Controllers/c".$controlador.".php";

    include $rutaControlador;

    $clase = "C".$controlador;
    $controlador = new $clase();

    $datos = $controlador->$action();

    require_once "Views/".$controlador->vista;
?>