<?php
    require_once "conexion.php";
    
    class mInicio extends Conexion{
        public function __construct(){
            parent::__construct();
        }

        public function crearUsuario($email,$password){
            try{
                $sql = "INSERT INTO Usuarios (email, password) VALUES (?,?);";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("ss",$email,$password);
                $resultado = $stmt->execute();
                return $resultado;
            }catch(Exception $e){
                return "Error ".$e->getCode().": ".$e->getMessage();
            }
        }
        
        public function eliminarUsuario($id){
            try{
                $sql = "DELETE FROM Usuarios WHERE id = ?";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("i",$id);
                $resultado = $stmt->execute();
                return $resultado;
            }catch(Exception $e){
                return "Error ".$e->getCode().": ".$e->getMessage();
            }
        }

        public function actualizarUsuario($id,$email,$password){
            try{
                $sql = "UPDATE Usuarios SET email = ?, password = ? WHERE id = ?";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("ssi",$email,$password,$id);
                $resultado = $stmt->execute();
                return $resultado;
            }catch(Exception $e){
                return "Error ".$e->getCode().": ".$e->getMessage();
            }
        }

        public function comprobarUsuario($email,$password){
            try{
                $sql = "SELECT * FROM Usuarios WHERE email = ? AND password = ?";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("ss",$email,$password);
                $stmt->execute();
                $resultado = $stmt->get_result();
                return $resultado;
            }catch(Exception $e){
                return "El usuario no pudo comprobarse";
            }
        }

    }
?>