<?php
    require_once __DIR__ . '/conexion.php';
    class mJuego extends Conexion{
        public function __construct(){
            parent::__construct();
        }

        public function mostrarJuegos(){
            try{
                $sql = "SELECT * FROM Juegos";
                $stmt = $this->conexion->prepare($sql);
                $stmt->execute();
                $resultado = $stmt->get_result();
                return $resultado;
            }catch(Exception $e){
                return "Error al mostrar los juegos";
            }
        }

        public function obtenerJuego($id){
            try{
                $sql = "SELECT * FROM Juegos WHERE id = ? LIMIT 1";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $resultado = $stmt->get_result();
                if($fila = $resultado->fetch_assoc()){
                    return $fila;
                }
                return false;
            }catch(Exception $e){
                return "Error al obtener el juego";
            }
        }
        
    }

?>