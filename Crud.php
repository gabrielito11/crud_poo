<?php
require_once "Conexion.php";

class Crud extends Conexion{
    public function mostrarProductos() {
        $obcon = $this->conexion();
        $sql = "SELECT * FROM articulo";
        $stmt = $obcon->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $registros = [];
        while ($fila = $resultado->fetch_assoc()) {
            $registros[] = $fila;
        }

        $stmt->close();
        $obcon->close();
        return $registros;
    }

    public function mostrarProducto($id) {
        $obcon = $this->conexion();
        $sql = "SELECT * FROM articulo WHERE idproducto = ?";
        $stmt = $obcon->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $registro = $resultado->fetch_assoc();

        $stmt->close();
        $obcon->close();
        return $registro;
    }

    public function guardar($prod){
        $obcon = $this->conexion();
        $sql = "INSERT INTO articulo (idproducto, descripcion, fecha_adquisicion, cantidad, precio, total) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $obcon->prepare($sql);
        $stmt->bind_param("issidd",$prod->id, $prod->descripcion, $prod->fecha_adquisicion, $prod->cantidad, $prod->precio, $prod->total);
        $resultado = $stmt->execute();

        $stmt->close();
        $obcon->close();
        return $resultado;
    }

    public function actualizar($prod) {
        $obcon = $this->conexion();
        $sql = "UPDATE articulo SET descripcion = ?, fecha_adquisicion = ?, cantidad = ?, precio = ?, total = ? WHERE idproducto = ?";
        $stmt = $obcon->prepare($sql);
        $stmt->bind_param(
            "ssiddi",
            $prod->descripcion,
            $prod->fecha_adquisicion,
            $prod->cantidad,
            $prod->precio,
            $prod->total,
            $prod->id
        );
        $resultado = $stmt->execute();

        $stmt->close();
        $obcon->close();
        return $resultado;
    }

    public function eliminar($id) {
        $obcon = $this->conexion();
        $sql = "DELETE FROM articulo WHERE idproducto = ?";
        $stmt = $obcon->prepare($sql);
        $stmt->bind_param("i", $id);
        $resultado = $stmt->execute();

        $stmt->close();
        $obcon->close();
        return $resultado;
    }
}