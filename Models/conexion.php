<?php
	require_once "../MINIJUEGOS/config/configdb.php";
	class Conexion{
		protected $conexion;
		public function __construct(){
			try{
				$this->conexion = new mysqli(host,user,password,database);
				if(!$this->conexion){
					throw new Exception("Fallo al conectar con el servidor");
				}
				
			}catch(Exception $e){
				echo "Error ".$e->getCode().": ".$e->getMessage();
			}
		}
		
		public function cerrarConexion(){
			$this->conexion->close();	 
		} 
	}
?>