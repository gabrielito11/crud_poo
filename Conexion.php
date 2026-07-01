<?php
class Conexion{
    private $host = "localhost";
    private $user = "root";
    private $pass = "webos1";
    private $db = "inventariodb";
    protected $obcon;

    public function conexion(){
        $this->obcon = new mysqli($this->host, $this->user, $this->pass, $this->db);

        if ($this->obcon->connect_error) {
            die("Error de conexión: " . $this->obcon->connect_error);
        }

        return $this->obcon;
    }

    public function cerrar(){
        $this->obcon->close();
    }
}