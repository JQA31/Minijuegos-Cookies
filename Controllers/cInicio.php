<?php
    require_once __DIR__ . '/../Models/mInicio.php';
    class CInicio{
        private $modelo;
        public $vista;
        public $mensaje;

        public function __construct(){
            $this->modelo = new mInicio();
        }

        public function crearUsuario(){
            if(!isset($_POST["email"]) || !isset($_POST["password"])){
                $this->vista = "vCrearUsuario.php";
                return "Introduzca los datos del usuario";
            }

            $email = trim($_POST["email"]);
            $password = $_POST["password"];

            $resultado = $this->modelo->crearUsuario($email, $password);

            if(is_string($resultado)){
                $this->mensaje = $resultado;
            }else if($resultado){
                $this->mensaje = "Usuario creado correctamente";
            }else{
                $this->mensaje = "Error al crear el usuario";
            }
            
            $this->vista = "vCrearUsuario.php";
            return $this->mensaje;
        }

        public function iniciarSesion(){
            $this->vista = "vIniciarSesion.php";
            return "";
        }

        public function comprobarUsuario(){
            if(!isset($_POST["email"]) || !isset($_POST["password"])){
                $this->vista = "vIniciarSesion.php";
                return "Introduzca los datos del usuario";
            }

            $email = trim($_POST["email"]);
            $password = $_POST["password"];

            $resultado = $this->modelo->comprobarUsuario($email, $password);

            if(is_string($resultado)){
                $this->mensaje = $resultado;
            }else if($resultado){
                header("Location: index.php?controller=Juego&action=mostrarJuegos");
            }else{
                $this->mensaje = "Error al logear el usuario";
            }
            
            $this->vista = "vIniciarSesion.php";
            
            return $this->mensaje;
        }
        
    }

?>