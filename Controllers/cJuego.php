<?php

    require_once __DIR__ . '/../Models/mJuego.php';
    class CJuego{
        private $modelo;
        public $vista;
        public $mensaje;

        public function __construct(){
            $this->modelo = new mJuego();
        }

        public function mostrarJuegos(){
            $resultado = $this->modelo->mostrarJuegos();

            if(is_string($resultado)){
                $this->mensaje = $resultado;
                $this->vista = "vJuegos.php";
                return $this->mensaje;
            }else{
                $juegos = [];
                while($fila = $resultado->fetch_assoc()){
                    $juegos[] = $fila;
                }

                $nombre = 'recientes';
                $recientesIds = [];
                if (isset($_COOKIE[$nombre])) {
                    $recientesIds = json_decode($_COOKIE[$nombre], true);
                    if (!is_array($recientesIds)){
                        $recientesIds = [];
                    } 
                }

                $recientesGames = [];
                foreach ($recientesIds as $id) {
                    $juego = $this->modelo->obtenerJuego($id);
                    if ($juego && is_array($juego)){
                        $recientesGames[] = $juego;
                    } 
                }

                $this->vista = "vJuegos.php";

                return ['juegos' => $juegos, 'recientes' => $recientesGames];
            }
        }

        public function ver(){
            if(!isset($_GET['id'])){
                $this->vista = "vMiniJuego.php";
                return "ID del juego no especificado";
            }

            $id = $_GET['id'];

            $game = $this->modelo->obtenerJuego($id);

            // Variables para la cookie
            $nombre = 'recientes';
            $fechaExpiracion = time() + (60 * 60 * 24 * 30);

            if (isset($_COOKIE[$nombre])) {
                $anteriores = json_decode($_COOKIE[$nombre], true);
            } else {
                $anteriores = [];
            }

            // Creamos la nueva lista
            $nuevaLista = [$id]; 

            foreach ($anteriores as $viejoId) {
                if ($viejoId != $id) {
                    $nuevaLista[] = $viejoId; 
                }
            }

            $resultado = array_slice($nuevaLista, 0, 3);
            setcookie($nombre, json_encode($resultado), $fechaExpiracion, '/');

            $recientesGames = [];
            foreach ($resultado as $idRec) {
                $g = $this->modelo->obtenerJuego($idRec);
                if ($g && is_array($g)) $recientesGames[] = $g;
            }
            // adjuntar recientes al juego devuelto (mantener compatibilidad)
            if (is_array($game)) {
                $game['recientes'] = $recientesGames;   
            }

            $this->vista = "vMiniJuego.php";
            return $game ? $game : $id;
        }
    }

?>